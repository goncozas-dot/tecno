<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Proyecto;
use Barryvdh\DomPDF\Facade\Pdf;

class ReporteController extends Controller
{
    public function clientesPdf()
    {
        $clientes = Cliente::all();
        $pdf = Pdf::loadView('reportes.clientes', compact('clientes'));
        return $pdf->download('reporte_clientes.pdf');
    }

    public function proyectosPdf()
    {
        $proyectos = Proyecto::with('cliente')->get();
        $pdf = Pdf::loadView('reportes.proyectos', compact('proyectos'));
        return $pdf->download('reporte_proyectos.pdf');
    }
}
