<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Print Table</title>
        <meta charset="UTF-8">
        <meta name=description content="">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <!-- Bootstrap CSS -->
        {{-- <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css" rel="stylesheet"> --}}
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.4.0/css/font-awesome.min.css">
        <style>
            body {margin: 20px}
        </style>
    </head>
    <body>
        
        <table class="table table-sm">
            @foreach($data as $row)
                @if ($loop->first)
                <thead>
                    <tr>
                        <th colspan="{{ count($row) }}" class="text-center">
                            <h3>
                                @isset($nameModel){{ $nameModel.' | ' }} @endisset
                                {{ config('app.name') }}
                            </h3>
                            <span class="font-weight-light">Generado por {{ auth()->user()->name }}</span>  <br>
                            <span class="text-sm font-weight-light"> {{ now()->format('d/m/Y H:i') }}</span>
                        </th>
                    </tr>
                    <tr>
                        @foreach($row as $key => $value)
                            <th class="text-white font-weight-light" style="background-color: midnightblue">{!! $key !!}</th>
                        @endforeach
                    </tr>
                </thead>
                @endif
                <tbody >
                    <tr>
                        @foreach($row as $key => $value)
                            @if(is_string($value) || is_numeric($value))
                                <td>{!! $value !!}</td>
                            @else
                                <td></td>
                            @endif
                        @endforeach
                    </tr>
                </tbody>
            @endforeach
        </table>
    </body>
</html>
