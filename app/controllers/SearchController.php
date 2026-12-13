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
        // Requests coming from the advanced search form
        $criteria = [
            'title' => trim($_GET['title'] ?? ''),
            'description' => trim($_GET['description'] ?? ''),
            'author' => trim($_GET['author'] ?? ''),
            'date_from' => trim($_GET['date_from'] ?? '')
        ];
        if (array_filter($criteria)) {
            $this->advancedResults($criteria);
            return;
        }
        
        $query = trim($_GET['q'] ?? '');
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
     * Runs an advanced search and shows the results
     * @param array $criteria Non-empty search criteria
     */
    private function advancedResults($criteria) {
        $public_only = !empty($_GET['public_only']);
        $photos = $this->photoModel->advancedSearch($criteria, $_SESSION['user_id'] ?? null, $public_only);
        
        // Human-readable summary, e.g. title "sky", author "alice"
        $parts = [];
        foreach ($criteria as $field => $value) {
            if ($value !== '') {
                $parts[] = str_replace('_', ' ', $field) . ' "' . $value . '"';
            }
        }
        
        $data = [
            'photos' => $photos,
            'query' => implode(', ', $parts),
            'search_type' => 'advanced',
            'title' => 'Advanced Search Results'
        ];
        
        $this->loadView('search_results', $data);
    }
    
    /**
     * Renders a view inside the layout
     */
    private function loadView($view, $data = []) {
        extract($data);
        require_once VIEWS_PATH . '/layouts/template.php';
    }
}
