<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class ProyectoController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::with('cliente')->get();

        return Inertia::render('Proyectos/Index', [
            'proyectos' => $proyectos
        ]);
    }

    public function create()
    {
        $clientes = Cliente::all();
        return Inertia::render('Proyectos/Create', [
            'clientes' => $clientes
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'estado' => 'required|string',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
        ]);

        Proyecto::create($request->only(
            'cliente_id',
            'nombre',
            'descripcion',
            'estado',
            'fecha_inicio',
            'fecha_fin'
        ));

        return redirect('/proyectos')->with('success', 'Proyecto creado correctamente.');
    }

    public function edit(Proyecto $proyecto)
{
    $clientes = Cliente::all();
    return Inertia::render('Proyectos/Edit', [
        'proyecto' => $proyecto,
        'clientes' => $clientes
    ]);
}

public function update(Request $request, Proyecto $proyecto)
{
    $request->validate([
        'cliente_id' => 'required|exists:clientes,id',
        'nombre' => 'required|string|max:255',
        'descripcion' => 'nullable|string',
        'estado' => 'required|string',
        'fecha_inicio' => 'required|date',
        'fecha_fin' => 'nullable|date|after_or_equal:fecha_inicio',
    ]);

    $proyecto->update($request->only(
        'cliente_id',
        'nombre',
        'descripcion',
        'estado',
        'fecha_inicio',
        'fecha_fin'
    ));

    return redirect('/proyectos')->with('success', 'Proyecto actualizado correctamente.');
}

public function destroy(Proyecto $proyecto)
{
    $proyecto->delete();
    return redirect('/proyectos')->with('success', 'Proyecto eliminado correctamente.');
}

public function reporte()
{
    $proyectos = Proyecto::with('cliente')->get();
    $pdf = Pdf::loadView('reportes.proyectos', compact('proyectos'));

    return response()->streamDownload(
        fn () => print($pdf->output()),
        'reporte_proyectos.pdf'
    );
}

}
