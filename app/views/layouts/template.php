<?php
/**
 * Main template - base layout of the application
 * Includes the header, the page content and the footer
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? htmlspecialchars($title) . ' - ' : ''; ?>Web Gallery</title>
    <link rel="stylesheet" href="/public/assets/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include VIEWS_PATH . '/header.php'; ?>
    
    <main class="container">
        <?php 
        // Flash messages
        if (isset($_SESSION['error'])): 
        ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?php echo htmlspecialchars($_SESSION['error']); ?>
            </div>
        <?php 
            unset($_SESSION['error']);
        endif; 
        ?>
        
        <?php 
        if (isset($_SESSION['success'])): 
        ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?php echo htmlspecialchars($_SESSION['success']); ?>
            </div>
        <?php 
            unset($_SESSION['success']);
        endif; 
        ?>
        
        <?php 
        // Render the requested view
        $view_file = VIEWS_PATH . '/' . $view . '.php';
        if (file_exists($view_file)) {
            include $view_file;
        } else {
            echo '<p class="error">View not found: ' . htmlspecialchars($view) . '</p>';
        }
        ?>
    </main>
    
    <?php include VIEWS_PATH . '/footer.php'; ?>
    
    <script src="/public/assets/script.js"></script>
</body>
</html>
