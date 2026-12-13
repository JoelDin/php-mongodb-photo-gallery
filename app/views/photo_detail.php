<?php
/**
 * Photo detail view
 */
?>
<div class="photo-detail-container">
    <div class="photo-detail">
        <div class="photo-detail-image">
            <img src="/public/images/<?php echo htmlspecialchars($photo['filename']); ?>" 
                 alt="<?php echo htmlspecialchars($photo['title']); ?>">
        </div>
        
        <div class="photo-detail-info">
            <h1 class="photo-detail-title"><?php echo htmlspecialchars($photo['title']); ?></h1>
            
            <div class="photo-detail-author">
                <?php if (!empty($photo['user_photo'])): ?>
                    <img src="/public/profilesfoto/<?php echo htmlspecialchars($photo['user_photo']); ?>" 
                         alt="<?php echo htmlspecialchars($photo['user_login']); ?>" 
                         class="author-avatar">
                <?php else: ?>
                    <i class="fas fa-user-circle author-icon"></i>
                <?php endif; ?>
                <div>
                    <strong><?php echo htmlspecialchars($photo['user_login']); ?></strong>
                    <span class="photo-date">
                        <?php 
                        $date = $photo['upload_date']->toDateTime();
                        echo $date->format('Y-m-d H:i');
                        ?>
                    </span>
                </div>
            </div>
            
            <?php if (!empty($photo['description'])): ?>
                <div class="photo-detail-description">
                    <h3><i class="fas fa-align-left"></i> Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($photo['description'])); ?></p>
                </div>
            <?php endif; ?>
            
            <div class="photo-detail-stats">
                <div class="stat-item">
                    <i class="fas fa-eye"></i>
                    <span><?php echo $photo['views'] ?? 0; ?> views</span>
                </div>
                <div class="stat-item">
                    <i class="fas fa-heart"></i>
                    <span><?php echo $photo['likes'] ?? 0; ?> likes</span>
                </div>
                <div class="stat-item">
                    <?php if ($photo['is_public']): ?>
                        <i class="fas fa-globe"></i>
                        <span>Public</span>
                    <?php else: ?>
                        <i class="fas fa-lock"></i>
                        <span>Private</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] === $photo['user_id']): ?>
                <div class="photo-detail-actions">
                    <button class="btn btn-danger" onclick="deletePhoto('<?php echo (string)$photo['_id']; ?>')">
                        <i class="fas fa-trash"></i> Delete Photo
                    </button>
                </div>
            <?php endif; ?>
            
            <div class="photo-detail-back">
                <a href="/" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to the gallery
                </a>
            </div>
        </div>
    </div>
</div>
