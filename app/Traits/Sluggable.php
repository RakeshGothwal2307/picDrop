<?php

namespace App\Traits;

trait Sluggable
{
    /**
     * Generate a slug for the given string.
     *    
     */
    public function generateSlug($string, $modelClass = null, $excludeId = null)
    {
        $slug = strtolower(str_replace(' ', '-', $string));
        $count = 1;

        while ($this->slugExists($slug, $modelClass, $excludeId)) {
            $slug = strtolower(str_replace(' ', '-', $string)) . '-' . $count;
            $count++;
        }

        return $slug;
    }


    protected function slugExists($slug, $modelClass, $excludeId = null)
    {
        $query = $modelClass::where('slug', $slug);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }

    // Example Usage:

    // Import Trait Class 
    // use App\Traits\Sluggable;

    // In your Controller:
    // use Sluggable;

    // Send Data to Generate Slug
    // $slug = $this->generateSlug($data['title'], Post::class, $data['id']);    
}
