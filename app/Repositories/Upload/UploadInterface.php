<?php

namespace App\Repositories\Upload;

interface UploadInterface
{
    public function uploadImage($image, string $path = "assets/", array $image_sizes = [], ?int $old_upload_id = null);

    public function deleteImage($old_upload_id, $slug);

    public function uploadByPath(?string $sourcePath = null, string $uploadDirectory = "assets", string $namePrefix = 'copy');
}
