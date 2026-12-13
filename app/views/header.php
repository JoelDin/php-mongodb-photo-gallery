<?php
/**
 * Header - top bar with navigation
 */
?>
<header class="header">
    <div class="header-container">
        <div class="logo">
            <a href="/">
                <i class="fas fa-camera-retro"></i>
                <span>Web Gallery</span>
            </a>
        </div>
        
        <nav class="nav">
            <form action="/search" method="GET" class="search-form">
                <input type="text" name="q" placeholder="Search photos..." class="search-input" 
                       value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <select name="type" class="search-type">
                    <option value="title" <?php echo (isset($_GET['type']) && $_GET['type'] === 'title') ? 'selected' : ''; ?>>
                        By title
                    </option>
                    <option value="description" <?php echo (isset($_GET['type']) && $_GET['type'] === 'description') ? 'selected' : ''; ?>>
                        By description
                    </option>
                </select>
                <button type="submit" class="search-btn">
                    <i class="fas fa-search"></i>
                </button>
            </form>
            
            <ul class="nav-menu">
                <li><a href="/"><i class="fas fa-home"></i> Home</a></li>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="/gallery/upload"><i class="fas fa-upload"></i> Upload Photo</a></li>
                    <li><a href="/gallery/myPhotos"><i class="fas fa-images"></i> My Photos</a></li>
                    <li class="user-menu">
                        <a href="#" class="user-dropdown">
                            <?php if (!empty($_SESSION['user_photo'])): ?>
                                <img src="/public/profilesfoto/<?php echo htmlspecialchars($_SESSION['user_photo']); ?>" 
                                     alt="<?php echo htmlspecialchars($_SESSION['user_login']); ?>" 
                                     class="user-avatar">
                            <?php else: ?>
                                <i class="fas fa-user-circle"></i>
                            <?php endif; ?>
                            <span><?php echo htmlspecialchars($_SESSION['user_login']); ?></span>
                            <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="/user/profile"><i class="fas fa-user"></i> My Profile</a></li>
                            <li><a href="/user/logout"><i class="fas fa-sign-out-alt"></i> Log Out</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li><a href="/user/login"><i class="fas fa-sign-in-alt"></i> Log In</a></li>
                    <li><a href="/user/register" class="btn-register"><i class="fas fa-user-plus"></i> Sign Up</a></li>
                <?php endif; ?>
            </ul>
            
            <button class="mobile-menu-toggle" id="mobileMenuToggle">
                <i class="fas fa-bars"></i>
            </button>
        </nav>
    </div>
</header>
