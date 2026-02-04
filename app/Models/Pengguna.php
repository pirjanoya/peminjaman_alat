<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $fillable = ['nama', 'email', 'username', 'password', 'role'];
    protected $hidden = ['password'];

    public function getAuthPasswordName()
    {
        return 'password';
    }

    public function getEmailForPasswordReset()
    {
        return $this->email;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin()
    {
        return isset($this->role) && $this->role === 'admin';
    }

    /**
     * Check if user is petugas (officer)
     */
    public function isPetugas()
    {
        return isset($this->role) && $this->role === 'petugas';
    }

    /**
     * Check if user is peminjam (borrower)
     */
    public function isPeminjam()
    {
        return isset($this->role) && $this->role === 'peminjam';
    }

    /**
     * Get borrowings for this user
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class, 'pengguna_id');
    }
}
