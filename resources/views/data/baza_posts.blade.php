@extends('layouts.master')

@section('content')
<h1>Baza</h1>
@isset($posts)
            <h2>Postów: {{ count($posts) }}</h2>
            @foreach($posts as $p)
                <h3>{{ $p->title }}</h3>
                <p>{{ $p->id }}</p>
                <h4>{{ $p->author->name }}</h4>
                <p>{{ $p->content }}</p>
                <h3>Komentarze:</h3>
                @foreach($p->comment as $c)
                    <h4>{{ $c->author->name }}</h4>
                    <p>{{ $c->content }}</p>
                @endforeach
                <hr />
            @endforeach
        @endisset
@endsection
