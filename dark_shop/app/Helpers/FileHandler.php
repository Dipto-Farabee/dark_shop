<?php
/**
 * FileHandler — secure file upload and signed download URL generation.
 */
class FileHandler {
    /** Upload a product file, return stored filename or false */
    public static function uploadProduct(array $file): string|false {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size'] > MAX_FILE_SIZE) return false;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, ALLOWED_EXTENSIONS, true)) return false;

        // Sanitize original name
        $originalName = preg_replace('/[^a-zA-Z0-9_.-]/', '_', $file['name']);
        $fileName = uniqid('prod_', true) . '_' . $originalName;
        $destination = UPLOAD_PATH . $fileName;

        if (!is_dir(UPLOAD_PATH)) {
            mkdir(UPLOAD_PATH, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            return $fileName;
        }
        return false;
    }

    /** Upload a preview image, return filename or false */
    public static function uploadImage(array $file, string $dir = 'images'): string|false {
        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowed, true)) return false;

        $dir = ROOT_PATH . '/public/uploads/' . $dir . '/';
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        $fileName = uniqid('img_', true) . '.' . $ext;
        if (move_uploaded_file($file['tmp_name'], $dir . $fileName)) {
            return $fileName;
        }
        return false;
    }

    /** Generate a signed, time-limited download token */
    public static function generateDownloadToken(int $orderItemId, int $userId): string {
        $expires = time() + DOWNLOAD_TOKEN_LIFETIME;
        $data    = "{$orderItemId}:{$userId}:{$expires}";
        $sig     = hash_hmac('sha256', $data, DOWNLOAD_SECRET);
        return base64_encode("{$data}:{$sig}");
    }

    /** Validate a download token, return [orderItemId, userId] or false */
    public static function validateDownloadToken(string $token): array|false {
        $decoded = base64_decode($token);
        if (!$decoded) return false;

        $parts = explode(':', $decoded);
        if (count($parts) !== 4) return false;

        [$orderItemId, $userId, $expires, $sig] = $parts;
        if (time() > (int)$expires) return false;

        $data     = "{$orderItemId}:{$userId}:{$expires}";
        $expected = hash_hmac('sha256', $data, DOWNLOAD_SECRET);
        if (!hash_equals($expected, $sig)) return false;

        return [(int)$orderItemId, (int)$userId];
    }

    /** Stream a file download securely */
    public static function streamDownload(string $filePath, string $fileName): void {
        if (!file_exists($filePath)) {
            http_response_code(404);
            die('File not found.');
        }
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($fileName) . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        ob_clean();
        flush();
        readfile($filePath);
        exit;
    }

    public static function deleteFile(string $fileName): void {
        $path = UPLOAD_PATH . $fileName;
        if (file_exists($path)) unlink($path);
    }
}
