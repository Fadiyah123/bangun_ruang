<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Limas</title>
</head>
<body>
    <h1>Limas</h1>
    <form action="{{ route('store_limas') }}" method="post">
        @csrf
        <label for="">Sisi</label>
        <input type="number" name="sisi">
        <br><br>
        <label for="">Tinggi</label>
        <input type="number" name="tinggi">
        <br><br>
        <button type="submit">Proses</button>
        <a href="{{ url()->previous() }}">Kembali</a>
    </form>
    <h3>volume : {{ $volume ?? 0 }} </h3>
    <h3>luas alas : {{ $luasAlas ?? 0 }} </h3>
</body>
</html>
