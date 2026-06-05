<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'title', 'description',
        'remind_at', 'priority', 'status',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPriorityBadgeAttribute()
    {
        return match($this->priority) {
            'High'   => 'danger',
            'Medium' => 'warning',
            'Low'    => 'success',
            default  => 'secondary',
        };
    }

    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Done'    => 'success',
            'Overdue' => 'danger',
            default   => 'primary',
        };
    }
}
