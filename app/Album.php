<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Album extends Model
{
    /**
     * The attributes that aren't mass assignable.
     *
     * @var array
     */
    protected $guarded = ['id'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;


    // Eloquent Relationships

    /**
     * Get the photographs for the album.
     */
    public function photographs()
    {
        return $this->hasMany('App\Photograph');
    }


    // Accessors & Mutators

    /**
     * Get the albums's thumbnail.
     *
     * @return string
     */
    public function getThumbnailAttribute()
    {
        return Storage::url(sprintf('albums/%s.jpg', $this->slug));
    }
}
