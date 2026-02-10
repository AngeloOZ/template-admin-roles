<?php

namespace Modules\Shared\Infrastructure\S3;

use Illuminate\Support\Facades\Storage;
use Modules\Shared\Domain\Entities\S3ImageFile;

class S3ImageUploader
{
    public function __construct() {}

    public function upload(array $imageData, string $imageName, string $category = 'default'): string
    {
        $image = new S3ImageFile(
            $imageData['uuid'],
            $imageData['key'],
            $imageData['bucket'],
            $imageName,
            $imageData['name'],
            $imageData['ext']
        );

        $newKey = "{$category}/{$image->getName()}.{$image->getExt()}";
        Storage::disk('s3')->copy(
            $image->getKey(),
            $newKey
        );

        // $imageUrl = config('app.env') !== 'local' && config('app.env') !== 'testing'
        //     ? config('services.aws.cdn_url') . '/' . $newKey
        //     : Storage::disk('s3')->url($newKey);

        $imageUrl = Storage::disk('s3')->url($newKey);

        return $imageUrl;
    }
}
