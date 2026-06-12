<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compromisso;

class CompromissoController extends Controller
{
    // Lista todos os compromissos da banda do usuário
    public function index()
    {
        $banda = auth()->user()->banda;
        if (!$banda) {
            return redirect()->route('banda.create')
            ->with('msg', 'Você precisa criar uma banda antes de acessar compromissos.')
            ->with ('alert-type', 'warning-main');
        }

        $compromissos = $banda->compromissos()->orderBy('data')->get();
        return view('compromisso.index', ['compromissos' => $compromissos]);
    }

    // Form de criação de Compromisso
    public function create()
    {
        $banda = auth()->user()->banda;
        if (!$banda) {
            return redirect()->route('banda.create')
            ->with('msg', 'Você precisa criar uma banda primeiro.')
            ->with('alert-type', 'warning-main');
        }

        return view('compromisso.create');
    }

    // Salva novo compromisso
    public function store(Request $request)
    {
        $banda = auth()->user()->banda;
        if (!$banda) {
            return redirect()->route('banda.create')
            ->with('msg', 'Você precisa criar uma banda primeiro.')
            ->with('alert-type', 'warning-main');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data' => 'required|date'
        ]);

        $compromisso = new Compromisso();
        $compromisso->banda_id = $banda->id;
        $compromisso->nome = $request->nome;
        $compromisso->descricao = $request->descricao;
        $compromisso->data = $request->data;
        $compromisso->save();

        return redirect()->route('compromisso.index')
        ->with('success', 'Compromisso criado com sucesso!')
        ->with('alert-type', 'success');
    }

    // Form de edição
    public function edit($id)
    {
        $compromisso = Compromisso::findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $compromisso->banda_id !== $banda->id) {
            return redirect()->route('compromisso.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        return view('compromisso.edit', ['compromisso' => $compromisso]);
    }

    // Atualiza compromisso
    public function update(Request $request, $id)
    {
        $compromisso = Compromisso::findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $compromisso->banda_id !== $banda->id) {
            return redirect()->route('compromisso.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data' => 'required|date'
        ]);

        $compromisso->update([
            'nome' => $request->nome,
            'descricao' => $request->descricao,
            'data' => $request->data
        ]);

        return redirect()->route('compromisso.index')
        ->with('msg', 'Compromisso atualizado com sucesso!')
        ->with('alert-type', 'warning-main');
    }

    // Exclui compromisso
    public function destroy($id)
    {
        $compromisso = Compromisso::findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $compromisso->banda_id !== $banda->id) {
            return redirect()->route('compromisso.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $compromisso->delete();
        return redirect()->route('compromisso.index')
        ->with('success', 'Compromisso excluído com sucesso!')
        ->with('alert-type', 'success');
    }
    // Exibe um compromisso específico
    public function show($id)
    {
        $compromisso = Compromisso::findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $compromisso->banda_id !== $banda->id) {
            return redirect()->route('compromisso.index')->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        return view('compromisso.show', ['compromisso' => $compromisso]);
    }

}
