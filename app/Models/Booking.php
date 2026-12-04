<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['user_id', 'booking_type', 'booking_date', 'booking_time'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'new'       => 'Новая',
            'assigned'  => 'Мероприятие назначено',
            'completed' => 'Мероприятие завершено',
            default     => $this->status,
        };
    }
}
