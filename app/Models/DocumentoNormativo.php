<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentoNormativo extends Model
{
    protected $table = 'documentos_normativos';

    protected $fillable = [
        'nombre',
        'codigo',
        'version',
        'categoria',
        'descripcion',
        'precio',
        'archivo_pdf',
        'activo',
    ];

    protected $casts = [
        'precio' => 'decimal:2',
        'activo' => 'boolean',
    ];

    public function compras(): HasMany
    {
        return $this->hasMany(Compra::class);
    }

    public function accesos(): HasMany
    {
        return $this->hasMany(Acceso::class);
    }

    public function usuariosConAcceso()
    {
        return $this->belongsToMany(User::class, 'accesos')
            ->withPivot('activo', 'fecha_vencimiento')
            ->withTimestamps();
    }
}
