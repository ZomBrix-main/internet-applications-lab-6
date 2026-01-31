@extends('layouts.master')

@section('content')
<h2>Autorzy</h2>
<h3>Dodawanie</h3>
<div>
   <form method="POST" action="{{ route('addAuthor') }}">
      @csrf

      <label for="name">Nazwa:</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Mail:</label>
      <input type="text" id="email" name="email" required>

      <button type="submit">Dodaj Autora</button>
   </form>
</div>

<h3>Usuwanie</h3>
<div>
   <form method="POST" action="{{ route('deleteAuthor') }}">
      @csrf
      @method('DELETE')

      <label for="record_id">ID rekordu do usunięcia:</label>
      <input type="text" id="record_id" name="record_id" required>

      <button type="submit">Usuń autora z bazy danych</button>

      <label for="usuwanie">Potwierdź usunęcie:</label>
      <input type="checkbox" id="usuwanie" name="usuwanie" required>
   </form>
</div>

<h3>Aktualizacja</h3>
<div>
   <form method="POST" action="{{ route('updateAuthor') }}">
      @csrf
      @method('PUT')

      <label for="update_id">ID autora:</label>
      <input type="number" id="update_id" name="update_id" required>

      <label for="field">Numer pola do zaktualizowania:</label>
      <input type="number" id="field" name="field" required>

      <label for="update">Nowa zmienna:</label>
      <input type="text" id="update" name="update" required>

      <button type="submit">Aktualizuj autora</button>
   </form>
</div>


@endsection
