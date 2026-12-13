<?php
/**
 * Sign-up form view
 */
?>
<div class="auth-container">
    <div class="auth-box">
        <h1><i class="fas fa-user-plus"></i> Create Account</h1>
        
        <form action="/user/processRegister" method="POST" enctype="multipart/form-data" class="auth-form">
            <div class="form-group">
                <label for="login">
                    <i class="fas fa-user"></i> Username *
                </label>
                <input type="text" id="login" name="login" required autofocus 
                       placeholder="Choose a username" 
                       pattern="[a-zA-Z0-9_]{3,20}"
                       title="Letters, numbers and underscores only (3-20 characters)">
                <small class="form-hint">Letters, numbers and underscores only (3-20 characters)</small>
            </div>
            
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email *
                </label>
                <input type="email" id="email" name="email" required 
                       placeholder="you@example.com">
            </div>
            
            <div class="form-group">
                <label for="full_name">
                    <i class="fas fa-id-card"></i> Full Name
                </label>
                <input type="text" id="full_name" name="full_name" 
                       placeholder="Your full name (optional)">
            </div>
            
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> Password *
                </label>
                <input type="password" id="password" name="password" required 
                       placeholder="At least 6 characters" 
                       minlength="6">
                <div class="password-strength" id="passwordStrength"></div>
            </div>
            
            <div class="form-group">
                <label for="password_confirm">
                    <i class="fas fa-lock"></i> Confirm Password *
                </label>
                <input type="password" id="password_confirm" name="password_confirm" required 
                       placeholder="Repeat your password">
            </div>
            
            <div class="form-group">
                <label for="profile_photo">
                    <i class="fas fa-camera"></i> Profile Photo
                    <span class="form-hint">(Optional - JPG, PNG or GIF)</span>
                </label>
                <div class="file-input-wrapper">
                    <input type="file" id="profile_photo" name="profile_photo" 
                           accept="image/jpeg,image/png,image/gif">
                    <label for="profile_photo" class="file-label-small">
                        <i class="fas fa-image"></i>
                        <span>Choose a photo</span>
                    </label>
                </div>
                <div id="profilePreview" class="profile-preview"></div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="terms" required>
                    <span>I accept the <a href="#" target="_blank">terms and conditions</a></span>
                </label>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fas fa-user-plus"></i> Create Account
            </button>
        </form>
        
        <div class="auth-footer">
            <p>Already have an account? <a href="/user/login">Log in here</a></p>
        </div>
    </div>
</div>

<script>
// Profile photo preview
document.getElementById('profile_photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('profilePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
        
        // Update the label
        document.querySelector('.file-label-small span').textContent = file.name;
    }
});

// Password checks
document.getElementById('password').addEventListener('input', function(e) {
    const password = e.target.value;
    const strength = document.getElementById('passwordStrength');
    
    if (password.length === 0) {
        strength.innerHTML = '';
        return;
    }
    
    let score = 0;
    if (password.length >= 6) score++;
    if (password.length >= 10) score++;
    if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
    if (/[0-9]/.test(password)) score++;
    if (/[^a-zA-Z0-9]/.test(password)) score++;
    
    const levels = ['Very weak', 'Weak', 'Medium', 'Strong', 'Very strong'];
    const colors = ['#ff0000', '#ff6600', '#ffcc00', '#66cc00', '#00cc00'];
    
    strength.innerHTML = '<div style="background-color: ' + colors[score - 1] + '; width: ' + (score * 20) + '%; height: 5px;"></div>' +
                        '<small style="color: ' + colors[score - 1] + ';">' + levels[score - 1] + '</small>';
});

document.getElementById('password_confirm').addEventListener('input', function(e) {
    const password = document.getElementById('password').value;
    const confirm = e.target.value;
    
    if (confirm.length > 0 && password !== confirm) {
        e.target.setCustomValidity('Passwords do not match');
    } else {
        e.target.setCustomValidity('');
    }
});
</script>
