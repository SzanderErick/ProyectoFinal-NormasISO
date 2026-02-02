<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Compra extends Model
{
    protected $fillable = [
        'user_id',
        'documento_normativo_id',
        'monto',
        'codigo_qr',
        'comprobante_path',
        'estado',
        'observaciones',
        'fecha_aprobacion',
        'aprobado_por',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_aprobacion' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function documento(): BelongsTo
    {
        return $this->belongsTo(DocumentoNormativo::class, 'documento_normativo_id');
    }

    public function aprobador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprobado_por');
    }

    public function acceso()
    {
        return $this->hasOne(Acceso::class);
    }
}
