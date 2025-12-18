<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $table = 'schedules';

    protected $fillable = [
        'user_id',
        'mapel_id',
        'kelas_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'tahun_ajaran_id',
    ];

    protected function casts(): array
    {
        return [
            'jam_mulai' => 'datetime',
            'jam_selesai' => 'datetime',
        ];
    }

    /**
     * Get the guru (user) that owns the schedule.
     */
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'user_id', 'kodeguru');
    }

    /**
     * Get the mapel for the schedule.
     */
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id', 'kodemapel');
    }

    /**
     * Get the kelas for the schedule.
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id', 'id_kelas');
    }

    /**
     * Get the tahun ajaran for the schedule.
     */
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id', 'id');
    }

    /**
     * Get the agendas for the schedule.
     */
    public function agendas()
    {
        return $this->hasMany(Agenda::class, 'schedule_id', 'id');
    }
}
