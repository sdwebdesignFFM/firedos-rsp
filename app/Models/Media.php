<?php

namespace App\Models;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media as ModelsMedia;

class Media extends ModelsMedia
{
    public function switchModelTo(HasMedia $model, $collectionName = 'default'): self
    {
        $this->update([
            'model_type' => $model->getMorphClass(),
            'model_id' => $model->getKey(),
            'collection_name' => $collectionName,
        ]);

        return $this;
    }
}
