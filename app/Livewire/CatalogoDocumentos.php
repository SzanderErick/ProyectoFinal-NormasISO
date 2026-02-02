<?php

namespace App\Livewire;

use App\Models\DocumentoNormativo;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;
use Livewire\WithPagination;

class CatalogoDocumentos extends Component
{
    use WithPagination;

    public $search = '';

    public $categoriaFiltro = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoriaFiltro()
    {
        $this->resetPage();
    }

    public function render()
    {
        $cacheKey = 'catalogo_'.md5($this->search.$this->categoriaFiltro);

        $query = DocumentoNormativo::where('activo', true);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nombre', 'like', '%'.$this->search.'%')
                    ->orWhere('codigo', 'like', '%'.$this->search.'%')
                    ->orWhere('descripcion', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->categoriaFiltro) {
            $query->where('categoria', $this->categoriaFiltro);
        }

        $allResults = Cache::remember($cacheKey, 300, function () use ($query) {
            return $query->orderBy('nombre')->get();
        });

        $perPage = 9;
        $currentPage = $this->paginators['page'] ?? 1;
        $offset = ($currentPage - 1) * $perPage;

        $paginatedResults = $allResults->slice($offset, $perPage);

        $documentos = new \Illuminate\Pagination\LengthAwarePaginator(
            $paginatedResults,
            $allResults->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url()]
        );

        $categorias = DocumentoNormativo::distinct()->pluck('categoria');

        return view('livewire.catalogo-documentos', [
            'documentos' => $documentos,
            'categorias' => $categorias,
        ]);
    }
}
