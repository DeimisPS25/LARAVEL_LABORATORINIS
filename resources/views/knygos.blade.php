<!DOCTYPE html>
<html lang="lt">
<head>
    <meta charset="UTF-8">
    <title>Knygų sąrašas</title>
</head>
<body>
    <h1>Knygų sąrašas</h1>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Pavadinimas</th>
                <th>Autorius</th>
                <th>Išleidimo metai</th>
                <th>Kaina (€)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($knygos as $knyga)
                <tr>
                    <td>{{ $knyga->id }}</td>
                    <td>{{ $knyga->pavadinimas }}</td>
                    <td>{{ $knyga->autorius }}</td>
                    <td>{{ $knyga->metai }}</td>
                    <td>{{ $knyga->kaina }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>