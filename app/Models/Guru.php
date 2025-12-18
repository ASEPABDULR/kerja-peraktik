<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;

class Guru extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'guru';
    protected $primaryKey = 'kodeguru';
    public $incrementing = false;
    protected $keyType = 'string';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'kodeguru',
        'password',
        'nama',
        'tempatlahir',
        'tanggallahir',
        'alamat',
        'email',
        'nohp',
        'photo',
        'nip',
        'user_role_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'login_session_key',
        'password_reset_key',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tanggallahir' => 'date',
            'password_expire_date' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the role that owns the guru.
     */
    public function role()
    {
        return $this->belongsTo(Role::class, 'user_role_id', 'role_id');
    }

    /**
     * Check if the guru is an administrator.
     */
    public function isAdmin(): bool
    {
        return $this->user_role_id === 1;
    }

    /**
     * Check if the guru is a regular user.
     */
    public function isUser(): bool
    {
        return $this->user_role_id === 2;
    }

    /**
     * Get the schedules for the guru.
     */
    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'user_id', 'kodeguru');
    }
}

