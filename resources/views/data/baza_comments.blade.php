@extends('layouts.master')

@section('content')
<h1>Baza</h1>
@isset($comments)
            <h2>Komentarzy: {{ count($comments) }}</h2>
            @foreach($comments as $c)
                <h3>{{ $c->id_post }}</h3>
                <p>{{ $c->id_author }}</p>
                <p>{{ $c->content }}</p>
                <hr />
            @endforeach
        @endisset
@endsection
