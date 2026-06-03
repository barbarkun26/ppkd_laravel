@extends('main')
@section('title', 'Operasi Pengurangan')
@section('content')



    <br><br>
    <form action="{{ route('action-kurang') }}" method="post">
        <label for="">Angka 1</label>
        <input type="text" placeholder="Masukkan angka" name="angka_1">
        -
        <label for="">Angka 2</label>
        <input type="text" placeholder="Masukkan angka" name="angka_2">

        <br><br>
        <button type="submit">Process</button>
    </form>
    <h1>Jumlahnya : {{ $jumlah }}</h1>

@endsection