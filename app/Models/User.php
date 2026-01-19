<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'email',
        'password_hash'
    ];

    protected $hidden = [
        'password_hash',
    ];

    /**
     * Get the password attribute for auth
     */
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    /**
     * Get the user's inquiries
     */
    public function inquiries()
    {
        return $this->hasMany(Inquiry::class, 'user_id', 'user_id');
    }
}
