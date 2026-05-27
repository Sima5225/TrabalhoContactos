<?php

namespace App\Http\Controllers;

use App\Models\Contacto;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ContactController extends Controller
{
    public function index()
    {
        $contactos = Contacto::orderBy('nome')->get();

        return view('contactos.index', compact('contactos'));
    }

    public function create()
    {
        return view('formulario');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'alcunha' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:contactos,email',
            'telefone' => 'required|string|max:50',
            'localidade' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string|max:1000',
        ]);

        Contacto::create($validated);

        return redirect()->route('contactos.index')->with('success', 'Contacto criado com sucesso.');
    }

    public function show(Contacto $contacto)
    {
        return view('contactos.show', compact('contacto'));
    }

    public function edit(Contacto $contacto)
    {
        return view('contactos.edit', compact('contacto'));
    }

    public function update(Request $request, Contacto $contacto)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'alcunha' => 'nullable|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('contactos', 'email')->ignore($contacto->id),
            ],
            'telefone' => 'required|string|max:50',
            'localidade' => 'nullable|string|max:255',
            'observacoes' => 'nullable|string|max:1000',
        ]);

        $contacto->update($validated);

        return redirect()->route('contactos.show', $contacto)->with('success', 'Contacto atualizado com sucesso.');
    }

    public function destroy(Contacto $contacto)
    {
        $contacto->delete();

        return redirect()->route('contactos.index')->with('success', 'Contacto removido com sucesso.');
    }
}
