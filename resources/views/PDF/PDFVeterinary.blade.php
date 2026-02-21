<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Veterinarios</title>
    <style>
        @page {
            margin: 1cm 1cm;
            font-family: 'Helvetica', 'Arial', sans-serif;
        }

        body {
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* --- Paleta Emerald --- */
        .header-table {
            width: 100%;
            border-bottom: 2px solid #047857;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header-logo {
            font-size: 24px;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
            vertical-align: middle;
            /* Centrado vertical */
        }

        .header-meta {
            text-align: right;
            font-size: 10px;
            color: #666;
            vertical-align: middle;
            /* Centrado vertical */
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        .styled-table thead tr {
            background-color: #047857;
            color: #ffffff;
            /* Quitamos alineación global para controlar por columna */
        }

        .styled-table th,
        .styled-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #dddddd;
            /* CLAVE: Centrado Vertical para que no se vea disparejo */
            vertical-align: middle;
        }

        .styled-table tbody tr:nth-of-type(even) {
            background-color: #ecfdf5;
        }

        .styled-table tbody tr:last-of-type {
            border-bottom: 2px solid #047857;
        }

        .font-bold {
            font-weight: bold;
        }

        .badge {
            background: #d1fae5;
            /* Emerald suave */
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 9px;
            color: #065f46;
            /* Emerald oscuro */
            display: inline-block;
            font-weight: bold;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 9px;
            color: #999;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>

    <table class="header-table">
        <tr>
            <td class="header-logo">
                ZOOCARE VETERINARIA
            </td>
            <td class="header-meta">
                <strong>Reporte:</strong> Listado Oficial de Veterinarios<br>
                <strong>Fecha:</strong> {{ now()->format('d/m/Y') }}<br>
                <strong>Hora:</strong> {{ now()->format('H:i A') }}
            </td>
        </tr>
    </table>

    <table class="styled-table">
        <thead>
            <tr>
                <th style="width: 22%; text-align: left;">Veterinario</th>

                <th style="width: 12%; text-align: center;">Cédula</th>

                <th style="width: 18%; text-align: center;">Contacto</th>

                <th style="width: 23%; text-align: left;">Dirección</th>

                <th style="width: 10%; text-align: center;">Credenciales</th>

                <th style="width: 15%; text-align: center;">Especialidad</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($veterinary as $vet)
                <tr>
                    <td style="text-align: left;">
                        <span class="font-bold">{{ $vet->nombre }}</span> {{ $vet->apellido }}
                    </td>

                    <td style="text-align: center;">
                        {{ $vet->cedula }}
                    </td>

                    <td style="text-align: center;">
                        <div>{{ $vet->telefono }}</div>
                        <div style="font-size: 9px; color: #666;">{{ $vet->correo }}</div>
                    </td>

                    <td style="text-align: left; font-size: 9px;">
                        {{ Str::limit($vet->direccion, 50) }}
                    </td>

                    <td style="text-align: center;">
                        <div><span style="color:#666; font-size: 8px;">Col:</span> <b>{{ $vet->tuition->name }}</b>
                        </div>
                        <div><span style="color:#666; font-size: 8px;">MPPS:</span> {{ $vet->MPPS }}</div>
                    </td>

                    <td style="text-align: center;">
                        <span class="badge">{{ $vet->especialidad }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: right; font-size: 11px; color: #047857;">
        <strong>Total Registros:</strong> {{ count($veterinary) }}
    </div>

    <div class="footer">
        Este documento es un reporte generado automáticamente por el sistema.
    </div>

</body>

</html>
