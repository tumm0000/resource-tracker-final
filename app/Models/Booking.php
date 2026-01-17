<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];
    protected $fillable = [
        'user_id',
        'resource_id',
        'start_date',
        'end_date',
        'status',
    ];

    public function resource()
    {
        return $this->belongsTo(Resource::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
}
