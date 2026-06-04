<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Website</title>
    <style>
        .err-msg{
            font-size: 12px;
            color: red;
            display: block;
        }
    </style>
</head>

<body>
    <h1>Entry data Mahasiswa</h1>
    <h3>{{ $message }}</h3>

    <form action="/proses" method="post">
        @csrf
        <table>
            <tr>
                <td><label for="username">Masukkan Nama</label></td>
                <td>
                    <input type="text" name="us_name" id="username" value="{{old('us_name')}}">
                    @error('us_name')
                        <span class="err-msg">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
            <tr>
                <td><label for="nim">Masukkan NIM</label></td>
                <td>
                    <input type="number" name="us_nim" id="nim" value="{{old('us_nim')}}">
                    @error('us_nim')
                        <span class="err-msg">{{ $message }}</span>
                    @enderror
                </td>
            </tr>
        </table>
        <br>
        <button type="submit">Tambah Data</button>
        <button type="reset">Reset</button>

        <br><br>

        <a href="/dashboard">
            <button type="button">Lihat Data Dashboard</button>
        </a>
    </form>
</body>

</html>
