<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Conference extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'speakers',
        'date',
        'time',
        'address',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relationship with users (registrations)
    public function users()
    {
        return $this->belongsToMany(User::class, 'user_conferences');
    }

    // Check if conference is in the past
    public function isPast()
    {
        $datetime = Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->time);
        return $datetime->isPast();
    }

    // Check if a specific user is registered
    public function isUserRegistered(User $user)
    {
        return $this->users()->where('user_id', $user->id)->exists();
    }

    // Get the count of registered users
    public function getRegisteredCountAttribute()
    {
        return $this->users()->count();
    }
}
