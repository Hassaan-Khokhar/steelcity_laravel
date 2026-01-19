<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $table = 'inquiries';
    protected $primaryKey = 'inquiry_id';
    
    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'sender_name',
        'sender_email',
        'subject',
        'message',
        'status'
    ];

    protected $attributes = [
        'status' => 'Pending'
    ];

    /**
     * Get the user who submitted this inquiry
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    /**
     * Get truncated message for table display
     */
    public function getShortMessageAttribute()
    {
        return substr($this->message, 0, 50) . '...';
    }

    /**
     * Get status CSS class
     */
    public function getStatusClassAttribute()
    {
        switch ($this->status) {
            case 'Pending':
                return 'bg-pending';
            case 'Contacted':
                return 'bg-contacted';
            case 'Resolved':
                return 'bg-resolved';
            default:
                return 'bg-secondary text-white';
        }
    }
}
