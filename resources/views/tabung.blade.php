<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tabung</title>
</head>

<body>
    <h1>Tabung</h1>
    <form action="{{ route('store_tabung') }}" method="post">
        @csrf
        <label for="">Jari-jari</label>
        <input type="number" name="jari">
        <br><br>
        <label for="">Tinggi</label>
        <input type="number" name="tinggi'">
        <br><br>
        <button type="submit">Proses</button>
        <a href="{{ url()->previous() }}">Kembali</a>
    </form>
    @if (isset($hasil_tabung))
        <h3>Hasil Volume : {{ $hasil_tabung['volume'] }}</h3>
        <h3>Hasil Luas : {{ $hasil_tabung['luas'] }}</h3>
    @endif
</body>

</html>
