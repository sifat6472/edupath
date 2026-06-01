<?php
namespace App\Services;

class FileService
{
    private string $uploadPath;
    private array $allowedExtensions = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    private int $maxSize = 5 * 1024 * 1024; // 5MB

    public function __construct()
    {
        $this->uploadPath = BASE_PATH . '/storage/uploads';
        if (!is_dir($this->uploadPath)) {
            mkdir($this->uploadPath, 0755, true);
        }
    }

    public function upload(array $file, int $userId, string $category = 'general'): ?array
    {
        if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        if ($file['size'] > $this->maxSize) {
            throw new \Exception('File too large. Max 5MB.');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $this->allowedExtensions)) {
            throw new \Exception('File type not allowed. Use PDF, DOC, DOCX, or images.');
        }

        // Safe unique filename
        $safeName = $userId . '_' . $category . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = $this->uploadPath . '/' . $safeName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            throw new \Exception('Failed to save uploaded file.');
        }

        return [
            'original_name' => $file['name'],
            'stored_name' => $safeName,
            'size' => $file['size'],
            'category' => $category,
            'uploaded_at' => date('Y-m-d H:i:s'),
        ];
    }

    public function uploadMultiple(array $files, int $userId, string $category = 'general'): array
    {
        $uploaded = [];
        // Handle multiple-file form structure
        if (is_array($files['name'])) {
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
                $singleFile = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i],
                ];
                $result = $this->upload($singleFile, $userId, $category);
                if ($result) $uploaded[] = $result;
            }
        }
        return $uploaded;
    }
}