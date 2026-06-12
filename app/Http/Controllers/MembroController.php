<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Membro;

class MembroController extends Controller
{
    public function store(Request $request, $banda_id)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'funcao' => 'nullable|string|max:255',
        ]);

        Membro::create([
            'banda_id' => $banda_id,
            'nome' => $request->nome,
            'funcao' => $request->funcao,
        ]);

        return redirect()
            ->route('banda.edit', $banda_id)
            ->with('success', 'Membro adicionado com sucesso!')
            ->with('alert-type', 'success');
    }

    public function update(Request $request, $id)
    {
        $membro = Membro::findOrFail($id);

        $request->validate([
            'nome' => 'required|string|max:255',
            'funcao' => 'nullable|string|max:255',
        ]);

        $membro->update([
            'nome' => $request->nome,
            'funcao' => $request->funcao,
        ]);

        return redirect()
            ->route('banda.edit', $membro->banda_id)
            ->with('success', 'Membro atualizado com sucesso!')
            ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        $membro = Membro::findOrFail($id);
        $bandaId = $membro->banda_id;
        $membro->delete();

        return redirect()
            ->route('banda.edit', $bandaId)
            ->with('success', 'Membro removido com sucesso!')
            ->with('alert-type', 'success');
    }
}
