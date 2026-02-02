<?php

namespace App\Livewire\Admin;

use App\Models\Acceso;
use App\Models\Compra;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class VerificarPagos extends Component
{
    use WithPagination;

    public $filtroEstado = 'pendiente';

    public $comprbanteModal = null;

    public $observaciones = '';

    public $compraSeleccionada = null;

    public function verComprobante($compraId)
    {
        $this->comprbanteModal = Compra::with(['user', 'documento'])->findOrFail($compraId);
    }

    public function cerrarModal()
    {
        $this->comprbanteModal = null;
        $this->observaciones = '';
        $this->compraSeleccionada = null;
    }

    public function aprobarPago($compraId)
    {
        if (! Auth::user()->hasRole('Administrador')) {
            session()->flash('error', '❌ No tienes permisos');

            return;
        }

        $compra = Compra::findOrFail($compraId);

        if ($compra->estado === 'aprobado') {
            session()->flash('error', '❌ Esta compra ya fue aprobada');

            return;
        }

        $compra->update([
            'estado' => 'aprobado',
            'fecha_aprobacion' => now(),
            'aprobado_por' => Auth::id(),
            'observaciones' => $this->observaciones ?: 'Pago aprobado',
        ]);

        $accesoExistente = Acceso::where('user_id', $compra->user_id)
            ->where('documento_normativo_id', $compra->documento_normativo_id)
            ->first();

        if (! $accesoExistente) {
            Acceso::create([
                'user_id' => $compra->user_id,
                'documento_normativo_id' => $compra->documento_normativo_id,
                'compra_id' => $compra->id,
                'activo' => true,
            ]);
        }

        session()->flash('message', '✅ Pago aprobado. El usuario ya tiene acceso al documento.');
        $this->cerrarModal();
    }

    public function rechazarPago($compraId)
    {
        if (! Auth::user()->hasRole('Administrador')) {
            session()->flash('error', '❌ No tienes permisos');

            return;
        }

        $this->validate([
            'observaciones' => 'required|min:10',
        ], [
            'observaciones.required' => 'Debes especificar el motivo del rechazo',
            'observaciones.min' => 'El motivo debe tener al menos 10 caracteres',
        ]);

        $compra = Compra::findOrFail($compraId);

        $compra->update([
            'estado' => 'rechazado',
            'observaciones' => $this->observaciones,
            'aprobado_por' => Auth::id(),
        ]);

        session()->flash('message', '❌ Pago rechazado. El usuario será notificado.');
        $this->cerrarModal();
    }

    public function render()
    {
        $query = Compra::with(['user', 'documento']);

        if ($this->filtroEstado) {
            $query->where('estado', $this->filtroEstado);
        }

        $compras = $query->latest()->paginate(10);

        $estadisticas = [
            'pendientes' => Compra::where('estado', 'pendiente')->count(),
            'aprobadas' => Compra::where('estado', 'aprobado')->count(),
            'rechazadas' => Compra::where('estado', 'rechazado')->count(),
            'total' => Compra::count(),
        ];

        return view('livewire.admin.verificar-pagos', [
            'compras' => $compras,
            'estadisticas' => $estadisticas,
        ]);
    }
}
