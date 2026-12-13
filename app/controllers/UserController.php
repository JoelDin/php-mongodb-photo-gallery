<?php
/**
 * UserController - User management controller
 * Handles sign up, login, logout and user profiles
 */

class UserController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new UserModel();
    }
    
    /**
     * Shows the login form
     */
    public function login() {
        // Already logged in: go to the gallery
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        
        $data = [
            'title' => 'Log In'
        ];
        
        $this->loadView('login_form', $data);
    }
    
    /**
     * Processes a login
     */
    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /user/login');
            exit;
        }
        
        $login = $_POST['login'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Validate fields
        if (empty($login) || empty($password)) {
            $_SESSION['error'] = 'All fields are required';
            header('Location: /user/login');
            exit;
        }
        
        // Authenticate the user
        $user = $this->userModel->authenticate($login, $password);
        
        if ($user) {
            // New session ID after login (prevents session fixation)
            session_regenerate_id(true);
            
            // Store user data in the session
            $_SESSION['user_id'] = (string)$user['_id'];
            $_SESSION['user_login'] = $user['login'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_photo'] = $user['profile_thumbnail'] ?? '';
            
            // Go to the gallery
            header('Location: /');
            exit;
        } else {
            $_SESSION['error'] = 'Wrong username or password';
            header('Location: /user/login');
            exit;
        }
    }
    
    /**
     * Shows the sign-up form
     */
    public function register() {
        // Already logged in: go to the gallery
        if (isset($_SESSION['user_id'])) {
            header('Location: /');
            exit;
        }
        
        $data = [
            'title' => 'Sign Up'
        ];
        
        $this->loadView('register_form', $data);
    }
    
    /**
     * Processes a new user sign-up
     */
    public function processRegister() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /user/register');
            exit;
        }
        
        try {
            // Read the form data
            $login = trim($_POST['login'] ?? '');
            $password = $_POST['password'] ?? '';
            $password_confirm = $_POST['password_confirm'] ?? '';
            $email = trim($_POST['email'] ?? '');
            $full_name = trim($_POST['full_name'] ?? '');
            
            // Basic validation
            if (empty($login) || empty($password) || empty($email)) {
                throw new Exception('Username, password and email are required');
            }
            
            $login_check = validateLogin($login);
            if (!$login_check['valid']) {
                throw new Exception($login_check['error']);
            }
            
            $password_check = validatePassword($password);
            if (!$password_check['valid']) {
                throw new Exception($password_check['error']);
            }
            
            if ($password !== $password_confirm) {
                throw new Exception('Passwords do not match');
            }
            
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                throw new Exception('Invalid email');
            }
            
            // Build the user data
            $user_data = [
                'login' => $login,
                'password' => $password,
                'email' => $email,
                'full_name' => $full_name
            ];
            
            // Handle the profile photo, if any
            if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
                // Validate the image
                $validation = validateImageFile($_FILES['profile_photo']);
                if ($validation['valid']) {
                    // Upload the profile photo
                    $upload_result = handleFileUpload($_FILES['profile_photo'], PUBLIC_PATH . '/profilesfoto/');
                    
                    if ($upload_result['success']) {
                        $user_data['profile_photo'] = $upload_result['filename'];
                        
                        // Create the profile thumbnail
                        $thumbnail = createThumbnail(
                            PUBLIC_PATH . '/profilesfoto/' . $upload_result['filename'],
                            PUBLIC_PATH . '/profilesfoto/thumbnails/',
                            100,
                            100
                        );
                        
                        $user_data['profile_thumbnail'] = $thumbnail;
                    }
                }
            }
            
            // Save the user
            $result = $this->userModel->saveNewUser($user_data);
            
            if ($result) {
                $_SESSION['success'] = 'Account created successfully. Please log in.';
                header('Location: /user/login');
                exit;
            } else {
                throw new Exception('That username or email is already registered');
            }
            
        } catch (Exception $e) {
            $_SESSION['error'] = $e->getMessage();
            header('Location: /user/register');
            exit;
        }
    }
    
    /**
     * Logs the user out
     */
    public function logout() {
        // Destroy all session data
        session_unset();
        session_destroy();
        
        // Go to the home page
        header('Location: /');
        exit;
    }
    
    /**
     * Shows the user profile
     */
    public function profile() {
        // The user must be logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /user/login');
            exit;
        }
        
        $user = $this->userModel->findById($_SESSION['user_id']);
        
        $data = [
            'user' => $user,
            'title' => 'My Profile'
        ];
        
        $this->loadView('profile', $data);
    }
    
    /**
     * Updates the user profile
     */
    public function updateProfile() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        try {
            $update_data = [];
            
            if (!empty($_POST['full_name'])) {
                $update_data['full_name'] = trim($_POST['full_name']);
            }
            
            if (!empty($_POST['email'])) {
                if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
                    throw new Exception('Invalid email');
                }
                $update_data['email'] = trim($_POST['email']);
            }
            
            $result = $this->userModel->updateProfile($_SESSION['user_id'], $update_data);
            
            if ($result) {
                echo json_encode(['success' => true, 'message' => 'Profile updated']);
            } else {
                throw new Exception('The profile could not be updated');
            }
            
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }
    
    /**
     * Renders a view inside the layout
     */
    private function loadView($view, $data = []) {
        extract($data);
        require_once VIEWS_PATH . '/layouts/template.php';
    }
}
