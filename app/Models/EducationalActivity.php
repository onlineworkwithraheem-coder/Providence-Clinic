<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationalActivity extends Model
{
    use HasFactory;

    protected $table = 'educational_activities'; // This should be correct

    protected $fillable = [
        'title',
        'type',
        'description',
        'date_time',
        'duration',
        'instructor',
        'location',
        'max_participants',
        'is_active'
    ];

    protected $casts = [
        'date_time' => 'datetime',
        'is_active' => 'boolean',
    ];

    // Check if activity is upcoming
    public function getIsUpcomingAttribute()
    {
        return $this->date_time > now();
    }

    // Get formatted date
    public function getFormattedDateAttribute()
    {
        return $this->date_time->format('F j, Y');
    }

    // Get formatted time
    public function getFormattedTimeAttribute()
    {
        return $this->date_time->format('g:i A');
    }
}