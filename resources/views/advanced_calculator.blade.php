@extends('layouts.master')

@section('content')
   <h1>Zaawansowany Kalkulator</h1>

   <div>
   <form method="post">
        @csrf
        <div">
            <input type="number" name="p" value="{{ $p ?? ''}}" required>            
            <select name="dzialanie" required>
                <option value="+">+</option>
                <option value="-">-</option>
                <option value="*">*</option>
                <option value="/">/</option>
                <option value="^">^</option>
                <option value="#">#</option>
            </select>
            <input type="number" name="o" value="{{ $o ?? ''}}" required>
            <br>
            <input class="button" type="submit" value="Oblicz">
        </div>
        <div class="container">
        <br>
        <br>
        @php
        $p = $p ?? null;
        $o = $o ?? null;
        @endphp
        @if(($p && $o)!=null)
        <span class="wynik">dzialanie:{{ $p ?? '' }}{{$dzialanie ?? ''}}{{$o ?? ''}}</span>
        <br>
        <span class="wynik">wynik: {{ $wynikp ?? '' }}</span>
        @endif
        </div>
    </form>
   </div>
   
    <div>
    <form method="post">
        @csrf
        <h1>(rówanania kwadratowe)</h1>
        <div>
            <input type="number" name="a" value="{{ $a ?? ''}}" required><sapn class="wynik">x<sup>2</sup></sapn>            
            <input type="number" name="b" value="{{ $b ?? ''}}" required><sapn class="wynik">x</sapn> 
            <input type="number" name="c" value="{{ $c ?? ''}}" required>
        </div>
        <div>
            <br>
            <input class="button" type="submit" value="Oblicz">
        </div>
    </from>
    @php
    $wynik = $wynik ?? null; 
    $wynikp = $wynikp ?? null;
    $x1 = $x1 ?? null;
    $x2 = $x2 ?? null;
    $delta = $delta ?? null;
    $lin = $lin ?? null;
    $stala = $stala ?? null;
    $p = $p ?? null;
    $o = $o ?? null;
    @endphp
    <br>
    @if($delta !== null && ($p && $o)==null)
    <span class="wynik">delta: {{ $delta ?? '' }}</span>
    @endif
    <br>
    @if($wynik !== null && ($p && $o)==null)
    <span class="wynik">
        x: {{ $wynik }}
    </span>
        @endif
    <span class="wynik">
    @if($x1 !== null && $x2!== null)
        x1: {{ $x1 ?? '' }} 
        <br>
        x2: {{ $x2 ?? ''}}
    @endif
    @if($lin !== null)
     {{$lin ?? ''}}
    @endif
    @if($stala !== null && ($p && $o)=== null)
     {
        {$stala ?? ''}
    }
    @endif
    </span>
    </div>
@endsection