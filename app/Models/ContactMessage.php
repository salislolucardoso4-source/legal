<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'practice_area_id',
        'subject',
        'message',
        'status',
        'admin_notes',
        'ip_address',
    ];

    public function practiceArea()
    {
        return $this->belongsTo(PracticeArea::class);
    }
}
