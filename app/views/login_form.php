<?php
/**
 * Login form view
 */
?>
<div class="auth-container">
    <div class="auth-box">
        <h1><i class="fas fa-sign-in-alt"></i> Log In</h1>
        
        <form action="/user/processLogin" method="POST" class="auth-form">
            <div class="form-group">
                <label for="login">
                    <i class="fas fa-user"></i> Username
                </label>
                <input type="text" id="login" name="login" required autofocus 
                       placeholder="Your username">
            </div>
            
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password
                </label>
                <input type="password" id="password" name="password" required 
                       placeholder="Your password">
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember" value="1">
                    <span>Remember me</span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-sign-in-alt"></i> Log In
            </button>
        </form>
        
        <div class="auth-footer">
            <p>No account yet? <a href="/user/register">Sign up here</a></p>
            <p><a href="#">Forgot your password?</a></p>
        </div>
    </div>
</div>
