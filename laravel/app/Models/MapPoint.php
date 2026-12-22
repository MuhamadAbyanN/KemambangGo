<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MapPoint extends Model
{
    public const ICONS = [
        'ticket' => 'Tiket',
        'camera' => 'Kamera',
        'pin' => 'Pin',
        'info' => 'Info',
        'parking' => 'Parkir',
        'music' => 'Hiburan',
        'food' => 'Makanan',
    ];

    public const CATEGORIES = [
        'wahana' => 'Wahana',
        'fasilitas' => 'Fasilitas',
        'makanan' => 'Makanan',
    ];

    protected $fillable = ['name', 'label', 'category', 'icon', 'note', 'x', 'y'];

    protected function casts(): array
    {
        return ['x' => 'float', 'y' => 'float'];
    }
}