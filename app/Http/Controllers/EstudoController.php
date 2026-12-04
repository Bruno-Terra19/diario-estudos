<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudo;

class EstudoController extends Controller
{
    public function index()
    {
        $estudos = Estudo::orderBy('data', 'desc')->orderBy('id', 'desc')->get();
        return view('estudos.index', ['estudos' => $estudos]);
    }

    public function create()
    {
        return view('estudos.create');
    }

    public function edit(Estudo $estudo)
    {
        return view('estudos.edit', ['estudo' => $estudo]);
    }

    public function update(Request $request, Estudo $estudo)
    {
        $validatedData = $request->validate([
            'data' => 'required|date',
            'assunto' => 'required|string|max:255',
            'minutos' => 'required|integer|min:1',
            'anotacao' => 'nullable|string',
        ]);

        $estudo->update($validatedData);

        return redirect('/estudos');
    }

    public function destroy(Estudo $estudo)
    {
        $estudo->delete();
        return redirect('/estudos');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'data' => 'required|date',
            'assunto' => 'required|string|max:255',
            'minutos' => 'required|integer|min:1',
            'anotacao' => 'nullable|string',
        ]);

        Estudo::create($validatedData);

        return redirect('/estudos');
    }
}
