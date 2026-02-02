<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Acceso extends Model
{
    protected $fillable = [
        'user_id',
        'documento_normativo_id',
        'compra_id',
        'activo',
        'fecha_vencimiento',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'fecha_vencimiento' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(DocumentoNormativo::class, 'documento_normativo_id');
    }

    public function compra(): BelongsTo
    {
        return $this->belongsTo(Compra::class);
    }

    public function tieneAccesoActivo(): bool
    {
        if (! $this->activo) {
            return false;
        }

        if ($this->fecha_vencimiento && $this->fecha_vencimiento->isPast()) {
            return false;
        }

        return true;
    }
}
