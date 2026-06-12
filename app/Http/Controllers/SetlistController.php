<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setlist;
use App\Models\Musica;
use App\Models\Banda;

class SetlistController extends Controller
{
    // Lista todas as setlists da banda do usuário
    public function index()
    {
        $banda = auth()->user()->banda;

        if (!$banda) {
            return redirect()->route('banda.create')
                ->with('msg', 'Você precisa criar uma banda antes de acessar setlists.')
                ->with('alert-type', 'warning-main');
        }

        $setlists = $banda->setlists()->with('musicas')->get();

        return view('setlist.index', ['setlists' => $setlists]);
    }

    // detalhes da setlist
    public function show($id)
    {
        $setlist = Setlist::with('musicas')->findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $setlist->banda_id !== $banda->id) {
            return redirect()->route('setlist.index')
                ->with('msg', 'Setlist não encontrada ou acesso negado.')
                ->with('alert-type', 'warning-main');
        }

        return view('setlist.show', ['setlist' => $setlist]);
    }

    // Form de criação de setlist
    public function create()
    {
        $banda = auth()->user()->banda;
        if (!$banda) {
            return redirect()->route('banda.create')
                ->with('msg', 'Você precisa criar uma banda antes de criar um setlist.')
                ->with('alert-type', 'warning-main');
        }

        $musicas = $banda->musicas;

        return view('setlist.create', compact('musicas'));
    }

    // Salva nova setlist
    public function store(Request $request)
    {
        $banda = auth()->user()->banda;
        if (!$banda) {
            return redirect()->route('banda.create')
                ->with('msg', 'Você precisa criar uma banda antes de criar setlists.')
                ->with('alert-type', 'warning-main');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'status' => 'required|string',
            'musicas' => 'array'
        ]);

        $setlist = new Setlist();
        $setlist->banda_id = $banda->id;
        $setlist->nome = $request->nome;
        $setlist->descricao = $request->descricao;
        $setlist->status = $request->status;
        $setlist->save();

        if (!empty($request->musicas)) {
            $setlist->musicas()->sync($request->musicas);
        }

        return redirect()->route('setlist.index')
        ->with('success', 'Setlist criada com sucesso!')
        ->with('alert-type', 'success');
    }

    // Formulário de edição
    public function edit($id)
    {
        $setlist = Setlist::with('musicas')->findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $setlist->banda_id !== $banda->id) {
            return redirect()->route('setlist.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $musicas = $banda->musicas;

        return view('setlist.edit', compact('setlist', 'musicas'));
    }

        // Atualiza setlist
    public function update(Request $request, $id)
    {
        $setlist = Setlist::findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $setlist->banda_id !== $banda->id) {
            return redirect()->route('setlist.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'status' => 'required|string|in:ativa,inativa',
            'musicas' => 'array'
        ]);

        // Atualiza os campos permitidos
        $setlist->update($validated);

        // Sincroniza músicas
        $setlist->musicas()->sync($request->musicas ?? []);

        return redirect()->route('setlist.index')
        ->with('success', 'Setlist atualizada com sucesso!')
        ->with('alert-type', 'success');
    }


    // Exclui setlist
    public function destroy($id)
    {
        $setlist = Setlist::findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $setlist->banda_id !== $banda->id) {
            return redirect()->route('setlist.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $setlist->delete();
        return redirect()->route('setlist.index')
        ->with('success', 'Setlist excluída com sucesso!')
        ->with('alert-type', 'success');
    }

    // Adiciona música à setlist
    public function addMusica(Request $request, $id)
    {
        $setlist = Setlist::with('musicas')->findOrFail($id);
        $banda = auth()->user()->banda;

        if (!$banda || $setlist->banda_id !== $banda->id) {
            return redirect()->route('setlist.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $request->validate([
            'musica_id' => 'required|exists:musicas,id',
            'ordem' => 'nullable|integer|min:1'
        ]);

        if (!$setlist->musicas->contains($request->musica_id)) {
            $setlist->musicas()->attach($request->musica_id, ['ordem' => $request->ordem ?? 1]);
        }

        return redirect()->back()
        ->with('success', 'Música adicionada à setlist!')
        ->with('alert-type', 'success');
    }

    // Remove música da setlist
    public function removeMusica($setlist_id, $musica_id)
    {
        $setlist = Setlist::findOrFail($setlist_id);
        $banda = auth()->user()->banda;

        if (!$banda || $setlist->banda_id !== $banda->id) {
            return redirect()->route('setlist.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $setlist->musicas()->detach($musica_id);
        return redirect()->back()
        ->with('success', 'Música removida da setlist!')
        ->with('alert-type', 'success');
    }
}
