<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GalleryImage extends Model
{
    protected $fillable = ['photo', 'caption'];

    /**
     * Public URL served by the tenant's /gallery/{filename} route.
     * photo stores only the basename; the folder is derived from the current
     * tenant at serve time for isolation.
     */
    public function getUrlAttribute(): string
    {
        return url('/gallery/'.$this->photo);
    }
}
