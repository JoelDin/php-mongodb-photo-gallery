<?php
/**
 * Search results view
 */
?>
<div class="search-results-container">
    <div class="search-header">
        <h1><i class="fas fa-search"></i> Search Results</h1>
        <?php if (!empty($query)): ?>
            <p class="search-query">
                <?php if ($search_type === 'advanced'): ?>
                    Searching by <?php echo htmlspecialchars($query); ?>
                <?php else: ?>
                    Searching for "<?php echo htmlspecialchars($query); ?>"
                    in <?php echo $search_type === 'description' ? 'descriptions' : 'titles'; ?>
                <?php endif; ?>
            </p>
            <p class="search-count">
                <?php echo count($photos); ?> result(s) found
            </p>
        <?php endif; ?>
        <p><a href="/search/advanced"><i class="fas fa-search-plus"></i> Advanced search</a></p>
    </div>
    
    <?php if (empty($query)): ?>
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h2>Enter a search term</h2>
            <p>Use the search box in the menu to find photos</p>
        </div>
    <?php elseif (empty($photos)): ?>
        <div class="empty-state">
            <i class="fas fa-images"></i>
            <h2>No results found</h2>
            <p>Try other search terms</p>
        </div>
    <?php else: ?>
        <div class="gallery-grid">
            <?php foreach ($photos as $photo): ?>
                <div class="photo-card">
                    <a href="/gallery/view?id=<?php echo (string)$photo['_id']; ?>" class="photo-link">
                        <div class="photo-image">
                            <?php 
                            $thumbnail_path = '/public/images/' . $photo['thumbnail'];
                            ?>
                            <img src="<?php echo htmlspecialchars($thumbnail_path); ?>" 
                                 alt="<?php echo htmlspecialchars($photo['title']); ?>"
                                 loading="lazy">
                            <div class="photo-overlay">
                                <div class="photo-stats">
                                    <span><i class="fas fa-eye"></i> <?php echo $photo['views'] ?? 0; ?></span>
                                    <span><i class="fas fa-heart"></i> <?php echo $photo['likes'] ?? 0; ?></span>
                                </div>
                            </div>
                        </div>
                    </a>
                    <div class="photo-info">
                        <h3 class="photo-title">
                            <a href="/gallery/view?id=<?php echo (string)$photo['_id']; ?>">
                                <?php echo htmlspecialchars($photo['title']); ?>
                            </a>
                        </h3>
                        <?php if (!empty($photo['description'])): ?>
                            <p class="photo-description">
                                <?php echo htmlspecialchars(substr($photo['description'], 0, 100)); ?>
                                <?php if (strlen($photo['description']) > 100) echo '...'; ?>
                            </p>
                        <?php endif; ?>
                        <div class="photo-meta">
                            <span class="photo-author">
                                <i class="fas fa-user"></i>
                                <?php echo htmlspecialchars($photo['user_login']); ?>
                            </span>
                            <span class="photo-date">
                                <i class="fas fa-clock"></i>
                                <?php 
                                $date = $photo['upload_date']->toDateTime();
                                echo $date->format('Y-m-d');
                                ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
