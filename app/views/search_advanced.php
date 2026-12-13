<?php
/**
 * Advanced search view
 */
?>
<div class="search-advanced-container">
    <h1><i class="fas fa-search-plus"></i> Advanced Search</h1>
    
    <div class="search-advanced-box">
        <form action="/search" method="GET" class="advanced-search-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="search_title">
                        <i class="fas fa-heading"></i> Search in Titles
                    </label>
                    <input type="text" id="search_title" name="title" 
                           placeholder="Words in the title">
                </div>
                
                <div class="form-group">
                    <label for="search_description">
                        <i class="fas fa-align-left"></i> Search in Descriptions
                    </label>
                    <input type="text" id="search_description" name="description" 
                           placeholder="Words in the description">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="search_author">
                        <i class="fas fa-user"></i> Author
                    </label>
                    <input type="text" id="search_author" name="author" 
                           placeholder="Username">
                </div>
                
                <div class="form-group">
                    <label for="search_date">
                        <i class="fas fa-calendar"></i> From date
                    </label>
                    <input type="date" id="search_date" name="date_from">
                </div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="public_only" value="1" checked>
                    <span>Public photos only</span>
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Search
                </button>
                <a href="/" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
    
    <div class="search-tips">
        <h3><i class="fas fa-lightbulb"></i> Search Tips</h3>
        <ul>
            <li>You can combine several search criteria</li>
            <li>Search is case-insensitive</li>
            <li>Use specific keywords for better results</li>
            <li>Empty fields are ignored</li>
        </ul>
    </div>
</div>

<style>
.search-advanced-container {
    max-width: 800px;
    margin: 0 auto;
}

.search-advanced-box {
    background: white;
    padding: 2rem;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 2rem;
}

.form-row {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1rem;
    margin-bottom: 1rem;
}

.search-tips {
    background: #f0f8ff;
    padding: 1.5rem;
    border-radius: 10px;
    border-left: 4px solid #3498db;
}

.search-tips h3 {
    margin-bottom: 1rem;
    color: #3498db;
}

.search-tips ul {
    list-style-position: inside;
    color: #666;
}

.search-tips li {
    margin-bottom: 0.5rem;
}
</style>
