@extends('layout')

@section('content')

<h1>créer un article</h1>
<form method="POST" action="{{ route('blogs.store')}}">
    @csrf
    <input type="text" name="title" class="form-control mb-2" placeholder="titre">
    <textarea name="content" class="form-control mb-2" placeholder="contenu"></textarea>
    <button class="btn  btn-success">créer</button>
</form>
@endsection