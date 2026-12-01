<?php

namespace App\Controllers;

use App\DB;
use App\Models\Post;
use APP\Models\User;

class PublicController
{
    public function index()
    {
        
        $title = 'World';
        $posts = Post::where('category', 'world');
        dump($posts);
        view('index', compact('title', 'posts'));
    }

    public function us()
    {
        $title = 'U.S';
        $posts = Post::where('category', 'us');
        view('us', compact('title', 'posts'));
    }

    public function tech()
    {
        $title = 'Technology';
        $posts = Post::where('category', 'tech');
        view('tech', compact('title', 'posts'));
    }
    public function test() {
        $db = new DB();
    }

    public function form() {
        
        view('form');
    }

    public function answer(){
        dump($_GET, $_POST);
    }
}