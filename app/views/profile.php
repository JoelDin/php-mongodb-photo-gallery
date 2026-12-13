<?php
/**
 * User profile view
 */
?>
<div class="profile-container">
    <div class="profile-header">
        <div class="profile-avatar">
            <?php if (!empty($user['profile_photo'])): ?>
                <img src="/public/profilesfoto/<?php echo htmlspecialchars($user['profile_photo']); ?>" 
                     alt="<?php echo htmlspecialchars($user['login']); ?>">
            <?php else: ?>
                <i class="fas fa-user-circle"></i>
            <?php endif; ?>
        </div>
        <div class="profile-info">
            <h1><?php echo htmlspecialchars($user['login']); ?></h1>
            <?php if (!empty($user['full_name'])): ?>
                <p class="profile-fullname"><?php echo htmlspecialchars($user['full_name']); ?></p>
            <?php endif; ?>
            <p class="profile-email">
                <i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?>
            </p>
            <p class="profile-date">
                <i class="fas fa-calendar"></i> Member since 
                <?php 
                $date = $user['registration_date']->toDateTime();
                echo $date->format('Y-m-d');
                ?>
            </p>
        </div>
    </div>
    
    <div class="profile-actions">
        <a href="/gallery/myPhotos" class="btn btn-primary">
            <i class="fas fa-images"></i> View My Photos
        </a>
        <button class="btn btn-secondary" onclick="toggleEditProfile()">
            <i class="fas fa-edit"></i> Edit Profile
        </button>
    </div>
    
    <div id="editProfile" class="profile-edit" style="display: none;">
        <h2>Edit Profile</h2>
        <form id="profileForm" class="profile-form">
            <div class="form-group">
                <label for="full_name">
                    <i class="fas fa-id-card"></i> Full Name
                </label>
                <input type="text" id="full_name" name="full_name" 
                       value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> Email
                </label>
                <input type="email" id="email" name="email" 
                       value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Changes
                </button>
                <button type="button" class="btn btn-secondary" onclick="toggleEditProfile()">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </div>
        </form>
        
        <div id="profileMessage" class="profile-message"></div>
    </div>
</div>

<script>
function toggleEditProfile() {
    const editSection = document.getElementById('editProfile');
    editSection.style.display = editSection.style.display === 'none' ? 'block' : 'none';
}

document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const message = document.getElementById('profileMessage');
    
    fetch('/user/updateProfile', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            message.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ' + data.message + '</div>';
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            message.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' + data.message + '</div>';
        }
    })
    .catch(error => {
        message.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Error updating the profile</div>';
    });
});
</script>
