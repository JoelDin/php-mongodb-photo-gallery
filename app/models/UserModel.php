<?php
/**
 * UserModel - User data access on MongoDB
 * Wraps every database operation on users
 */

class UserModel {
    private $collection;
    
    public function __construct() {
        $this->collection = getCollection(COLLECTION_USERS);
    }
    
    /**
     * Saves a new user
     * @param array $data User data (login, password, email, profile_photo, etc.)
     * @return MongoDB\InsertOneResult|false
     */
    public function saveNewUser($data) {
        // The username must not exist yet
        if ($this->findByLogin($data['login'])) {
            return false; // User already exists
        }
        
        // The email must not be registered yet
        if ($this->findByEmail($data['email'])) {
            return false; // Email already registered
        }
        
        // Build the user document
        $user_data = [
            'login' => $data['login'],
            'password' => password_hash($data['password'], PASSWORD_BCRYPT), // Secure hash
            'email' => $data['email'],
            'full_name' => isset($data['full_name']) ? $data['full_name'] : '',
            'profile_photo' => isset($data['profile_photo']) ? $data['profile_photo'] : '',
            'profile_thumbnail' => isset($data['profile_thumbnail']) ? $data['profile_thumbnail'] : '',
            'registration_date' => new MongoDB\BSON\UTCDateTime(),
            'last_login' => null,
            'is_active' => true
        ];
        
        return $this->collection->insertOne($user_data);
    }
    
    /**
     * Finds a user by username
     * @param string $login Username
     * @return array|null
     */
    public function findByLogin($login) {
        return $this->collection->findOne(['login' => $login]);
    }
    
    /**
     * Finds a user by email
     * @param string $email User email
     * @return array|null
     */
    public function findByEmail($email) {
        return $this->collection->findOne(['email' => $email]);
    }
    
    /**
     * Finds a user by ID
     * @param string $user_id User ID
     * @return array|null
     */
    public function findById($user_id) {
        try {
            return $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($user_id)]);
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Authenticates a user
     * @param string $login Username
     * @param string $password Plain-text password
     * @return array|false The user data if valid, false otherwise
     */
    public function authenticate($login, $password) {
        $user = $this->findByLogin($login);
        
        if ($user && password_verify($password, $user['password'])) {
            // Update the last login date
            $this->updateLastLogin($user['_id']);
            
            // Never return the password hash
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    /**
     * Updates the last login date
     * @param MongoDB\BSON\ObjectId $user_id User ID
     * @return MongoDB\UpdateResult
     */
    private function updateLastLogin($user_id) {
        return $this->collection->updateOne(
            ['_id' => $user_id],
            ['$set' => ['last_login' => new MongoDB\BSON\UTCDateTime()]]
        );
    }
    
    /**
     * Updates the user profile
     * @param string $user_id User ID
     * @param array $data Fields to update
     * @return MongoDB\UpdateResult|false
     */
    public function updateProfile($user_id, $data) {
        $update_data = [];
        
        if (isset($data['full_name'])) {
            $update_data['full_name'] = $data['full_name'];
        }
        if (isset($data['email'])) {
            // The new email must not belong to another user
            $existing = $this->findByEmail($data['email']);
            if ($existing && (string)$existing['_id'] !== $user_id) {
                return false;
            }
            $update_data['email'] = $data['email'];
        }
        if (isset($data['profile_photo'])) {
            $update_data['profile_photo'] = $data['profile_photo'];
        }
        if (isset($data['profile_thumbnail'])) {
            $update_data['profile_thumbnail'] = $data['profile_thumbnail'];
        }
        
        if (empty($update_data)) {
            return false;
        }
        
        return $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($user_id)],
            ['$set' => $update_data]
        );
    }
    
    /**
     * Changes the user password
     * @param string $user_id User ID
     * @param string $old_password Current password
     * @param string $new_password New password
     * @return bool
     */
    public function changePassword($user_id, $old_password, $new_password) {
        $user = $this->findById($user_id);
        
        if ($user && password_verify($old_password, $user['password'])) {
            $new_hash = password_hash($new_password, PASSWORD_BCRYPT);
            
            $result = $this->collection->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($user_id)],
                ['$set' => ['password' => $new_hash]]
            );
            
            return $result->getModifiedCount() > 0;
        }
        
        return false;
    }
    
    /**
     * Returns all users (for administration)
     * @param int $limit Maximum number of results
     * @return array
     */
    public function getAllUsers($limit = 50) {
        $cursor = $this->collection->find(
            [],
            [
                'projection' => ['password' => 0], // Never include passwords
                'sort' => ['registration_date' => -1],
                'limit' => $limit
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Deactivates a user account
     * @param string $user_id User ID
     * @return MongoDB\UpdateResult
     */
    public function deactivateUser($user_id) {
        return $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($user_id)],
            ['$set' => ['is_active' => false]]
        );
    }
}
