<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $table = 'team_members';
    protected $primaryKey = 'member_id';
    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'designation',
        'biography',
        'profile_image',
        'email',
        'phone',
        'experience_years',
        'skill_project_management',
        'skill_structural_engineering',
        'skill_green_building',
        'skill_budget_analysis',
        'education_degree',
        'education_institution',
        'social_linkedin',
        'social_twitter'
    ];

    /**
     * Get the profile image as base64 encoded string
     */
    public function getImageSrcAttribute()
    {
        if (!empty($this->profile_image)) {
            return 'data:image/jpeg;base64,' . base64_encode($this->profile_image);
        }
        return 'https://placehold.co/150x150?text=No+Image';
    }

    /**
     * Get truncated biography for card display
     */
    public function getShortBioAttribute()
    {
        return strlen($this->biography) > 80 
            ? substr($this->biography, 0, 80) . '...' 
            : $this->biography;
    }
}
