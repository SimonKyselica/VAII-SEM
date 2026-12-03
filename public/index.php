<?php

// Require the class loader to enable automatic loading of classes
require __DIR__ . '/../Framework/ClassLoader.php';

use Framework\Core\App;


// The session cookie: not readable from JavaScript, and not sent with POST requests from other sites
ini_set('session.cookie_httponly', '1');
ini_set('session.cookie_samesite', 'Lax');


try {
    // Create an instance of the App class
    $app = new App();

    // Run the application
    $app->run();
} catch (Exception $e) {
    // Handle any exceptions that occur during the application run
    die('An error occurred: ' . $e->getMessage());
}
