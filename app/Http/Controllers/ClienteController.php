<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class ClienteController extends Controller
{
    public function index()
{
    $clientes = Cliente::all();
    return Inertia::render('Clientes/Index', [
        'clientes' => $clientes
    ]);
}


    public function create()
{
    return Inertia::render('Clientes/Create');
}

    public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|unique:clientes,email',
        'telefono' => 'nullable|string|max:20',
    ]);

    Cliente::create($request->only('nombre', 'email', 'telefono'));

    return redirect('/clientes')->with('success', 'Cliente registrado correctamente.');
    }
    public function edit(Cliente $cliente)
{
    return Inertia::render('Clientes/Edit', [
        'cliente' => $cliente
    ]);
}

public function update(Request $request, Cliente $cliente)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'email' => 'required|email|unique:clientes,email,' . $cliente->id,
        'telefono' => 'nullable|string|max:20',
    ]);

    $cliente->update($request->only('nombre', 'email', 'telefono'));

    return redirect('/clientes')->with('success', 'Cliente actualizado correctamente.');
}


    public function destroy(Cliente $cliente)
{
    $cliente->delete();

    return redirect('/clientes')->with('success', 'Cliente eliminado correctamente.');
}

public function reporte()
{
    $clientes = Cliente::all();
    $pdf = Pdf::loadView('reportes.clientes', compact('clientes'));

    return response()->streamDownload(
        fn () => print($pdf->output()),
        'reporte_clientes.pdf'
    );
}

}

