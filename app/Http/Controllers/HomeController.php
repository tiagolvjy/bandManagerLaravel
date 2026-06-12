<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Banda;
use App\Models\Musica;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = Auth::user();
        $banda = Banda::where('user_id', $user->id)->first();

        // Sorteio de música da banda para mostrar musicaDoDia
        if ($banda) {
            $musicaDoDia = $banda->musicas()->inRandomOrder()->first();
        } else {
            // Se não tiver banda, envia null
            $musicaDoDia = null;
        }

        // Próximo compromisso da banda
        $proximoCompromisso = $banda 
            ? $banda->compromissos()
                ->where('data', '>=', now())
                ->orderBy('data', 'asc')
                ->first() 
            : null;

        return view('home', compact('user', 'banda', 'musicaDoDia', 'proximoCompromisso'));
    }
}
