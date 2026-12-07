<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HorarioController extends Controller
{
    private const DIAS = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        0 => 'Domingo',
    ];

    public function index()
    {
        $dias = self::DIAS;

        $horarios = Horario::all()->keyBy('dia_semana');

        $estadoActual = Horario::estadoActual();

        return view('horarios.index', compact(
            'dias',
            'horarios',
            'estadoActual'
        ));
    }

    public function update(Request $request)
    {
        $reglas = [
            'dias' => ['required', 'array', 'size:7'],
        ];

        foreach (array_keys(self::DIAS) as $dia) {
            $reglas["dias.$dia.abierto"] = [
                'required',
                'boolean',
            ];

            $reglas["dias.$dia.hora_apertura"] = [
                'required',
                'date_format:H:i',
            ];

            $reglas["dias.$dia.hora_cierre"] = [
                'required',
                'date_format:H:i',
            ];
        }

        $datos = $request->validate($reglas);

        foreach (self::DIAS as $dia => $nombre) {
            $horario = $datos['dias'][$dia];

            if (
                (bool) $horario['abierto']
                && $horario['hora_cierre'] <= $horario['hora_apertura']
            ) {
                throw ValidationException::withMessages([
                    "dias.$dia.hora_cierre" =>
                        "El horario de cierre de $nombre debe ser posterior al de apertura.",
                ]);
            }
        }

        DB::transaction(function () use ($datos) {
            foreach (array_keys(self::DIAS) as $dia) {
                $horario = $datos['dias'][$dia];

                Horario::updateOrCreate(
                    ['dia_semana' => $dia],
                    [
                        'hora_apertura' => $horario['hora_apertura'] . ':00',
                        'hora_cierre' => $horario['hora_cierre'] . ':00',
                        'abierto' => (bool) $horario['abierto'],
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.horarios.index')
            ->with('success', 'Los horarios se actualizaron correctamente.');
    }
}
