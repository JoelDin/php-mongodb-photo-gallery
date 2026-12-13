<?php
/**
 * GalleryController - Photo gallery controller
 * Handles requests for browsing and uploading photos
 */

class GalleryController {
    private $photoModel;
    private $userModel;
    
    public function __construct() {
        $this->photoModel = new PhotoModel();
        $this->userModel = new UserModel();
    }
    
    /**
     * Shows the main gallery with public photos
     */
    public function index() {
        // Current page for pagination
        $page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
        $per_page = 12;
        $skip = ($page - 1) * $per_page;
        
        // Fetch public photos
        $photos = $this->photoModel->getPublicPhotos($per_page, $skip);
        $total_photos = $this->photoModel->countPublicPhotos();
        $total_pages = ceil($total_photos / $per_page);
        
        // Render the view
        $data = [
            'photos' => $photos,
            'current_page' => $page,
            'total_pages' => $total_pages,
            'title' => 'Photo Gallery'
        ];
        
        $this->loadView('gallery', $data);
    }
    
    /**
     * Shows the photo upload form
     */
    public function upload() {
        // The user must be logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /user/login');
            exit;
        }
        
        $data = [
            'title' => 'Upload Photo'
        ];
        
        $this->loadView('upload_form', $data);
    }
    
    /**
     * Processes a photo upload
     */
    public function processUpload() {
        header('Content-Type: application/json');

        // The user must be logged in
        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'You must be logged in']);
            return;
        }
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }
        
        try {
            // Validate the file
            if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception('Error uploading the file');
            }
            
            // Validate format and size
            $validation = validateImageFile($_FILES['photo']);
            if (!$validation['valid']) {
                throw new Exception($validation['error']);
            }
            
            // Upload the file
            $upload_result = handleFileUpload($_FILES['photo'], PUBLIC_PATH . '/images/');
            if (!$upload_result['success']) {
                throw new Exception($upload_result['error']);
            }
            
            // Create a 200x125 thumbnail
            $thumbnail_path = createThumbnail(
                PUBLIC_PATH . '/images/' . $upload_result['filename'],
                PUBLIC_PATH . '/images/thumbnails/',
                200,
                125
            );
            
            // Save it to the database
            $photo_data = [
                'title' => mb_substr(trim($_POST['title'] ?? ''), 0, 100) ?: 'Untitled',
                'description' => mb_substr(trim($_POST['description'] ?? ''), 0, 500),
                'filename' => $upload_result['filename'],
                'thumbnail' => $thumbnail_path,
                'user_id' => $_SESSION['user_id'],
                'user_login' => $_SESSION['user_login'],
                // An unchecked checkbox is not sent at all, so a missing value means private
                'is_public' => !empty($_POST['is_public'])
            ];
            
            $result = $this->photoModel->savePhoto($photo_data);
            
            if ($result) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Photo uploaded successfully',
                    'photo_id' => (string)$result->getInsertedId()
                ]);
            } else {
                throw new Exception('Error saving to the database');
            }
            
        } catch (Exception $e) {
            echo json_encode([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    /**
     * Shows the logged-in user's photos
     */
    public function myPhotos() {
        // The user must be logged in
        if (!isset($_SESSION['user_id'])) {
            header('Location: /user/login');
            exit;
        }
        
        $photos = $this->photoModel->getUserPhotos($_SESSION['user_id']);
        
        $data = [
            'photos' => $photos,
            'title' => 'My Photos'
        ];
        
        $this->loadView('gallery', $data);
    }
    
    /**
     * Shows a single photo
     */
    public function view() {
        $photo_id = $_GET['id'] ?? null;
        
        if (!$photo_id) {
            header('Location: /');
            exit;
        }
        
        $photo = $this->photoModel->getPhotoById($photo_id);
        
        if (!$photo) {
            header('Location: /');
            exit;
        }
        
        // Private photo?
        if (!$photo['is_public']) {
            // Only the owner can see private photos
            if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] !== $photo['user_id']) {
                header('Location: /');
                exit;
            }
        }
        
        // Increase the view counter
        $this->photoModel->incrementViews($photo_id);
        
        // Author avatar for the detail page
        $owner = $this->userModel->findById($photo['user_id']);
        $photo['user_photo'] = $owner['profile_thumbnail'] ?? '';
        
        $data = [
            'photo' => $photo,
            'title' => $photo['title']
        ];
        
        $this->loadView('photo_detail', $data);
    }
    
    /**
     * Deletes a photo
     */
    public function delete() {
        header('Content-Type: application/json');

        if (!isset($_SESSION['user_id'])) {
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            return;
        }
        
        $photo_id = $_POST['photo_id'] ?? null;
        
        if (!$photo_id) {
            echo json_encode(['success' => false, 'message' => 'Missing photo ID']);
            return;
        }
        
        $photo = $this->photoModel->getPhotoById($photo_id);
        $result = $this->photoModel->deletePhoto($photo_id, $_SESSION['user_id']);
        
        if ($result) {
            // Remove the image and its thumbnail from disk as well
            deleteImageFiles($photo['filename'], PUBLIC_PATH . '/images');
            echo json_encode(['success' => true, 'message' => 'Photo deleted']);
        } else {
            echo json_encode(['success' => false, 'message' => 'The photo could not be deleted']);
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
