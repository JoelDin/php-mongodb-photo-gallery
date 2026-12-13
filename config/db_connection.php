<?php
/**
 * MongoDB connection settings
 * Provides the shared database connection
 */

// MongoDB settings (can be overridden with environment variables)
define('MONGODB_HOST', getenv('MONGODB_HOST') ?: 'localhost');
define('MONGODB_PORT', (int)(getenv('MONGODB_PORT') ?: 27017));
define('MONGODB_DATABASE', getenv('MONGODB_DATABASE') ?: 'web_gallery');

// Authentication settings (optional)
define('MONGODB_USERNAME', getenv('MONGODB_USERNAME') ?: '');
define('MONGODB_PASSWORD', getenv('MONGODB_PASSWORD') ?: '');

/**
 * Returns the low-level MongoDB connection (PECL extension only, no Composer)
 * @return MongoDB\Driver\Manager|null
 */
function getMongoConnection() {
    static $manager = null;

    if ($manager === null) {
        try {
            // Make sure the MongoDB extension is installed
            if (!class_exists('MongoDB\Driver\Manager')) {
                throw new Exception('The MongoDB PHP driver is not installed. Enable the mongodb extension in php.ini');
            }

            // Build the connection URI
            $connection_string = 'mongodb://';

            if (!empty(MONGODB_USERNAME) && !empty(MONGODB_PASSWORD)) {
                $connection_string .= MONGODB_USERNAME . ':' . MONGODB_PASSWORD . '@';
            }

            $connection_string .= MONGODB_HOST . ':' . MONGODB_PORT;

            // Create the MongoDB manager using the PECL extension only
            $manager = new MongoDB\Driver\Manager($connection_string);

            // Connection test
            $command = new MongoDB\Driver\Command(['ping' => 1]);
            $manager->executeCommand(MONGODB_DATABASE, $command);

        } catch (Exception $e) {
            error_log("MongoDB connection error: " . $e->getMessage());
            die("Database connection error. Check that MongoDB is running and that mongodb.so is enabled in php.ini");
        }
    }

    return $manager;
}

/**
 * Helper that returns a MongoDB collection
 * @param string $collection_name Collection name
 * @return MongoDB\Collection
 */
function getCollection($collection_name) {
    // This project needs the mongodb/mongodb library from Composer:
    // the PECL extension alone does not provide the object-oriented API
    if (!class_exists('MongoDB\Client')) {
        die('ERROR: This project requires the mongodb/mongodb Composer library.<br>
             Please run: composer install');
    }

    static $client = null;
    if ($client === null) {
        $connection_string = 'mongodb://';
        if (!empty(MONGODB_USERNAME) && !empty(MONGODB_PASSWORD)) {
            $connection_string .= MONGODB_USERNAME . ':' . MONGODB_PASSWORD . '@';
        }
        $connection_string .= MONGODB_HOST . ':' . MONGODB_PORT;

        $client = new MongoDB\Client($connection_string);
    }

    return $client->{MONGODB_DATABASE}->{$collection_name};
}

// Collection names
define('COLLECTION_PHOTOS', 'photos');
define('COLLECTION_USERS', 'users');
