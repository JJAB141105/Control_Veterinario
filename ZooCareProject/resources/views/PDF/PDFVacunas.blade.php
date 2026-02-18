<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Vacunas</title>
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

        /* --- PALETA EMERALD --- */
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
            /* Centrado vertical logo */
        }

        .header-meta {
            text-align: right;
            font-size: 10px;
            color: #666;
            vertical-align: middle;
            /* Centrado vertical meta */
        }

        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        .styled-table thead tr {
            background-color: #047857;
            color: #ffffff;
            /* Quitamos el text-align global para controlarlo por columna */
        }

        .styled-table th,
        .styled-table td {
            padding: 12px 10px;
            border-bottom: 1px solid #dddddd;
            /* LA CLAVE: Centrado vertical absoluto */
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

        /* Badges centrados */
        .badge-container {
            text-align: center;
            /* Contenedor para forzar centrado del badge */
        }

        .badge {
            background-color: #d1fae5;
            color: #065f46;
            padding: 4px 12px;
            /* Un poco más ancho */
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            display: inline-block;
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
                <strong>Reporte:</strong> Inventario de Vacunas<br>
                <strong>Fecha:</strong> {{ now()->format('d/m/Y') }}<br>
            </td>
        </tr>
    </table>

    <table class="styled-table">
        <thead>
            <tr>
                <th style="width: 35%; text-align: left;">Nombre de la Vacuna</th>
                <th style="width: 25%; text-align: center;">Categoría</th>
                <th style="width: 20%; text-align: center;">Dosis</th>
                <th style="width: 20%; text-align: center;">Fecha de Vencimiento</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($vacunas as $vacuna)
                <tr>
                    <td style="text-align: left;">
                        <span class="font-bold">{{ $vacuna->nombre }}</span>
                    </td>

                    <td style="text-align: center;">
                        <span class="badge">{{ $vacuna->category->nombre }}</span>
                    </td>

                    <td style="text-align: center;">
                        {{ $vacuna->dosis }} Unidades
                    </td>

                    <td style="text-align: center;">
                        {{ \Carbon\Carbon::parse($vacuna->fecha)->format('d/m/Y') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div style="margin-top: 20px; text-align: right; font-size: 11px; color: #047857;">
        <strong>Total Registros:</strong> {{ count($vacunas) }}
    </div>

    <div class="footer">
        Documento generado automáticamente por el sistema de gestión veterinaria.
    </div>

</body>

</html>
