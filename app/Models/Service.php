<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'service_id';
    public $timestamps = false;

    protected $fillable = [
        'title',
        'description',
        'service_image'
    ];

    /**
     * Get the image as base64 encoded string for display
     */
    public function getImageSrcAttribute()
    {
        if (!empty($this->service_image)) {
            return 'data:image/jpeg;base64,' . base64_encode($this->service_image);
        }
        return 'https://placehold.co/250x140?text=No+Image';
    }
}
