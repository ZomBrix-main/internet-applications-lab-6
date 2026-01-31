@extends('layouts.master')

@section('content')
<h1>Baza</h1>
@isset($authors)
            <h2>Użytkowników: {{ count($authors) }}</h2>
            @foreach($authors as $a)
                <h3>{{ $a->name }}</h3>
                <p>{{ $a->id }}</p>
                <p>{{ $a->email }}</p>
                <hr />
            @endforeach
        @endisset
@endsection
