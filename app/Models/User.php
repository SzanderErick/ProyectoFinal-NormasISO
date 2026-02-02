<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'activo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'activo' => 'boolean',
        ];
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole($roleName)
    {
        return $this->roles()->where('name', $roleName)->exists();
    }

    public function compras()
    {
        return $this->hasMany(Compra::class);
    }

    public function accesos()
    {
        return $this->hasMany(Acceso::class);
    }

    public function documentosAdquiridos()
    {
        return $this->belongsToMany(DocumentoNormativo::class, 'accesos')
            ->withPivot('activo', 'fecha_vencimiento')
            ->withTimestamps();
    }

    public function tieneAccesoA($documentoId): bool
    {
        return $this->accesos()
            ->where('documento_normativo_id', $documentoId)
            ->where('activo', true)
            ->where(function ($query) {
                $query->whereNull('fecha_vencimiento')
                    ->orWhere('fecha_vencimiento', '>', now());
            })
            ->exists();
    }
}
