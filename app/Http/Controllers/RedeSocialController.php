<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RedeSocial;

class RedeSocialController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'banda_id' => 'required|exists:bandas,id',
            'nome' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        RedeSocial::create([
            'banda_id' => $request->banda_id,
            'nome' => $request->nome,
            'url' => $request->url,
        ]);

        return redirect()
            ->route('banda.edit', $request->banda_id)
            ->with('success', 'Rede social adicionada com sucesso!');
    }

    public function update(Request $request, $id)
    {
        $rede = RedeSocial::findOrFail($id);

        $request->validate([
            'nome' => 'required|string|max:255',
            'url' => 'required|url',
        ]);

        $rede->update([
            'nome' => $request->nome,
            'url' => $request->url,
        ]);

        return redirect()
            ->route('banda.edit', $rede->banda_id)
            ->with('success', 'Rede social atualizada com sucesso!');
    }

    public function destroy($id)
    {
        $rede = RedeSocial::findOrFail($id);
        $bandaId = $rede->banda_id;
        $rede->delete();

        return redirect()
            ->route('banda.edit', $bandaId)
            ->with('success', 'Rede social removida com sucesso!');
    }
}
