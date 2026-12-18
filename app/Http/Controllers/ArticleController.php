<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(){//index pour tout affiché//
         $articles =[
        [
            'id'=>1,
            'title' => 'mon premier articles',
            'content' => 'le contenu de mon premier article'
        ],
        [
            'id'=>2,
            'title' => 'mon deuxieme articles',
            'content' => 'le contenu de mon premier article'

        ],
        [
            'id'=>3,
            'title'=> 'mon troisieme articles',
            'content'=> 'le contenu de mon troisieme article'
        ]
    ];
    
        return view('articles.index', ['articles' => $articles]);
    }

    public function show($id){//show pur lister//  
     $articles =[
        1=>['title' => 'mon premier articles','content' => 'le contenu de mon premier article'],
        2=>['title' => 'mon deuxieme articles','content' => 'le contenu de mon premier article'],
        3=>['title'=> 'mon troisieme articles', 'content'=> 'le contenu de mon troisieme article']
     ];
    [
        'articles' => $articles
    ];
        $article = $articles[$id] ?? null;
        if(!$article){
            abort(404);
        }
    
        return view('articles.show', ['article' => $article]);
    }
    
}
