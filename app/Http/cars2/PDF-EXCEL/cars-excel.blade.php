<table style="width: 100%; border: collapse; font-size: 14px; text-align: center;" >
    <tr style="padding: 10px;">
        <td colspan="5" style="padding: 10px;">
            <div style="display: flex; align-items:center; justify-content: center">
                <<img src="{{ public_path('images/logo.png')}}" width="100" style="padding: 10px;">
            </div>
        </td>
    </tr>

    <tr>
        <td colspan="5" style="text-align: center; font-size: 24px; color: #217346; margin: 0;">
            Reporte de Vehículos
        </td>
    </tr>
     <tr>
        <td colspan="5" style="text-align: center; font-size: 14px; color: #333;">
            Sistema de Gestión de Autos
        </td>
    </tr>
     <tr>
        <td colspan="5" style="text-align: center; font-size: 12px; color: #333;">
            Generado: {{ \Carbon\Carbon::now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY - HH:mm')}}
        </td>
    </tr>

    <tr>
        <td colspan="5"></td>
    </tr>

    <thead>
        <tr>
            <th style="border: 1px solid black; text-align: center; padding; 8px; background-color: #217346; color: white; font-weight: bold;">
                Código del Auto
            </th>
            <th style="border: 1px solid black; text-align: center; padding; 8px; background-color: #217346; color: white; font-weight: bold;">
                Marca
            </th>
            <th style="border: 1px solid black; text-align: center; padding; 8px; background-color: #217346; color: white; font-weight: bold;">
                Precio
            </th>
            <th style="border: 1px solid black; text-align: center; padding; 8px; background-color: #217346; color: white; font-weight: bold;">
                Moneda
            </th>
            <th style="border: 1px solid black; text-align: center; padding; 8px; background-color: #217346; color: white; font-weight: bold;">
                Duración de garantía
            </th>
        </tr>
    </thead>

    <tbody>
        @foreach ($cars as $car)
            <tr>
                <td style="border: 1px solid black; text-align:center; width: 20em; padding: 6px;">{{$car->CarCode}}</td>
                <td style="border: 1px solid black; text-align:center; width: 10em; padding: 6px;">{{$car->BrandName}}</td>
                <td style="border: 1px solid black; text-align:center; width: 10em; padding: 6px;">{{$car->Amount}}</td>
                <td style="border: 1px solid black; text-align:center; width: 10em; padding: 6px;">{{$car->CurrencyCode}}</td>
                <td style="border: 1px solid black; text-align:center; width: 20em; padding: 6px;">{{$car->Duration}}</td>
            </tr>
            @endforeach
    </tbody>

</table>
