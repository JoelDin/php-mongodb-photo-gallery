<?php
/**
 * SearchController - Photo search controller
 * Handles searches by title and description
 */

class SearchController {
    private $photoModel;
    
    public function __construct() {
        $this->photoModel = new PhotoModel();
    }
    
    /**
     * Runs a photo search
     */
    public function index() {
        $query = $_GET['q'] ?? '';
        $search_type = $_GET['type'] ?? 'title'; // title or description
        
        $photos = [];
        
        if (!empty($query)) {
            if ($search_type === 'description') {
                $photos = $this->photoModel->searchByDescription($query, true);
            } else {
                $photos = $this->photoModel->searchByTitle($query, true);
            }
        }
        
        $data = [
            'photos' => $photos,
            'query' => $query,
            'search_type' => $search_type,
            'title' => 'Search results: ' . htmlspecialchars($query)
        ];
        
        $this->loadView('search_results', $data);
    }
    
    /**
     * AJAX search (for autocomplete)
     */
    public function ajax() {
        header('Content-Type: application/json');
        
        $query = $_GET['q'] ?? '';
        $search_type = $_GET['type'] ?? 'title';
        
        if (empty($query)) {
            echo json_encode(['results' => []]);
            return;
        }
        
        if ($search_type === 'description') {
            $photos = $this->photoModel->searchByDescription($query, true);
        } else {
            $photos = $this->photoModel->searchByTitle($query, true);
        }
        
        // Format results for AJAX
        $results = [];
        foreach ($photos as $photo) {
            $results[] = [
                'id' => (string)$photo['_id'],
                'title' => $photo['title'],
                'description' => $photo['description'],
                'thumbnail' => $photo['thumbnail'],
                'user' => $photo['user_login']
            ];
        }
        
        echo json_encode(['results' => $results]);
    }
    
    /**
     * Advanced search
     */
    public function advanced() {
        $data = [
            'title' => 'Advanced Search'
        ];
        
        $this->loadView('search_advanced', $data);
    }
    
    /**
     * Renders a view inside the layout
     */
    private function loadView($view, $data = []) {
        extract($data);
        require_once VIEWS_PATH . '/layouts/template.php';
    }
}
