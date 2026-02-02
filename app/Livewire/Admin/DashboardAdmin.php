<?php

namespace App\Livewire\Admin;

use App\Models\Acceso;
use App\Models\Compra;
use App\Models\DocumentoNormativo;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class DashboardAdmin extends Component
{
    public function render()
    {
        $estadisticas = [
            'usuarios_activos' => User::whereHas('roles', function ($q) {
                $q->where('name', 'Usuario');
            })->count(),

            'documentos_vendidos' => Compra::where('estado', 'aprobado')->count(),

            'pagos_pendientes' => Compra::where('estado', 'pendiente')->count(),

            'accesos_totales' => Acceso::where('activo', true)->count(),

            'total_ingresos' => Compra::where('estado', 'aprobado')->sum('monto'),

            'documentos_disponibles' => DocumentoNormativo::where('activo', true)->count(),
        ];

        $documentosMasVendidos = DocumentoNormativo::withCount(['compras' => function ($q) {
            $q->where('estado', 'aprobado');
        }])
            ->orderBy('compras_count', 'desc')
            ->take(5)
            ->get();

        $ventasRecientes = Compra::with(['user', 'documento'])
            ->where('estado', 'aprobado')
            ->latest()
            ->take(5)
            ->get();

        $usuariosRecientes = User::whereHas('roles', function ($q) {
            $q->where('name', 'Usuario');
        })
            ->latest()
            ->take(5)
            ->get();

        $ventasPorCategoria = Compra::join('documentos_normativos', 'compras.documento_normativo_id', '=', 'documentos_normativos.id')
            ->select('documentos_normativos.categoria', DB::raw('count(*) as total'))
            ->where('compras.estado', 'aprobado')
            ->groupBy('documentos_normativos.categoria')
            ->get();

        return view('livewire.admin.dashboard-admin', [
            'estadisticas' => $estadisticas,
            'documentosMasVendidos' => $documentosMasVendidos,
            'ventasRecientes' => $ventasRecientes,
            'usuariosRecientes' => $usuariosRecientes,
            'ventasPorCategoria' => $ventasPorCategoria,
        ]);
    }
}
