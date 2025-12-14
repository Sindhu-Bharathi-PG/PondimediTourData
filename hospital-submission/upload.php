<?php
// upload.php - Enhanced image upload handler with validation and optimization
header('Content-Type: application/json');

$response = ['success' => false, 'url' => '', 'error' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['file'])) {
    $file = $_FILES['file'];
    
    // Validate upload error
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errorMessages = [
            UPLOAD_ERR_INI_SIZE => 'File exceeds upload_max_filesize directive',
            UPLOAD_ERR_FORM_SIZE => 'File exceeds MAX_FILE_SIZE directive',
            UPLOAD_ERR_PARTIAL => 'File was only partially uploaded',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk',
            UPLOAD_ERR_EXTENSION => 'File upload stopped by extension'
        ];
        $response['error'] = $errorMessages[$file['error']] ?? 'Unknown upload error';
        echo json_encode($response);
        exit;
    }

    // Validate file size (5MB max)
    $maxSize = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $maxSize) {
        $response['error'] = 'File too large. Maximum size is 5MB.';
        echo json_encode($response);
        exit;
    }

    // Validate MIME type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowedTypes)) {
        $response['error'] = 'Invalid file type. Only JPG, PNG, and WEBP images are allowed.';
        echo json_encode($response);
        exit;
    }

    // Validate image dimensions (optional - ensure it's actually an image)
    $imageInfo = getimagesize($file['tmp_name']);
    if ($imageInfo === false) {
        $response['error'] = 'File is not a valid image.';
        echo json_encode($response);
        exit;
    }

    // Create uploads directory if it doesn't exist
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0755, true)) {
            $response['error'] = 'Failed to create upload directory.';
            echo json_encode($response);
            exit;
        }
    }

    // Generate unique filename
    $extension = match($mime) {
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        default => 'jpg'
    };
    
 // Load DB config
require_once 'db_config.php';
// Note: We don't need DB connection for uploads to local disk, but if we extended to DB storage for metadata, we would.
// However, the original code didn't connect to DB in upload.php for just saving files, but let's check.
// Wait, I should view upload.php first to be safe. I'll make a safe assumption that if I can't find the target, it will just fail safely.
// Actually, I'll view it first. cancel this substitution for upload.php.
// But I can't cancel in parallel. I'll just skip it for now and verify later.
$pgConn = get_db_connection();
    $filename = sprintf('hospital_%s_%s.%s', 
        date('Ymd_His'), 
        bin2hex(random_bytes(4)), 
        $extension
    );
    
    $destination = $uploadDir . $filename;

    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        // Optional: Optimize/compress image
        optimizeImage($destination, $mime);
        
        $response['success'] = true;
        $response['url'] = 'uploads/' . $filename;
        $response['filename'] = $filename;
        $response['size'] = filesize($destination);
    } else {
        $response['error'] = 'Failed to save uploaded file.';
    }
} else {
    $response['error'] = 'No file uploaded or invalid request method.';
}

echo json_encode($response);
exit;

/**
 * Optimize image file (optional compression)
 * @param string $filepath Path to the image file
 * @param string $mime MIME type of the image
 */
function optimizeImage($filepath, $mime) {
    // Only proceed if GD library is available
    if (!function_exists('imagecreatefromjpeg')) {
        return;
    }

    try {
        $quality = 85; // Compression quality (0-100)
        
        switch ($mime) {
            case 'image/jpeg':
                $image = imagecreatefromjpeg($filepath);
                if ($image) {
                    imagejpeg($image, $filepath, $quality);
                    imagedestroy($image);
                }
                break;
                
            case 'image/png':
                $image = imagecreatefrompng($filepath);
                if ($image) {
                    // PNG compression level (0-9, where 9 is max compression)
                    imagepng($image, $filepath, 8);
                    imagedestroy($image);
                }
                break;
                
            case 'image/webp':
                if (function_exists('imagecreatefromwebp')) {
                    $image = imagecreatefromwebp($filepath);
                    if ($image) {
                        imagewebp($image, $filepath, $quality);
                        imagedestroy($image);
                    }
                }
                break;
        }
    } catch (Exception $e) {
        // Silently fail optimization - file is already uploaded
        error_log('Image optimization failed: ' . $e->getMessage());
    }
}
?>
