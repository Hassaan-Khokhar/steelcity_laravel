<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $table = 'projects';
    protected $primaryKey = 'project_id';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'title',
        'subtitle_category',
        'overview',
        'challenges_solutions',
        'main_image',
        'gallery_image_1',
        'gallery_image_2',
        'gallery_image_3',
        'client_name',
        'location',
        'start_date',
        'completion_date',
        'project_value',
        'lead_architect'
    ];

    protected $casts = [
        'start_date' => 'date',
        'completion_date' => 'date',
    ];

    /**
     * Get image source - handles both legacy URLs and BLOBs
     */
    protected function getImageSrc($data)
    {
        if (empty($data)) return '';
        
        // Check if it's a legacy text URL
        if (strlen($data) < 2000 && (strpos($data, 'http') === 0 || strpos($data, 'uploads/') === 0)) {
            return htmlspecialchars($data);
        }
        
        // Handle binary BLOB data
        return 'data:image/jpeg;base64,' . base64_encode($data);
    }

    public function getMainImageSrcAttribute()
    {
        $src = $this->getImageSrc($this->main_image);
        return $src ?: 'https://placehold.co/400x300?text=No+Image';
    }

    public function getGallery1SrcAttribute()
    {
        return $this->getImageSrc($this->gallery_image_1);
    }

    public function getGallery2SrcAttribute()
    {
        return $this->getImageSrc($this->gallery_image_2);
    }

    public function getGallery3SrcAttribute()
    {
        return $this->getImageSrc($this->gallery_image_3);
    }
}
