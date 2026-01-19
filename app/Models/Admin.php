<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'admins';
    protected $primaryKey = 'admin_id';
    public $timestamps = false;

    protected $fillable = [
        'full_name',
        'email',
        'password_hash',
        'role'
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
     * Check if admin is super admin
     */
    public function isSuperAdmin()
    {
        return $this->role === 'Super Admin';
    }
}
