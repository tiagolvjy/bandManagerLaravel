<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Musica;

class MusicaController extends Controller
{
    public function index()
    {
        $banda = auth()->user()->banda;

        if (!$banda) {
            return redirect()->route('banda.create')
            ->with('msg', 'Você precisa criar uma banda antes de acessar músicas.')
            ->with('alert-type', 'warning-main');
        }

        $musicas = $banda->musicas()->get();

        return view('musica.index', compact('musicas'));
    }

    public function create()
    {
        return view('musica.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'artista' => 'nullable|string|max:255',
            'album' => 'nullable|string|max:255',
            'link_cifra' => 'nullable|url',
            'link_spotify' => 'nullable|url',
            'status' => 'nullable|string|max:50'
        ]);

        $banda = auth()->user()->banda;

        if (!$banda) {
            return redirect()->route('banda.create')
            ->with('msg', 'Você precisa criar uma banda antes de adicionar músicas.');
        }

        Musica::create([
            'banda_id' => $banda->id,
            'titulo' => $request->titulo,
            'artista' => $request->artista,
            'album' => $request->album,
            'link_cifra' => $request->link_cifra,
            'link_spotify' => $request->link_spotify,
            'status' => $request->status ?? 'pendente'
        ]);

        return redirect()->route('musica.index')
        ->with('success', 'Música criada com sucesso!')
        ->with('alert-type', 'success');
    }

    public function show($id)
    {
        $musica = Musica::findOrFail($id);
        return view('musica.show', compact('musica'));
    }

    public function edit($id)
    {
        $musica = Musica::findOrFail($id);
        return view('musica.edit', compact('musica'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'titulo' => 'required|string|max:255',
            'artista' => 'nullable|string|max:255',
            'album' => 'nullable|string|max:255',
            'link_cifra' => 'nullable|url',
            'link_spotify' => 'nullable|url',
            'status' => 'required|in:pendente,ensaio,pronta',
        ]);

        $musica = Musica::findOrFail($id);

        $musica->update([
            'titulo' => $request->titulo,
            'artista' => $request->artista,
            'album' => $request->album,
            'link_cifra' => $request->link_cifra,
            'link_spotify' => $request->link_spotify,
            'status' => $request->status,
        ]);

        return redirect()->route('musica.show', $musica->id)
                        ->with('success', 'Música atualizada com sucesso!')
                        ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        Musica::findOrFail($id)->delete();

        return redirect()->route('musica.index')
        ->with('success', 'Música excluída com sucesso!')
        ->with('alert-type', 'success');
    }
}
