<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait Sluggable
{
    /**
     * Boot the sluggable trait for a model.
     *
     * @return void
     */
    public static function bootSluggable()
    {
        static::creating(function ($model) {
            $model->slug = $model->generateSlug($model);
        });

        static::updating(function ($model) {
            $model->slug = $model->generateSlug($model);
        });
    }

    /**
     * Generate a unique slug for this model.
     */
    protected function generateSlug(Model $model): string
    {
        $sluggableAttribute = $this->getSluggableAttribute($model);

        throw_if(!isset($model->{$sluggableAttribute}), new \Exception('Sluggable attribute does not exist.'));

        $slug = Str::slug($model->{$sluggableAttribute});

        $count = 0;
        $originalSlug = $slug;

        while ($this->slugExists($slug, $model->id)) {
            $count++;
            $slug = $originalSlug . '-' . $count;
        }

        return $slug;
    }

    /**
     * Determine if the given slug exists.
     */
    protected function slugExists(string $slug, ?int $id = null): bool
    {
        $query = $this->where('slug', $slug);

        if ($id) {
            $query->where('id', '<>', $id);
        }

        return $query->exists();
    }

    private function getSluggableAttribute(Model $model): string
    {
        $sluggableAttribute = isset($model->sluggableAttribute) ? $model->sluggableAttribute : 'title';

        throw_if(!isset($model->{$sluggableAttribute}), new \Exception('Sluggable attribute does not exist.'));

        return $sluggableAttribute;
    }
}
