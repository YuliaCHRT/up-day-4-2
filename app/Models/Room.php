<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = [ 'name', 'type', 'capacity' ];

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function getTypeLabel(): string
    {
        return match($this->type) {
            'auditorium' => 'Аудитория',
            'coworking'  => 'Коворкинг',
            'cinema'     => 'Кинозал',
            default      => $this->type,
        };
    }
}
