/**
 * MongoDB initialization script
 * Creates the collections and indexes the application needs
 *
 * Usage: mongosh < init_db.js
 * Or from the mongo shell: load('init_db.js')
 */

// Select/create the database
use web_gallery;

// Photos collection
db.createCollection('photos');

// Indexes for photos
db.photos.createIndex({ "title": "text", "description": "text" });
db.photos.createIndex({ "user_id": 1 });
db.photos.createIndex({ "is_public": 1 });
db.photos.createIndex({ "upload_date": -1 });

// Users collection
db.createCollection('users');

// Indexes for users
db.users.createIndex({ "login": 1 }, { unique: true });
db.users.createIndex({ "email": 1 }, { unique: true });

// Success message
print("✓ Database 'web_gallery' initialized");
print("✓ Collections created: photos, users");
print("✓ Indexes created");

// List collections
print("\nAvailable collections:");
db.getCollectionNames().forEach(function(col) {
    print("  - " + col);
});

// Optional: insert a test user
// Note: the password must be hashed by the PHP application
print("\nTo create your first user, sign up from the web application.");
print("Or create a user manually with:");
print('db.users.insertOne({');
print('  login: "admin",');
print('  password: "$2y$10$...hash_generated_with_php...",');
print('  email: "admin@gallery.com",');
print('  full_name: "Administrator",');
print('  registration_date: new Date(),');
print('  is_active: true');
print('});');
