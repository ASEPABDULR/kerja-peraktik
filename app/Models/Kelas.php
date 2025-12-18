<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    protected $table = 'kelas';
    protected $primaryKey = 'id_kelas';
    public $incrementing = true;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kelas',
    ];

    /**
     * Get the schedules for the kelas.
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'kelas_id', 'id_kelas');
    }
}

