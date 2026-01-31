@extends('layouts.master')

@section('content')
<h1>Kalkulator podstawowy</h1>
    <form method="post">
        @csrf
        <div">
            <input type="number" name="a" value="{{ $a ?? ''}}" required>            
            <select name="dzialanie" required>
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
                <option value="^">^</option>
                <option value="#">#</option>
            </select>
            <input type="number" name="b" value="{{ $b ?? ''}}" required>
            <br>
            <input class="button" type="submit" value="Oblicz">
        </div>
        <div class="container">
        <br>
        <br>
        <span class="wynik">dzialanie:{{ $a ?? '' }}{{$dzialanie ?? ''}}{{$b ?? ''}}</span>
        <br>
        <span class="wynik">wynik: {{ $wynik ?? '' }}</span>
        </div>
    </form>
@endsection


