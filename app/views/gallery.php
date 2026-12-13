<?php
/**
 * Gallery view - shows photos in a grid
 */
?>
<div class="gallery-header">
    <h1><?php echo isset($title) ? htmlspecialchars($title) : 'Photo Gallery'; ?></h1>
</div>

<?php if (empty($photos)): ?>
    <div class="empty-state">
        <i class="fas fa-images"></i>
        <h2>No photos to show</h2>
        <?php if (isset($_SESSION['user_id'])): ?>
            <p>Be the first to upload a photo!</p>
            <a href="/gallery/upload" class="btn btn-primary">
                <i class="fas fa-upload"></i> Upload Photo
            </a>
        <?php else: ?>
            <p>Log in to upload your photos</p>
            <a href="/user/login" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Log In
            </a>
        <?php endif; ?>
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
                    <?php if (!$photo['is_public']): ?>
                        <span class="photo-privacy">
                            <i class="fas fa-lock"></i> Private
                        </span>
                    <?php endif; ?>
                    
                    <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] === $photo['user_id']): ?>
                        <div class="photo-actions">
                            <button class="btn-icon btn-delete" 
                                    onclick="deletePhoto('<?php echo (string)$photo['_id']; ?>')"
                                    title="Delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (isset($total_pages) && $total_pages > 1): ?>
        <div class="pagination">
            <?php if ($current_page > 1): ?>
                <a href="?page=<?php echo $current_page - 1; ?>" class="pagination-link">
                    <i class="fas fa-chevron-left"></i> Previous
                </a>
            <?php endif; ?>
            
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <?php if ($i == $current_page): ?>
                    <span class="pagination-current"><?php echo $i; ?></span>
                <?php else: ?>
                    <a href="?page=<?php echo $i; ?>" class="pagination-link"><?php echo $i; ?></a>
                <?php endif; ?>
            <?php endfor; ?>
            
            <?php if ($current_page < $total_pages): ?>
                <a href="?page=<?php echo $current_page + 1; ?>" class="pagination-link">
                    Next <i class="fas fa-chevron-right"></i>
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
