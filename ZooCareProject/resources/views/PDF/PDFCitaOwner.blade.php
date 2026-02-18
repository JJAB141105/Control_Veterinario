<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Comprobante de Cita #{{ str_pad($cita->id, 3, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            margin: 1cm;
            font-family: 'Helvetica', 'Arial', sans-serif;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            color: #333;
            font-size: 13px;
            line-height: 1.5;
        }

        .container {
            width: 100%;
            margin: 0 auto;
            border: 1px solid #ddd;
            border-top: 5px solid #047857;
            padding: 30px;
            background-color: #fff;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #047857;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h1 {
            margin: 0;
            text-transform: uppercase;
            font-size: 26px;
            color: #047857;
            letter-spacing: 1px;
        }

        .header span {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-table {
            width: 100%;
            margin-bottom: 15px;
            border-collapse: collapse;
        }

        .info-table td {
            vertical-align: top;
            padding: 5px 0;
        }

        .label {
            font-size: 10px;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }

        .value {
            font-size: 14px;
            font-weight: normal;
            color: #111;
        }

        .box-date {
            background-color: #ecfdf5;
            border: 1px dashed #047857;
            border-radius: 8px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .box-date .value {
            font-size: 18px;
            font-weight: bold;
            color: #065f46;
        }

        .motive-box {
            background: #f9f9f9;
            border-left: 4px solid #047857;
            padding: 10px;
            font-style: italic;
            color: #555;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            color: #ffffff;
            background-color: #555;
            line-height: 1;
            vertical-align: middle;
            margin-top: 2px;
        }

        .signatures {
            margin-top: 60px;
            width: 100%;
        }

        .sig-line {
            width: 60%;
            margin: 0 auto;
            border-top: 1px solid #999;
            padding-top: 5px;
            font-size: 11px;
            color: #666;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #eee;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    @php
        $bgEstado = '#6b7280';
        $estadoStr = strtolower($cita->estado);

        if (str_contains($estadoStr, 'atendido')) {
            $bgEstado = '#047857';
        } elseif (str_contains($estadoStr, 'pendiente')) {
            $bgEstado = '#d97706';
        } elseif (str_contains($estadoStr, 'cancelada')) {
            $bgEstado = '#dc2626';
        }
    @endphp

    <div class="container">
        <div class="header">
            <h1>ZOOCARE</h1>
            <span>Comprobante de Cita Médica</span><br>
            <div style="margin-top: 5px; font-size: 10px; color: #999;">
                Generado el: {{ date('d/m/Y H:i A') }}
            </div>
        </div>

        <table class="info-table">
            <tr>
                <td width="100%">
                    <span class="label">Folio de Control:</span>
                    <span class="value" style="font-size: 16px;">
                        #{{ str_pad($cita->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                </td>
                <td width="50%" style="text-align: right; vertical-align: middle;">
                    <span class="label" style="display:inline-block; margin-right: 5px; vertical-align: middle;">
                        Estado Actual:
                    </span>
                    <span class="badge" style="background-color: {{ $bgEstado }};">
                        {{ $cita->estado }}
                    </span>
                </td>
            </tr>
        </table>

        <table class="info-table" style="margin-top: 10px;">
            <tr>
                <td width="50%">
                    <span class="label">Responsable</span>
                    <div class="value" style="font-weight: bold;">
                        {{ $cita->owner->nombre ?? 'Sin Asignar' }} {{ $cita->owner->apellido ?? '' }}
                    </div>
                    <div style="font-size: 11px; color: #666;">
                        C.I: {{ $cita->owner->cedula ?? '---' }}
                    </div>
                    <div style="font-size: 11px; color: #666;">
                        Tlf: {{ $cita->owner->telefono ?? '---' }}
                    </div>
                </td>
                <td width="50%">
                    <span class="label">Paciente (Mascota)</span>
                    <div class="value" style="font-weight: bold;">
                        {{ $cita->pet->nombre ?? 'Mascota eliminada' }}
                    </div>
                    <div style="font-size: 11px; color: #666;">
                        {{ $cita->pet->raza ?? 'Raza desconocida' }}
                        @if (isset($cita->pet->edad))
                            • {{ $cita->pet->edad }} años
                        @endif
                    </div>
                </td>
            </tr>
        </table>

        <div class="box-date">
            <table width="100%">
                <tr>
                    <td style="border-right: 1px dashed #047857;">
                        <span class="label">Fecha Programada</span>
                        <div class="value">
                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }}
                        </div>
                    </td>
                    <td style="border-right: 1px dashed #047857;">
                        <span class="label">Hora Estimada</span>
                        <div class="value">
                            {{ \Carbon\Carbon::parse($cita->hora_entrada)->format('h:i A') }}
                        </div>
                    </td>
                    <td>
                        <span class="label">Veterinario</span>
                        <div class="value" style="font-size: 14px;">
                            {{ $cita->veterinary->nombre ?? 'Por asignar' }} {{ $cita->veterinary->apellido ?? '' }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        <div style="margin-bottom: 20px;">
            <span class="label" style="margin-bottom: 5px;">Motivo de la Consulta</span>
            <div class="motive-box">
                "{{ $cita->motivo }}"
            </div>
        </div>

        <table class="signatures">
            <tr>
                <td style="text-align: center;">
                    <div class="sig-line">
                        Firma del Propietario<br>
                        <span style="font-size: 9px; font-weight: normal;">Acepto términos y condiciones</span>
                    </div>
                </td>
                <td style="text-align: center;">
                    <div class="sig-line">
                        Sello / Firma Veterinaria<br>
                        <span style="font-size: 9px; font-weight: normal;">Zoocare Medical Team</span>
                    </div>
                </td>
            </tr>
        </table>

        <div class="footer">
            <strong>IMPORTANTE:</strong> Favor presentarse 15 minutos antes de la hora indicada.<br>
            Cualquier cancelación debe realizarse con 24 horas de antelación.<br>
            Zoocare System &copy; {{ date('Y') }}
        </div>
    </div>

</body>

</html>
