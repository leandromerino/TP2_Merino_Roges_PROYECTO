<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Horario extends Model
{
    protected $table = 'horarios';

    protected $fillable = [
        'dia_semana',
        'hora_apertura',
        'hora_cierre',
        'abierto',
    ];

    protected function casts(): array
    {
        return [
            'dia_semana' => 'integer',
            'abierto' => 'boolean',
        ];
    }

    public static function estadoActual(): array
    {
        $ahora = Carbon::now('America/Argentina/Buenos_Aires');

        $horarios = self::all()->keyBy('dia_semana');

        $horarioHoy = $horarios->get($ahora->dayOfWeek);

        $horaActual = $ahora->format('H:i');

        if (
            $horarioHoy
            && $horarioHoy->abierto
            && $horaActual >= substr($horarioHoy->hora_apertura, 0, 5)
            && $horaActual < substr($horarioHoy->hora_cierre, 0, 5)
        ) {
            return [
                'abierto' => true,
                'mensaje' => 'La cafetería está abierta. Ya podés realizar pedidos.',
            ];
        }

        // Buscar la siguiente apertura, hasta siete días adelante.
        for ($i = 0; $i <= 7; $i++) {
            $fecha = $ahora->copy()->startOfDay()->addDays($i);

            $horario = $horarios->get($fecha->dayOfWeek);

            if (!$horario || !$horario->abierto) {
                continue;
            }

            $apertura = $fecha->copy()
                ->setTimeFromTimeString($horario->hora_apertura);

            if ($apertura->greaterThan($ahora)) {
                return [
                    'abierto' => false,
                    'mensaje' => 'La cafetería está cerrada. Próxima apertura: '
                        . $apertura->locale('es')->translatedFormat('l d/m H:i')
                        . ' hs.',
                ];
            }
        }

        return [
            'abierto' => false,
            'mensaje' => 'La cafetería está cerrada. Todavía no hay una próxima apertura configurada.',
        ];
    }
}
