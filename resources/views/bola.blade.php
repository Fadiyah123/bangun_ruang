<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bola</title>
</head>
<body>
    <h1>Bola</h1>
    <form action="{{ route('store_bola') }}" method="post">
        @csrf
        <label for="">Jari-jari</label>
        <input type="number" name="jari">
        <br><br>
        <button type="submit">Proses</button>
        <a href="{{ url()->previous() }}">Kembali</a>
    </form>
    @if (isset($hasil_bola))
    <h3>Hasil Volume : {{ $hasil_bola['volume'] }}</h3>
    <h3>Hasil Luas : {{ $hasil_bola['luas'] }}</h3>
    @endif
</body>
</html>
