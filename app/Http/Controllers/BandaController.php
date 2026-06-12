<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banda;

class BandaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        $banda = $user->banda;

        if (!$banda) {
            return redirect()->route('banda.create')
            ->with('msg', 'Você ainda não possui uma banda.')
            ->with ('alert-type', 'warning-main');
        }

        return view('banda.show', ['banda' => $banda]);
    }

    public function create()
    {
        $user = auth()->user();

        if ($user->banda) {
            return redirect()->route('banda.index')
                ->with('msg', 'Você já possui uma banda cadastrada!')
                ->with('alert-type', 'warning-main');
        }

        return view('banda.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'foto' => 'nullable|image|max:2048'
        ]);

        $banda = new Banda();
        $banda->user_id = auth()->id();
        $banda->nome = $request->nome;
        $banda->descricao = $request->descricao;

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $image = $request->foto;
            $imageName = md5($image->getClientOriginalName() . time()) . '.' . $image->extension();
            $image->move(public_path('img/bandas'), $imageName);
            $banda->foto = $imageName;
        } else {
            $banda->foto = 'default.png';
        }

        $banda->save();

        return redirect()->route('banda.index')
        ->with('success', 'Banda criada com sucesso!')
        ->with('alert-type', 'success');
    }
    public function edit($id)
    {
        $banda = Banda::findOrFail($id);
        // dd($banda);

        if ($banda->user_id != auth()->id()) {
            return redirect()->route('banda.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        return view('banda.edit', ['banda' => $banda]);
    }

    public function update(Request $request, $id)
    {
        $banda = Banda::findOrFail($id);

        if ($banda->user_id != auth()->id()) {
            return redirect()->route('banda.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');
        }

        $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'foto' => 'nullable|image|max:2048'
        ]);
        
        $banda->nome = $request->nome;
        $banda->descricao = $request->descricao;

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $image = $request->foto;
            $imageName = md5($image->getClientOriginalName() . time()) . '.' . $image->extension();
            $image->move(public_path('img/bandas'), $imageName);
            $banda->foto = $imageName;
        } elseif (!$banda->foto) {
            $banda->foto = 'default.png';
        }

        $banda->save();

        return redirect()->route('banda.index')
        ->with('success', 'Banda atualizada com sucesso!')
        ->with('alert-type', 'success');
    }

    public function destroy($id)
    {
        $banda = Banda::findOrFail($id);

        if ($banda->user_id != auth()->id()) {
            return redirect()->route('banda.index')
            ->with('msg', 'Acesso negado.')
            ->with('alert-type', 'warning-main');;
        }

        $banda->delete();

        return redirect()->route('banda.index')
        ->with('success', 'Banda excluída com sucesso!')
        ->with('alert-type', 'success');
    }
}
