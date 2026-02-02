<?php

namespace App\Livewire;

use App\Models\Acceso;
use App\Models\DocumentoNormativo;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class VerDocumento extends Component
{
    public $documentoId;

    public $documento;

    public $acceso;

    public function mount($documentoId)
    {
        $this->documentoId = $documentoId;
        $this->documento = DocumentoNormativo::findOrFail($documentoId);

        if (! Auth::user()->tieneAccesoA($documentoId)) {
            session()->flash('error', '❌ No tienes acceso a este documento');

            return redirect()->route('usuario.catalogo');
        }

        $this->acceso = Acceso::where('user_id', Auth::id())
            ->where('documento_normativo_id', $documentoId)
            ->where('activo', true)
            ->firstOrFail();

        Acceso::where('id', $this->acceso->id)->update([
            'updated_at' => now(),
        ]);
    }

    public function descargarPDF()
    {
        $pdf = Pdf::loadView('pdf.documento', [
            'documento' => $this->documento,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, $this->documento->codigo.'.pdf');
    }

    public function render()
    {
        return view('livewire.ver-documento');
    }
}
