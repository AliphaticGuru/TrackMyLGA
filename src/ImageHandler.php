<?php
/**
 * Image Handler
 * Handles image upload, compression, and resizing using PHP GD Library
 */

class ImageHandler {
    public static function processUpload($file) {
        // Validate file
        if (!self::validateFile($file)) {
            return ['success' => false, 'error' => 'Invalid file'];
        }

        // Generate unique filename
        $filename = self::generateFilename($file['name']);
        $filepath = UPLOAD_DIR . '/' . $filename;

        // Move uploaded file to temp directory first
        $tempfile = UPLOAD_TEMP_DIR . '/' . $filename;
        if (!move_uploaded_file($file['tmp_name'], $tempfile)) {
            return ['success' => false, 'error' => 'Failed to upload file'];
        }

        // Process and compress image
        $image_info = getimagesize($tempfile);
        if (!$image_info) {
            unlink($tempfile);
            return ['success' => false, 'error' => 'Invalid image file'];
        }

        // Create thumbnail
        $thumbnail_path = THUMBNAIL_DIR . '/' . 'thumb_' . $filename;
        if (!self::createThumbnail($tempfile, $thumbnail_path, $image_info[2])) {
            unlink($tempfile);
            return ['success' => false, 'error' => 'Failed to create thumbnail'];
        }

        // Compress original image
        if (!self::compressImage($tempfile, $filepath, $image_info[2])) {
            unlink($tempfile);
            unlink($thumbnail_path);
            return ['success' => false, 'error' => 'Failed to process image'];
        }

        // Clean up temp file
        unlink($tempfile);

        return [
            'success' => true,
            'filename' => $filename,
            'thumbnail' => 'thumb_' . $filename,
            'size' => filesize($filepath),
            'width' => $image_info[0],
            'height' => $image_info[1],
        ];
    }

    private static function validateFile($file) {
        // Check file size
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            return false;
        }

        // Check file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_type = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        if (!in_array($mime_type, ALLOWED_MIME_TYPES)) {
            return false;
        }

        // Check extension
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_EXTENSIONS)) {
            return false;
        }

        return true;
    }

    private static function generateFilename($original_name) {
        $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
        return uniqid('img_') . '_' . time() . '.' . $ext;
    }

    private static function createThumbnail($source, $destination, $image_type) {
        // Load image based on type
        $source_image = self::loadImage($source, $image_type);
        if (!$source_image) {
            return false;
        }

        // Get original dimensions
        $width = imagesx($source_image);
        $height = imagesy($source_image);

        // Calculate thumbnail dimensions (maintain aspect ratio)
        $ratio = min(THUMBNAIL_WIDTH / $width, THUMBNAIL_HEIGHT / $height);
        $new_width = intval($width * $ratio);
        $new_height = intval($height * $ratio);

        // Create thumbnail
        $thumbnail = imagecreatetruecolor($new_width, $new_height);
        
        // Preserve transparency for PNGs and GIFs
        if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
            imagecolortransparent($thumbnail, imagecolorallocate($thumbnail, 0, 0, 0));
            imagealphablending($thumbnail, false);
            imagesavealpha($thumbnail, true);
        }

        imagecopyresampled($thumbnail, $source_image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

        // Save thumbnail
        $result = self::saveImage($thumbnail, $destination, $image_type);
        imagedestroy($source_image);
        imagedestroy($thumbnail);

        return $result;
    }

    private static function compressImage($source, $destination, $image_type) {
        // Load image
        $source_image = self::loadImage($source, $image_type);
        if (!$source_image) {
            return false;
        }

        $width = imagesx($source_image);
        $height = imagesy($source_image);

        // Check if resizing is needed
        if ($width > MAX_IMAGE_WIDTH || $height > MAX_IMAGE_HEIGHT) {
            $ratio = min(MAX_IMAGE_WIDTH / $width, MAX_IMAGE_HEIGHT / $height);
            $new_width = intval($width * $ratio);
            $new_height = intval($height * $ratio);

            $resized = imagecreatetruecolor($new_width, $new_height);
            
            if ($image_type == IMAGETYPE_PNG || $image_type == IMAGETYPE_GIF) {
                imagealphablending($resized, false);
                imagesavealpha($resized, true);
            }

            imagecopyresampled($resized, $source_image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
            imagedestroy($source_image);
            $source_image = $resized;
        }

        // Save compressed image
        $result = self::saveImage($source_image, $destination, $image_type);
        imagedestroy($source_image);

        return $result;
    }

    private static function loadImage($path, $image_type) {
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                return imagecreatefromjpeg($path);
            case IMAGETYPE_PNG:
                return imagecreatefrompng($path);
            case IMAGETYPE_GIF:
                return imagecreatefromgif($path);
            default:
                return false;
        }
    }

    private static function saveImage($image, $destination, $image_type) {
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                return imagejpeg($image, $destination, IMAGE_QUALITY);
            case IMAGETYPE_PNG:
                return imagepng($image, $destination, 9);
            case IMAGETYPE_GIF:
                return imagegif($image, $destination);
            default:
                return false;
        }
    }
}
