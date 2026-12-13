<?php
/**
 * PhotoModel - Photo data access on MongoDB
 * Wraps every database operation on photos
 */

class PhotoModel {
    private $collection;
    
    public function __construct() {
        $this->collection = getCollection(COLLECTION_PHOTOS);
    }
    
    /**
     * Saves a new photo
     * @param array $data Photo data (title, description, filename, thumbnail, user_id, is_public, etc.)
     * @return MongoDB\InsertOneResult
     */
    public function savePhoto($data) {
        // Add automatic metadata
        $photo_data = [
            'title' => $data['title'],
            'description' => isset($data['description']) ? $data['description'] : '',
            'filename' => $data['filename'],
            'thumbnail' => $data['thumbnail'],
            'user_id' => $data['user_id'],
            'user_login' => $data['user_login'],
            'is_public' => isset($data['is_public']) ? $data['is_public'] : true,
            'upload_date' => new MongoDB\BSON\UTCDateTime(),
            'views' => 0,
            'likes' => 0
        ];
        
        return $this->collection->insertOne($photo_data);
    }
    
    /**
     * Returns all public photos
     * @param int $limit Maximum number of results
     * @param int $skip Number of results to skip (pagination)
     * @return array
     */
    public function getPublicPhotos($limit = 20, $skip = 0) {
        $cursor = $this->collection->find(
            ['is_public' => true],
            [
                'sort' => ['upload_date' => -1],
                'limit' => $limit,
                'skip' => $skip
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Returns the private photos of a user
     * @param string $user_id User ID
     * @param int $limit Maximum number of results
     * @return array
     */
    public function getPrivatePhotos($user_id, $limit = 20) {
        $cursor = $this->collection->find(
            [
                'user_id' => $user_id,
                'is_public' => false
            ],
            [
                'sort' => ['upload_date' => -1],
                'limit' => $limit
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Returns all photos of a user (public and private)
     * @param string $user_id User ID
     * @param int $limit Maximum number of results
     * @return array
     */
    public function getUserPhotos($user_id, $limit = 20) {
        $cursor = $this->collection->find(
            ['user_id' => $user_id],
            [
                'sort' => ['upload_date' => -1],
                'limit' => $limit
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Searches photos by a title fragment
     * @param string $title_fragment Title fragment to look for
     * @param bool $public_only Only search public photos
     * @return array
     */
    public function searchByTitle($title_fragment, $public_only = true) {
        $filter = [
            // User input is escaped so it is matched literally (no regex injection / ReDoS)
            'title' => new MongoDB\BSON\Regex(preg_quote($title_fragment), 'i') // Case-insensitive search
        ];
        
        if ($public_only) {
            $filter['is_public'] = true;
        }
        
        $cursor = $this->collection->find(
            $filter,
            [
                'sort' => ['upload_date' => -1],
                'limit' => 50
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Searches photos by description
     * @param string $description_fragment Description fragment
     * @param bool $public_only Only search public photos
     * @return array
     */
    public function searchByDescription($description_fragment, $public_only = true) {
        $filter = [
            'description' => new MongoDB\BSON\Regex(preg_quote($description_fragment), 'i')
        ];
        
        if ($public_only) {
            $filter['is_public'] = true;
        }
        
        $cursor = $this->collection->find(
            $filter,
            [
                'sort' => ['upload_date' => -1],
                'limit' => 50
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Combined search used by the advanced search form.
     * Every criterion is optional; empty ones are ignored.
     * @param array $criteria title, description, author, date_from (Y-m-d)
     * @param string|null $viewer_id Logged-in user, whose private photos may be included
     * @param bool $public_only Only public photos
     * @return array
     */
    public function advancedSearch($criteria, $viewer_id = null, $public_only = true) {
        $filter = [];
        
        if (!empty($criteria['title'])) {
            $filter['title'] = new MongoDB\BSON\Regex(preg_quote($criteria['title']), 'i');
        }
        if (!empty($criteria['description'])) {
            $filter['description'] = new MongoDB\BSON\Regex(preg_quote($criteria['description']), 'i');
        }
        if (!empty($criteria['author'])) {
            // Exact username, case-insensitive
            $filter['user_login'] = new MongoDB\BSON\Regex('^' . preg_quote($criteria['author']) . '$', 'i');
        }
        if (!empty($criteria['date_from'])) {
            $date = DateTime::createFromFormat('!Y-m-d', $criteria['date_from']);
            if ($date) {
                $filter['upload_date'] = ['$gte' => new MongoDB\BSON\UTCDateTime($date->getTimestamp() * 1000)];
            }
        }
        
        // Private photos are only ever visible to their owner
        if ($public_only || $viewer_id === null) {
            $filter['is_public'] = true;
        } else {
            $filter['$or'] = [
                ['is_public' => true],
                ['user_id' => $viewer_id]
            ];
        }
        
        $cursor = $this->collection->find(
            $filter,
            [
                'sort' => ['upload_date' => -1],
                'limit' => 50
            ]
        );
        
        return iterator_to_array($cursor);
    }
    
    /**
     * Returns a photo by ID
     * @param string $photo_id Photo ID
     * @return array|null
     */
    public function getPhotoById($photo_id) {
        try {
            return $this->collection->findOne(['_id' => new MongoDB\BSON\ObjectId($photo_id)]);
        } catch (Exception $e) {
            return null;
        }
    }
    
    /**
     * Increments the view counter of a photo
     * @param string $photo_id Photo ID
     * @return MongoDB\UpdateResult
     */
    public function incrementViews($photo_id) {
        return $this->collection->updateOne(
            ['_id' => new MongoDB\BSON\ObjectId($photo_id)],
            ['$inc' => ['views' => 1]]
        );
    }
    
    /**
     * Deletes a photo
     * @param string $photo_id Photo ID
     * @param string $user_id User ID (to check ownership)
     * @return MongoDB\DeleteResult|false
     */
    public function deletePhoto($photo_id, $user_id) {
        // Check that the photo belongs to the user
        $photo = $this->getPhotoById($photo_id);
        
        if ($photo && $photo['user_id'] === $user_id) {
            return $this->collection->deleteOne(['_id' => new MongoDB\BSON\ObjectId($photo_id)]);
        }
        
        return false;
    }
    
    /**
     * Updates a photo
     * @param string $photo_id Photo ID
     * @param array $data Fields to update
     * @param string $user_id User ID (to check ownership)
     * @return MongoDB\UpdateResult|false
     */
    public function updatePhoto($photo_id, $data, $user_id) {
        // Check that the photo belongs to the user
        $photo = $this->getPhotoById($photo_id);
        
        if ($photo && $photo['user_id'] === $user_id) {
            $update_data = [];
            
            if (isset($data['title'])) {
                $update_data['title'] = $data['title'];
            }
            if (isset($data['description'])) {
                $update_data['description'] = $data['description'];
            }
            if (isset($data['is_public'])) {
                $update_data['is_public'] = $data['is_public'];
            }
            
            return $this->collection->updateOne(
                ['_id' => new MongoDB\BSON\ObjectId($photo_id)],
                ['$set' => $update_data]
            );
        }
        
        return false;
    }
    
    /**
     * Counts all public photos
     * @return int
     */
    public function countPublicPhotos() {
        return $this->collection->countDocuments(['is_public' => true]);
    }
}
