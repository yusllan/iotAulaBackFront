<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dispositivo;
use App\Models\Lectura;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LecturaController extends Controller
{
    public function serie($dispositivo_id)
    {
        $lecturas = Lectura::where('dispositivo_id', $dispositivo_id)
            ->orderBy('registrado_en')
            ->limit(30)
            ->get();

        if ($lecturas->isEmpty()) {
            return response()->json([
                'serie' => [],
                'min' => null,
                'max' => null,
                'actual' => null
            ]);
        }

        $serie = $lecturas->map(fn($l) => [
            'hora' => Carbon::parse($l->registrado_en)->format('H:i'),
            'valor' => (float)$l->valor
        ]);

        return response()->json([
            'serie' => $serie,
            'min'   => $serie->min('valor'),
            'max'   => $serie->max('valor'),
            'actual'=> $serie->last()['valor'],
        ]);
    }

}
