<?php

namespace App\Livewire;

use App\Models\Compra;
use App\Models\DocumentoNormativo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class ComprarDocumento extends Component
{
    use WithFileUploads;

    public $documentoId;

    public $documento;

    public $comprobante;

    public $codigoQR;

    public function mount($documentoId)
    {
        $this->documentoId = $documentoId;
        $this->documento = DocumentoNormativo::findOrFail($documentoId);

        if (Auth::user()->tieneAccesoA($documentoId)) {
            return redirect()->route('usuario.ver-documento', $documentoId);
        }

        $compraExistente = Compra::where('user_id', Auth::id())
            ->where('documento_normativo_id', $documentoId)
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->first();

        if ($compraExistente) {
            $this->codigoQR = $compraExistente->codigo_qr;
        } else {
            $this->codigoQR = $this->generarCodigoQR();
        }
    }

    private function generarCodigoQR()
    {
        return 'QR-'.strtoupper(uniqid()).'-'.time();
    }

    public function subirComprobante()
    {
        $this->validate([
            'comprobante' => 'required|image|max:2048',
        ], [
            'comprobante.required' => 'Debes subir un comprobante',
            'comprobante.image' => 'El archivo debe ser una imagen',
            'comprobante.max' => 'La imagen no debe pesar más de 2MB',
        ]);

        $compraExistente = Compra::where('user_id', Auth::id())
            ->where('documento_normativo_id', $this->documentoId)
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->first();

        if ($compraExistente) {
            if ($compraExistente->estado === 'aprobado') {
                session()->flash('error', '❌ Esta compra ya fue aprobada');

                return;
            }

            if ($compraExistente->comprobante_path) {
                Storage::delete($compraExistente->comprobante_path);
            }

            $path = $this->comprobante->store('comprobantes', 'public');
            $compraExistente->update(['comprobante_path' => $path]);

            session()->flash('message', '✅ Comprobante actualizado. Espera la verificación del administrador.');
        } else {
            $path = $this->comprobante->store('comprobantes', 'public');

            Compra::create([
                'user_id' => Auth::id(),
                'documento_normativo_id' => $this->documentoId,
                'monto' => $this->documento->precio,
                'codigo_qr' => $this->codigoQR,
                'comprobante_path' => $path,
                'estado' => 'pendiente',
            ]);

            session()->flash('message', '✅ Comprobante enviado. Espera la verificación del administrador.');
        }

        $this->reset('comprobante');
    }

    public function render()
    {
        $compra = Compra::where('user_id', Auth::id())
            ->where('documento_normativo_id', $this->documentoId)
            ->latest()
            ->first();

        return view('livewire.comprar-documento', [
            'compra' => $compra,
        ]);
    }
}
