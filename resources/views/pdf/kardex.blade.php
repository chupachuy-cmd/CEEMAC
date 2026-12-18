<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Kardex {{ $student->matricula }}</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 11px; color: #1f2937; }
        .header { text-align: center; border-bottom: 2px solid #15324f; padding-bottom: 8px; margin-bottom: 14px; }
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 4px; }
        .header-table td { vertical-align: middle; border: none; padding: 0; }
        .pdf-logo { height: 64px; width: auto; }
        .header h1 { margin: 0; font-size: 17px; color: #15324f; }
        .header p { margin: 2px 0; font-size: 11px; color: #4b5563; }
        .subtitle { text-align: center; font-size: 13px; font-weight: bold; margin: 10px 0 14px; text-transform: uppercase; letter-spacing: 1px; }
        h2 { font-size: 12px; color: #15324f; border-bottom: 1px solid #d1d5db; padding-bottom: 3px; margin: 16px 0 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #d1d5db; padding: 4px 6px; text-align: left; }
        th { background: #eef2f7; font-size: 10px; text-transform: uppercase; }
        .info td { border: none; padding: 3px 6px; }
        .info td.label { color: #6b7280; width: 22%; }
        .center { text-align: center; }
        .right { text-align: right; }
        .aprobado { color: #166534; font-weight: bold; }
        .reprobado { color: #b91c1c; font-weight: bold; }
        .summary { margin-top: 12px; border: 2px solid #15324f; padding: 8px 12px; text-align: right; font-size: 12px; }
        .summary strong { font-size: 15px; }
        .signatures { margin-top: 48px; width: 100%; }
        .signatures td { border: none; text-align: center; padding-top: 28px; }
        .line { border-top: 1px solid #374151; margin: 0 30px; }
        .footer { margin-top: 18px; font-size: 9px; color: #6b7280; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 90px;">
                    <img src="{{ public_path('Logo-CEEMac1-300x259.png') }}" alt="C.E.E.M.A.C." class="pdf-logo">
                </td>
                <td>
                    <h1>Iglesia Eliasista de México</h1>
                    <p>Sistema de Control Escolar · Expediente Digital y Calificaciones</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="subtitle">Kardex académico</div>

    <h2>Datos del alumno</h2>
    <table class="info">
        <tr>
            <td class="label">Nombre completo</td>
            <td>{{ $student->nombreCompleto() }}</td>
            <td class="label">Matrícula</td>
            <td>{{ $student->matricula }}</td>
        </tr>
        <tr>
            <td class="label">Fecha de nacimiento</td>
            <td>{{ $student->fecha_nacimiento?->format('d/m/Y') }}</td>
            <td class="label">CURP</td>
            <td>{{ $student->curp ?: '—' }}</td>
        </tr>
        <tr>
            <td class="label">Estatus</td>
            <td>{{ ucfirst($student->estatus) }}</td>
            <td class="label">Tutor</td>
            <td>{{ $student->tutor_nombre }}</td>
        </tr>
    </table>

    <h2>Estatus de documentos</h2>
    @if ($student->documents->isEmpty())
        <p>Sin documentos registrados.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Tipo</th>
                    <th>Archivo</th>
                    <th>Estatus</th>
                    <th>Validado</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($student->documents as $document)
                    <tr>
                        <td>{{ $document->tipo_legible }}</td>
                        <td>{{ $document->nombre_original }}</td>
                        <td class="center">{{ ucfirst($document->estatus) }}</td>
                        <td class="center">{{ $document->validado_at?->format('d/m/Y') ?: '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <h2>Materias y calificaciones</h2>
    @if ($student->enrollments->isEmpty())
        <p>Sin materias cursadas.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Materia</th>
                    <th>Periodo / Grupo</th>
                    <th class="center">P1</th>
                    <th class="center">P2</th>
                    <th class="center">P3</th>
                    <th class="center">Final</th>
                    <th class="center">Promedio</th>
                    <th class="center">Estatus</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($student->enrollments as $enrollment)
                    @php
                        $p1 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 1);
                        $p2 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 2);
                        $p3 = $enrollment->grades->first(fn ($g) => $g->tipo === 'parcial' && (int) $g->parcial === 3);
                        $final = $enrollment->grades->first(fn ($g) => $g->tipo === 'final');
                    @endphp
                    <tr>
                        <td>{{ $enrollment->course->subject->nombre }}</td>
                        <td>{{ $enrollment->course->group->period->nombre }} · Grupo {{ $enrollment->course->group->nombre }}</td>
                        <td class="center">{{ $p1 ? number_format($p1->calificacion, 2) : '—' }}</td>
                        <td class="center">{{ $p2 ? number_format($p2->calificacion, 2) : '—' }}</td>
                        <td class="center">{{ $p3 ? number_format($p3->calificacion, 2) : '—' }}</td>
                        <td class="center">{{ $final ? number_format($final->calificacion, 2) : '—' }}</td>
                        <td class="center">{{ $enrollment->promedio !== null ? number_format($enrollment->promedio, 2) : '—' }}</td>
                        <td class="center {{ $enrollment->aprobado ? 'aprobado' : 'reprobado' }}">
                            {{ ucfirst($enrollment->estatus) }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <div class="summary">
        Promedio general acumulado:
        <strong>{{ $promedio !== null ? number_format($promedio, 2) : '—' }}</strong>
    </div>

    <table class="signatures">
        <tr>
            <td>
                <div class="line"></div>
                Control Escolar
            </td>
            <td>
                <div class="line"></div>
                Dirección Académica
            </td>
        </tr>
    </table>

    <div class="footer">
        Documento generado el {{ now()->format('d/m/Y H:i') }} · CEEMAC
    </div>
</body>
</html>
