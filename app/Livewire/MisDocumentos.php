<?php

namespace App\Livewire;

use App\Models\Acceso;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MisDocumentos extends Component
{
    use WithPagination;

    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Acceso::with(['documento', 'compra'])
            ->where('user_id', Auth::id())
            ->where('activo', true);

        if ($this->search) {
            $query->whereHas('documento', function ($q) {
                $q->where('nombre', 'like', '%'.$this->search.'%')
                    ->orWhere('codigo', 'like', '%'.$this->search.'%');
            });
        }

        $accesos = $query->latest()->paginate(10);

        return view('livewire.mis-documentos', [
            'accesos' => $accesos,
        ]);
    }
}
