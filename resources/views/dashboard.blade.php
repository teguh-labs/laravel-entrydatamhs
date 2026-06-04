<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Hasil Input</title>
</head>
<body>
    <h1>Selamat Siang!</h1>

    <h3>Daftar Mahasiswa di Database:</h3>
    <table border="1" cellpadding="8" style="border-collapse: collapse; min-width: 400px;">
        <thead style="background-color: #eee;">
            <tr>
                <th>No</th>
                <th>Nama Lengkap</th>
                <th>NIM</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswa as $index => $mhs)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $mhs->nama }}</td>
                    <td>{{ $mhs->nim }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <a href="/"><button>Tambah Data Lagi</button></a>
</body>
</html>
