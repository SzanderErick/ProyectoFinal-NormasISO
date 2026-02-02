<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class GestionUsuarios extends Component
{
    use WithPagination;

    public $search = '';

    public $usuarioSeleccionado = null;

    public $mostrarHistorial = false;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function darDeBaja($userId)
    {
        if (! Auth::user()->hasRole('Administrador')) {
            session()->flash('error', '❌ No tienes permisos');

            return;
        }

        $user = User::findOrFail($userId);
        $user->update(['activo' => false]);

        session()->flash('message', '✅ Usuario dado de baja exitosamente');
    }

    public function reactivar($userId)
    {
        if (! Auth::user()->hasRole('Administrador')) {
            session()->flash('error', '❌ No tienes permisos');

            return;
        }

        $user = User::findOrFail($userId);
        $user->update(['activo' => true]);

        session()->flash('message', '✅ Usuario reactivado exitosamente');
    }

    public function verHistorial($userId)
    {
        $this->usuarioSeleccionado = User::with(['compras.documento', 'accesos.documento'])
            ->findOrFail($userId);
        $this->mostrarHistorial = true;
    }

    public function cerrarHistorial()
    {
        $this->usuarioSeleccionado = null;
        $this->mostrarHistorial = false;
    }

    public function render()
    {
        $query = User::whereHas('roles', function ($q) {
            $q->where('name', 'Usuario');
        });

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }

        $usuarios = $query->withCount('compras', 'accesos')->latest()->paginate(15);

        return view('livewire.admin.gestion-usuarios', [
            'usuarios' => $usuarios,
        ]);
    }
}
