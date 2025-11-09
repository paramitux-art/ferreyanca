<?php

namespace App\Http\Controllers;

use App\Models\Proforma;
use App\Models\Cliente;
use Illuminate\Http\Request;

class ProformaController extends Controller
{
    public function index()
    {
        $proformas = Proforma::all();
        return view('proformas.index', compact('proformas'));
    }

    public function create()
    {
        $clientes = Cliente::all();
        return view('proformas.create', compact('clientes'));
    }

    public function store(Request $request)
    {
        Proforma::create($request->all());
        return redirect()->route('proformas.index');
    }

    public function edit(Proforma $proforma)
    {
        $clientes = Cliente::all();
        return view('proformas.edit', compact('proforma', 'clientes'));
    }

    public function update(Request $request, Proforma $proforma)
    {
        $proforma->update($request->all());
        return redirect()->route('proformas.index');
    }

    public function destroy(Proforma $proforma)
    {
        $proforma->delete();
        return redirect()->route('proformas.index');
    }
}