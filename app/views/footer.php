<?php
/**
 * Footer
 */
?>
<footer class="footer">
    <div class="footer-container">
        <div class="footer-section">
            <h3><i class="fas fa-camera-retro"></i> Web Gallery</h3>
            <p>Share your best photos with the world</p>
        </div>
        
        <div class="footer-section">
            <h4>Links</h4>
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="/search/advanced">Advanced Search</a></li>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="/gallery/myPhotos">My Photos</a></li>
                <?php endif; ?>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Information</h4>
            <ul>
                <li><a href="#">About</a></li>
                <li><a href="#">Terms of Use</a></li>
                <li><a href="#">Privacy</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </div>
        
        <div class="footer-section">
            <h4>Follow Us</h4>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="#" aria-label="Pinterest"><i class="fab fa-pinterest"></i></a>
            </div>
        </div>
    </div>
    
    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Web Gallery. Server-Side Web Development university project.</p>
    </div>
</footer>
