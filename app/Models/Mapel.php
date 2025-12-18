<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapel';
    protected $primaryKey = 'kodemapel';
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kodemapel',
        'namamapel',
    ];

    /**
     * Get the schedules for the mapel.
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'mapel_id', 'kodemapel');
    }
}

