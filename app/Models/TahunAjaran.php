<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $table = 'tahun_ajaran';

    protected $fillable = [
        'tahun',
        'semester',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function agendas()
    {
        return $this->hasMany(Agenda::class, 'tahun_ajaran_id', 'id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'tahun_ajaran_id', 'id');
    }
}

