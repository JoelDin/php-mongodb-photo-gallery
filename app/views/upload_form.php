<?php
/**
 * Photo upload form view
 */
?>
<div class="upload-container">
    <h1><i class="fas fa-upload"></i> Upload a New Photo</h1>
    
    <form id="uploadForm" enctype="multipart/form-data" class="upload-form">
        <div class="form-group">
            <label for="photo">
                <i class="fas fa-image"></i> Choose a Photo *
                <span class="form-hint">(JPG, PNG or GIF - 5MB max)</span>
            </label>
            <div class="file-input-wrapper">
                <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/gif" required>
                <label for="photo" class="file-label">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Click to choose a file or drag it here</span>
                </label>
            </div>
            <div id="imagePreview" class="image-preview"></div>
        </div>
        
        <div class="form-group">
            <label for="title">
                <i class="fas fa-heading"></i> Title *
            </label>
            <input type="text" id="title" name="title" required maxlength="100" 
                   placeholder="Photo title">
        </div>
        
        <div class="form-group">
            <label for="description">
                <i class="fas fa-align-left"></i> Description
            </label>
            <textarea id="description" name="description" rows="4" maxlength="500" 
                      placeholder="Describe your photo (optional)"></textarea>
            <small class="char-counter">0/500 characters</small>
        </div>
        
        <div class="form-group">
            <label class="checkbox-label">
                <input type="checkbox" id="is_public" name="is_public" value="1" checked>
                <span><i class="fas fa-globe"></i> Public photo (visible to everyone)</span>
            </label>
            <small class="form-hint">If unchecked, the photo is private and only you can see it</small>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary" id="submitBtn">
                <i class="fas fa-upload"></i> Upload Photo
            </button>
            <a href="/" class="btn btn-secondary">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
        
        <div id="uploadProgress" class="upload-progress" style="display: none;">
            <div class="progress-bar">
                <div class="progress-fill" id="progressFill"></div>
            </div>
            <p class="progress-text" id="progressText">Uploading...</p>
        </div>
        
        <div id="uploadMessage" class="upload-message"></div>
    </form>
</div>

<script>
// Image preview
document.getElementById('photo').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.getElementById('imagePreview');
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
        
        // Update the label
        document.querySelector('.file-label span').textContent = file.name;
    }
});

// Character counter
document.getElementById('description').addEventListener('input', function(e) {
    const length = e.target.value.length;
    document.querySelector('.char-counter').textContent = length + '/500 characters';
});

// Form submission
document.getElementById('uploadForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const submitBtn = document.getElementById('submitBtn');
    const progress = document.getElementById('uploadProgress');
    const message = document.getElementById('uploadMessage');
    
    // Disable the button and show progress
    submitBtn.disabled = true;
    progress.style.display = 'block';
    message.innerHTML = '';
    
    // AJAX request
    fetch('/gallery/processUpload', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            message.innerHTML = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ' + data.message + '</div>';
            setTimeout(() => {
                window.location.href = '/gallery/myPhotos';
            }, 1500);
        } else {
            message.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> ' + data.message + '</div>';
            submitBtn.disabled = false;
        }
        progress.style.display = 'none';
    })
    .catch(error => {
        message.innerHTML = '<div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> Error uploading the photo</div>';
        submitBtn.disabled = false;
        progress.style.display = 'none';
    });
});
</script>
