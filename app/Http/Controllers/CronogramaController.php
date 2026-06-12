<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Compromisso;

class CronogramaController extends Controller
{
    public function index()
    {
        $banda = auth()->user()->banda;
        $compromissos = $banda->compromissos()->orderBy('data')->get();
        return view('cronograma.index', ['compromissos' => $compromissos]);
    }
}
