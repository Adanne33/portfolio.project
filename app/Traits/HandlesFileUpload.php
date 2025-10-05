<?php

namespace App\Traits;

trait HandlesFileUpload
{
    public function handlePhotoUpload(string $fieldName, string $uploadSubDir)
    {
        if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            $maxSize = 10 * 1024 * 1024; // 10MB

            $fileSize = $_FILES[$fieldName]['size'];
            $fileName = $_FILES[$fieldName]['name'];
            $tmpName  = $_FILES[$fieldName]['tmp_name'];
            $fileType = mime_content_type($tmpName);

            // Validate file type
            if (!in_array($fileType, $allowedTypes)) {
                $_SESSION['error'] = "Invalid file type. Only JPG, JPEG, and PNG are allowed.";
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit();
            }

            // Validate file size
            if ($fileSize > $maxSize) {
                $_SESSION['error'] = "File is too large. Maximum file size is 10MB.";
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit();
            }

            // Upload to public/uploads/{subdir}
            $uploadDir = dirname(__DIR__, 2) . "/public/storage/$uploadSubDir/";
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $photoName = uniqid() . '_' . basename($fileName);
            $targetFile = $uploadDir . $photoName;

            if (move_uploaded_file($tmpName, $targetFile)) {
                // Save only the relative path (for use in <img src>)
                return ['path' => "$uploadSubDir/$photoName"];
            } else {
                $_SESSION['error'] = "Failed to upload photo.";
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit();
            }
        } else {
            return ['path' => null];
        }
    }
}

