<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Tratamiento #{{ $tratamiento->id }}</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            color: #333;
            line-height: 1.6;
        }

        .header {
            width: 100%;
            border-bottom: 2px solid #009879;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header-logo {
            font-size: 24px;
            font-weight: bold;
            color: #009879;
            text-transform: uppercase;
        }

        .header-info {
            text-align: right;
            font-size: 12px;
            color: #777;
        }

        .section-title {
            background-color: #f2f2f2;
            padding: 8px;
            font-size: 16px;
            font-weight: bold;
            border-left: 5px solid #009879;
            margin-top: 20px;
            margin-bottom: 10px;
        }

        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .info-table td {
            padding: 5px;
            vertical-align: top;
        }

        .label {
            font-weight: bold;
            width: 150px;
            color: #555;
        }

        .details-box {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
            background-color: #fafafa;
            min-height: 100px;
        }

        .badge {
            padding: 5px 10px;
            color: white;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
            display: inline-block;
        }

        .bg-proceso {
            background-color: #ca9e0c;
        }

        .bg-completado {
            background-color: #009879;
        }

        .bg-finalizado {
            background-color: #95a5a6;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #aaa;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <table class="header">
        <tr>
            <td class="header-logo">ZOOCARE</td>
            <td class="header-info">
                <strong>Reporte de Tratamiento</strong><br>
                Folio: #{{ str_pad($tratamiento->id, 6, '0', STR_PAD_LEFT) }}<br>
                Fecha de Emisión: {{ date('d/m/Y') }}
            </td>
        </tr>
    </table>

    <div style="text-align: right; margin-bottom: 20px;">
        <span class="label">Estado Actual:</span>
        @php
            $claseEstado = match ($tratamiento->estado) {
                'En proceso' => 'bg-proceso',
                'Completado' => 'bg-completado',
                default => 'bg-finalizado',
            };
        @endphp
        <span class="badge {{ $claseEstado }}">{{ $tratamiento->estado }}</span>
    </div>

    <div class="section-title">Información del Paciente y Cita</div>
    <table class="info-table">
        <tr>
            <td width="50%">
                <table width="100%">
                    <tr>
                        <td class="label">Mascota:</td>
                        <td>{{ $tratamiento->cita->pet->nombre ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Especie/Raza:</td>
                        <td>{{ $tratamiento->cita->pet->especie->nombre ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Propietario:</td>
                        <td>{{ $tratamiento->cita->owner->nombre ?? 'N/A' }}</td>
                    </tr>
                </table>
            </td>
            <td width="50%">
                <table width="100%">
                    <tr>
                        <td class="label">Veterinario:</td>
                        <td>Dr/a. {{ $tratamiento->cita->veterinary->nombre ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <td class="label">Fecha Cita:</td>
                        <td>{{ \Carbon\Carbon::parse($tratamiento->cita->fecha)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <td class="label">Motivo Cita:</td>
                        <td>{{ $tratamiento->cita->motivo }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="section-title">Detalles Clínicos</div>
    <table class="info-table">
        <tr>
            <td class="label">Enfermedad / Diagnóstico:</td>
            <td><strong>{{ $tratamiento->enfermedad }}</strong></td>
        </tr>
        <tr>
            <td class="label">Duración del Tratamiento:</td>
            <td>
                Del {{ \Carbon\Carbon::parse($tratamiento->fecha_inicio)->format('d/m/Y') }}
                al {{ \Carbon\Carbon::parse($tratamiento->fecha_fin)->format('d/m/Y') }}
            </td>
        </tr>
        @if ($tratamiento->vacuna_id)
            <tr>
                <td class="label">Vacuna Aplicada:</td>
                <td>{{ $tratamiento->vacuna->nombre ?? 'Vacuna ID: ' . $tratamiento->vacuna_id }}</td>
            </tr>
        @endif
    </table>

    <div class="section-title">Descripción del Procedimiento</div>
    <div class="details-box">
        {!! nl2br(e($tratamiento->descripcion)) !!}
    </div>

    <div class="footer">
        Este documento es un reporte generado automáticamente por el sistema de gestión veterinaria.<br>
        Página 1 de 1
    </div>

</body>

</html>
