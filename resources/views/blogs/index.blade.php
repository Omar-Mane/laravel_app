@extends('layout')

@section('content')
    <h1>Liste des articles de blogs</h1>
    <a href="{{ route('blogs.create')}}" class="btn btn-primary">créer un article</a>

    @foreach($blogs as $blog)
        <div class="mb-3">
            <h3> <a href="{{ route('blogs.show', $blog)}}"> {{ $blog->title }}</a></h3>
            <p>{{ Str::limit($blog->content,100) }}</p>
        </div>
    @endforeach

    {{$blogs->links() }}
@endsection