<?php

namespace App\Repositories\Upload;

use App\Models\Upload;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Http\File as HttpFile;
use Intervention\Image\Facades\Image;
use App\Repositories\Upload\UploadInterface;

class UploadRepository implements UploadInterface
{
    public function uploadImage($image, string $path = "assets/", array $image_sizes = [], ?int $old_upload_id = null)
    {
        if (blank($image)) return $old_upload_id;

        if (is_string($image)) {
            if (!file_exists($image)) throw new \InvalidArgumentException("File path '{$image}' does not exist.");

            $image = new HttpFile($image); // Convert local file path to Illuminate\Http\File
        }

        if (!$image instanceof UploadedFile && !$image instanceof HttpFile) {
            throw new \InvalidArgumentException('Invalid image input. Must be an instance of UploadedFile or a valid local file path.');
        }

        if ($old_upload_id != null) {
            $this->deleteImage($old_upload_id, 'update'); // Delete old image if exists
        }

        $cleanPath  = rtrim($path, '/\\'); // remove trailing slashes (forward and backward)
        $directory  = public_path("uploads/$cleanPath/"); // Define the directory where file will be stored

        if (!File::exists($directory)) {
            File::makeDirectory($directory); // Create the directory if it does not exist
        }

        $extension  = ($image instanceof UploadedFile) ? $image->getClientOriginalExtension() : pathinfo($image->getPathname(), PATHINFO_EXTENSION);

        $extension  = strtolower($extension);

        $originalImageUrl   = $directory . $this->imageName('original', $extension); // Generate a unique file name for the original file

        copy($image, $originalImageUrl); // Copy the original file to the uploads directory

        $all_url = [];

        foreach ($image_sizes as $key => $image_size) {
            $sizeKey    = is_int($key) ? (string) (++$key) : $key; // If key is numeric, use incremented numeric index as string; else use the key as is
            $imageUrl   = $directory . $this->imageName($sizeKey, 'webp');
            $all_url[]  = $imageUrl;
            $this->imageSaveToStorage($image, $imageUrl, $image_size[1], $image_size[0]);
        }

        $mimeType               = $image->getMimeType();
        $public_path            = public_path("uploads");
        $fileName               = pathinfo($image->getPathname(), PATHINFO_BASENAME);

        $upload                 = $old_upload_id ? (Upload::find($old_upload_id) ?? new Upload()) : new Upload(); // Use existing upload if old_upload_id is provided, otherwise create a new instance

        $upload->name           = $fileName;
        $upload->original       = str_replace($public_path, 'uploads', $originalImageUrl);
        $upload->image_one      = @$all_url[0] != "" ? str_replace($public_path, 'uploads', $all_url[0]) : null;
        $upload->image_two      = @$all_url[1] != "" ? str_replace($public_path, 'uploads', $all_url[1]) : null;
        $upload->image_three    = @$all_url[2] != "" ? str_replace($public_path, 'uploads', $all_url[2]) : null;
        $upload->type           = str_contains($mimeType, 'image') ? 'image' : 'file';
        $upload->save();

        return $upload->id;
    }

    public function imageName(string $size, string $fileType): string
    {
        $date       = date('Y-m-d');
        $random     = strtolower(Str::random(12));
        $safeSize   = str_replace(' ', '-', $size); // if key accidentally has space
        $extension  = strtolower($fileType);

        return "{$date}-{$random}-{$safeSize}.{$extension}";
    }

    public function imageSaveToStorage($requestImage, $imageUrl, $height = "", $width = "")
    {
        $sourcePath = $requestImage->getPathname();

        try {

            if (config('app.debug')) {
                $message = "Processing image size: {$width}x{$height}";
                logger()->info($message);
                // echo "\n  $message \n";
            }

            $image = Image::make($sourcePath);                                      // Use Intervention Image to handle the image  
            $image->fit($width, $height, fn($constraint) => $constraint->upsize()); // Resize the image while maintaining preventing upsizing smaller images 
            $image->save($imageUrl, 90);                                            // Save the image with quality 90

        } catch (\Exception $e) {
            copy($requestImage, $imageUrl); // Fallback to direct copy if Image::make fails 
        }


        if (config('app.debug')) {
            $message = "📉 Image optimized. " . round(filesize($sourcePath) / 1024, 2) . " KB -> " . round(filesize($imageUrl) / 1024, 2) . " KB";
            logger()->info($message);
            // echo "\n  $message \n";
        }

        return true;
    }

    public function deleteImage($old_upload_id, $slug = "update")
    {
        $upload = Upload::where('id', $old_upload_id)->first();
        if ($upload) {
            if ($upload->original && File::exists(public_path($upload->original))) {
                unlink(public_path($upload->original));
            }
            if ($upload->image_one && File::exists(public_path($upload->image_one))) {
                unlink(public_path($upload->image_one));
            }
            if ($upload->image_two && File::exists(public_path($upload->image_two))) {
                unlink(public_path($upload->image_two));
            }
            if ($upload->image_three && File::exists(public_path($upload->image_three))) {
                unlink(public_path($upload->image_three));
            }

            if ($slug == "delete") {
                $upload->delete();
            }
        }

        return true;
    }

    public function uploadByPath(?string $sourcePath = null, string $uploadDirectory = "assets", string $namePrefix = 'copy')
    {
        $uploadDirectory = "uploads/{$uploadDirectory}/";

        if (!file_exists(public_path($uploadDirectory))) {
            mkdir(public_path($uploadDirectory), 0755, true);
        }

        $basename           = pathinfo(public_path($sourcePath), PATHINFO_BASENAME);
        $name               = uniqid("{$namePrefix}_") . '_' . $basename;
        $destinationPath    = $uploadDirectory . $name;

        if (!copy(public_path($sourcePath), public_path($destinationPath))) {
            return null;
        }

        $upload              = new Upload();
        $upload->name        = $basename;
        $upload->original    = $destinationPath;

        // Set the same destination path for image fields
        $upload->image_one   = $destinationPath;
        $upload->image_two   = $destinationPath;
        $upload->image_three = $destinationPath;

        // Determine the file type and set the type field accordingly
        $fileType            = pathinfo($destinationPath, PATHINFO_EXTENSION);
        if (in_array($fileType, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            $upload->type = 'image';
        } elseif ($fileType === 'mp4') {
            $upload->type = 'video';
        } else {
            $upload->type = 'file';
        }

        $upload->save();

        return $upload->id;
    }
}
