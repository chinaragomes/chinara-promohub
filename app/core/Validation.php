<?php
namespace App\Core;

class Validation
{
    /**
     * Validate image upload
     */
    public static function validateImage($file, $maxSize = null, $allowedTypes = null)
    {
        $maxSize = $maxSize ?? UPLOAD_MAX_SIZE;
        $allowedTypes = $allowedTypes ?? UPLOAD_ALLOWED_TYPES;

        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return ['valid' => false, 'error' => 'Erro no upload do arquivo.'];
        }

        // Check file size
        if ($file['size'] > $maxSize) {
            return ['valid' => false, 'error' => 'Arquivo muito grande. Tamanho máximo: ' . ($maxSize / 1024 / 1024) . 'MB'];
        }

        // Check file type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = [
            'image/jpeg' => ['jpg', 'jpeg'],
            'image/png' => ['png'],
            'image/gif' => ['gif'],
            'image/webp' => ['webp']
        ];

        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($extension, $allowedTypes) || !isset($allowedMimes[$mimeType])) {
            return ['valid' => false, 'error' => 'Tipo de arquivo não permitido. Use: ' . implode(', ', $allowedTypes)];
        }

        // Additional security: verify it's actually an image
        $imageInfo = @getimagesize($file['tmp_name']);
        if ($imageInfo === false) {
            return ['valid' => false, 'error' => 'Arquivo não é uma imagem válida.'];
        }

        return ['valid' => true, 'mime' => $mimeType, 'extension' => $extension];
    }

    /**
     * Sanitize string input
     */
    public static function sanitizeString($value)
    {
        return htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize array of strings
     */
    public static function sanitizeArray($array)
    {
        return array_map([self::class, 'sanitizeString'], $array);
    }

    /**
     * Validate email
     */
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Validate date
     */
    public static function validateDate($date, $format = 'Y-m-d')
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    /**
     * Validate required fields
     */
    public static function validateRequired($data, $requiredFields)
    {
        $errors = [];
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                $errors[] = "O campo {$field} é obrigatório.";
            }
        }
        return $errors;
    }
}
