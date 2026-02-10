<?php

namespace Modules\Shared\Infrastructure\S3;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Exception;
use Modules\Shared\Infrastructure\ImageTransformer\ImageTransformer;

class S3ImageUploaderOpt
{
    public function __construct(
        private ImageTransformer $imageTransformer
    ) {}

    /**
     * Sube un archivo a S3
     *
     * @param UploadedFile $file
     * @param string $category
     * @return string|null URL del archivo subido o null si falla
     */
    public function upload(UploadedFile $file, string $category = 'default'): ?string
    {
        try {
            $imageData = $this->transformToWebp($file);
            $path = "{$category}/{$imageData['filename']}";
            Storage::disk('s3')->put($path, $imageData['content']);
            return Storage::disk('s3')->url($path);
        } catch (Exception $e) {
            Log::error("Error uploading file to S3: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Sube múltiples archivos
     *
     * @param UploadedFile[] $files
     * @param string $category
     * @return array URLs de archivos subidos exitosamente
     */
    public function uploadMultiple(array $files, string $category = 'default'): array
    {
        $urls = [];
        foreach ($files as $file) {
            $url = $this->upload($file, $category);
            if ($url !== null) {
                $urls[] = $url;
            }
        }
        return $urls;
    }

    /**
     * Elimina un archivo por su key en S3
     *
     * @param string $path
     * @return bool
     */
    public function delete(string $path): bool
    {
        try {
            return Storage::disk('s3')->delete($path);
        } catch (Exception $e) {
            Log::error("Error deleting file from S3: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina un archivo usando su URL completa
     *
     * @param string $url
     * @return bool
     */
    public function deleteFromUrl(string $url): bool
    {
        try {
            $parsedUrl = parse_url($url, PHP_URL_PATH);
            $key = ltrim($parsedUrl, '/');
            return $this->delete($key);
        } catch (Exception $e) {
            Log::error("Error deleting file from S3 using URL: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Intentar convertir la imagen a WebP, o devolver la imagen original si falla
     *
     * @param UploadedFile $file
     * @return array
     */
    private function transformToWebp(UploadedFile $file): array
    {
        try {
            return $this->imageTransformer->toWebp($file);
        } catch (Exception $e) {
            Log::error('Error al transformar la imagen: ' . $e->getMessage());
            return [
                'content' => file_get_contents($file->getRealPath()),
                'filename' => Str::uuid() . '.' . $file->getClientOriginalExtension(),
            ];
        }
    }
}
