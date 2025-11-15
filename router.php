<?php
// 1. Fetch the full path from the URL (e.g., 'UserMngmnt/User/index' or 'register')
// The path is assumed to be available via a mechanism set up in .htaccess, 
// here we simulate it with $_GET['path'].
$fullPath = $_GET['path'] ?? '';

// Split the path into segments and remove any empty strings resulting from leading/trailing slashes.
$segments = array_filter(explode('/', $fullPath), 'strlen'); 

if (empty($segments)) {
    // Case: Root access (e.g., /front/)
    // Assume the main index file is located at the root of the /front/ directory.
    $targetFile = __DIR__ . '/index.php'; 
    
} else {
    $id = null;
    $lastSegment = end($segments);
    
    // 2. ID Detection: Check if the last segment is a non-negative numeric value.
    if (is_numeric($lastSegment) && $lastSegment >= 0) {
        $id = array_pop($segments); // Separate the ID from the path segments
        $_GET['id'] = $id; // Set the ID parameter for controller usage
    }
    
    // 3. Determine Target File Path: The remaining segments form the file path relative to /front/.
    $filenamePath = implode('/', $segments);
    
    // The target file must exist in the /front/ directory and must have a .php extension.
    $targetFile = __DIR__ . '/' . $filenamePath . '.php';
}

// 4. File Execution
if (file_exists($targetFile)) {
    require $targetFile;
} else {
    // File not found: Handle 404 error
    http_response_code(404);
    
    // Output for debugging the path resolution
    $requestedPath = $fullPath ?: 'index';
    echo "<h1>404 Error: Path ('" . htmlspecialchars($requestedPath) . "') Not Found.</h1>";
    echo "<p>File attempted: " . htmlspecialchars($targetFile) . "</p>";
}

// Exit the script execution
exit();
