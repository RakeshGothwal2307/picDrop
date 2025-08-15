<?php

namespace App\Traits;

use Illuminate\Support\Facades\Storage;

trait ImageTrait
{
    /**
     * Save and Update a single image to storage and return the path.
     *     
     */
    public function saveImage($file, $path = 'images')
    {
        $imageName = rand(100000, 999999) . '.' . $file->getClientOriginalExtension();
        $file->storeAs($path, $imageName, 'public'); // Save the image
        return $imageName; // Return only the image name
    }

    public function updateImage($newImage, $oldImage = null, $path = 'images')
    {
        if ($oldImage) {
            $this->removeImage($oldImage,$path);
        }
        return $this->saveImage($newImage, $path);
    }

    /**
     * Remove a single image from storage.
     *     
     */
    public function removeImage($imageName, $path = 'images')
    {
        $fullPath = $path . '/' . $imageName;

        if (Storage::disk('public')->exists($fullPath)) {
            Storage::disk('public')->delete($fullPath);
            return true;
        }
        return false;
    }


    /**
     * Save and Update multiple images to storage and return an array of paths.    
     */
    public function saveMultipleImages($images, $path = 'images')
    {
        $paths = [];
        foreach ($images as $image) {
            $paths[] = $this->saveImage($image, $path);
        }
        return $paths;
    }

    public function updateMultipleImages($newImages, $oldImagePaths = [], $path = 'images')
    {
        // Remove old images if they exist
        if (!empty($oldImagePaths)) {
            $this->removeMultipleImages($oldImagePaths);
        }

        // Save the new images and return their paths
        return $this->saveMultipleImages($newImages, $path);
    }

    /**
     * Remove multiple images from storage.
     *     
     */
    public function removeMultipleImages($imagePaths)
    {
        foreach ($imagePaths as $imagePath) {
            $this->removeImageFromStorage($imagePath);
        }
    }
}
