<!DOCTYPE html>
<html>
<head>
   <style>
    body {
        font-family: Helvetica, Arial, sans-serif;
    }
    .header-container {
        display: flex;
        align-items: center;
        border-bottom: 2px solid #d91e4a;
        padding-bottom: 10px;
        margin-bottom: 20px;
    }
    .logo {
        width: 80px;
        margin-right: 20px;
    }
    .header-content {
        flex: 1;
        text-align: center;
    }
    .header-title {
        font-size: 24px;
        font-weight: bold;
        margin: 0;
        color: #d91e4a;
    }
    .header-subtitle {
        font-size: 14px;
        margin: 4px 0;
        color: #333;
    }
    .header-date {
        font-size: 12px;
        color: #555;
    }

    /* AÑADE ESTO */
    .table-container {
        margin: 20px auto;
        width: 90%;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
        margin: 0 auto; /* Centrar la tabla */
    }
    th, td {
        border: 1px solid #000;
        padding: 6px;
        text-align: center;
    }
    .header {
        background-color: #d91e4a;
        color: white;
    }
</style>
</head>
<body>

    <div class="header-container">
        <img src="{{ public_path('images/logo.png') }}" class="logo">
        <div class="header-content">
            <p class="header-title">Reporte de Vehículos</p>
            <p class="header-subtitle">Sistema de Gestión de Autos</p>
            <p class="header-date">Generado: {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY - HH:mm') }}</p>
        </div>
    </div>

    <div class="table-container">
    <table>
        <thead>
            <tr>
                <th class="header">Código del Auto</th>
                <th class="header">Marca</th>
                <th class="header">Precio</th>
                <th class="header">Moneda</th>
                <th class="header">Duración de Garantía</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cars as $car)
                <tr>
                    <td>{{ $car->CarCode }}</td>
                    <td>{{ $car->BrandName }}</td>
                    <td>{{ $car->Amount }}</td>
                    <td>{{ $car->CurrencyCode }}</td>
                    <td>{{ $car->Duration }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
