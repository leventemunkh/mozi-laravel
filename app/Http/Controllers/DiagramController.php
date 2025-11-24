<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Eloadas;
use App\Models\Mozi;
use Illuminate\Support\Facades\DB;

class DiagramController extends Controller
{
    public function index()
    {
        // Example: Total revenue by city (sum of bevetel for each varos)
        $data = DB::table('eloadasok')
            ->join('mozik','mozik.id','=','eloadasok.moziid')
            ->select('mozik.varos as label', DB::raw('SUM(eloadasok.bevetel) as total'))
            ->groupBy('mozik.varos')
            ->orderBy('total','desc')
            ->limit(10)
            ->get();

        $labels = $data->pluck('label')->toArray();
        $values = $data->pluck('total')->toArray();

        return view('diagram.index', compact('labels','values'));
    }
}
