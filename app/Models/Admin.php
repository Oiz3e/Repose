<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable; // <-- Penting
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable // <-- Bukan extends Model
{
    use Notifiable;

    /**
     * Tentukan guard yang digunakan model ini
     */
    protected $guard = 'admin';

    protected $fillable = [
        'name', 'username', 'email', 'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];
}