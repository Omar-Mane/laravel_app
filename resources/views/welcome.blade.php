<h1>je suis un teste pour le cours de laravel</h1>
<a href="/contact">page contact</a>
<h1>Nos articles</h1>

<ul>
    @foreach($articles as $article)
        <li>{{$article['title']}}</li>
    @endforeach
</ul>
<ul>
    @foreach($articles as $article)
        <li>{{$article['content']}}</li>
    @endforeach
</ul>
<h1>inssrtion d'image</h1>
<img src="img/alcaraz-australian-open-2024-wednesday-qf.jpg" alt="une image" width= "200" height="200">