<?php

namespace App\Livewire\Admin;

use App\Models\Acceso;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class GestionAccesos extends Component
{
    use WithPagination;

    public $search = '';

    public $mostrarAuditoria = false;

    public $accesoAuditoria = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function revocarAcceso($accesoId)
    {
        if (! Auth::user()->hasRole('Administrador')) {
            session()->flash('error', '❌ No tienes permisos');

            return;
        }

        $acceso = Acceso::findOrFail($accesoId);
        $acceso->update([
            'activo' => false,
            'updated_at' => now(),
        ]);

        session()->flash('message', '✅ revocado exitosamente');
    }

    public function restaurarAcceso($accesoId)
    {
        if (! Auth::user()->hasRole('Administrador')) {
            session()->flash('error', '❌ No tienes permisos');

            return;
        }

        $acceso = Acceso::findOrFail($accesoId);
        $acceso->update([
            'activo' => true,
            'updated_at' => now(),
        ]);

        session()->flash('message', '✅ Acceso restaurado exitosamente');
    }

    public function verAuditoria($accesoId)
    {
        $this->accesoAuditoria = Acceso::with(['user', 'documento', 'compra.aprobador'])
            ->findOrFail($accesoId);
        $this->mostrarAuditoria = true;
    }

    public function cerrarAuditoria()
    {
        $this->accesoAuditoria = null;
        $this->mostrarAuditoria = false;
    }

    public function render()
    {
        $query = Acceso::with(['user', 'documento', 'compra']);

        if ($this->search) {
            $query->whereHas('user', function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            })->orWhereHas('documento', function ($q) {
                $q->where('nombre', 'like', '%'.$this->search.'%')
                    ->orWhere('codigo', 'like', '%'.$this->search.'%');
            });
        }

        $accesos = $query->latest()->paginate(20);

        return view('livewire.admin.gestion-accesos', [
            'accesos' => $accesos,
        ]);
    }
}
