<?php

namespace App\Models\CMS;

use App\Traits\Models\ModelHelpers;
use Spatie\MediaLibrary\MediaCollections\Models\Media as BaseMedia;

class Media extends BaseMedia
{
    use ModelHelpers;

    protected $table = 'cms_media';

    public function getDeleteUrlAttribute()
    {
        return $this->model->getMediaDeleteUrl($this);
    }

    public function isImg()
    {
        return in_array($this->extension, ['jpg', 'png', 'jpeg', 'gif']);
    }
}
