@extends('layout')

@section('content')
<h1>{{ $blog->title }}</h1>
<p>{{ $blog->content }}</p>
<a href="{{ route('blogs.edit', $blog)}}" class="btn btn-warning">modifier</a>
<form action="{{ route('blogs.destroy', $blog) }}" method="POST" style="display:inline-block">
    @csrf
    @method('delete')
    
    <button type="subnmit" class="btn btn-danger">supprimer</button>
    
</form>
<br><br>
<a href="{{ route('blogs.index', $blog)}}">retour</a>
@endsection