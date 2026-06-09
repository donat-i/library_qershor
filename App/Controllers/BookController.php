<?php

namespace App\Controllers;

use App\Helper\Session;
use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use \Core\View;
use \Core\Controller;


class BookController extends Controller
{
    public function __construct()
    {
        $sesssion = Session::getInstance();
        $isSignedIn = $sesssion->isSignedIn();
        if (!$isSignedIn){
            header('Location: /login');
        }
    }

    public function index()
    {
        $books = Book::orderBy('id','desc')
            ->with('category')
            ->with('authors')
            ->get();

        View::renderTemplate('Books/index.html', ['books' => $books]);
    }

    public function show()
    {

    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $authors = Author::orderBy('first_name')->orderBy('last_name')->get();

        View::renderTemplate('Books/create.html', [
                'categories' => $categories,
                'authors' => $authors
        ]);
    }

    public function store()
    {
        $book = Book::create($_POST);
        $book->authors()->attach($_POST['authors']);

        header('Location: /books');
    }

    public function edit()
    {
        $book = Book::with('category')
            ->with('authors')
            ->findOrFail($_GET['id']);

        $categories = Category::orderBy('name')->get();
        $authors = Author::orderBy('first_name')->orderBy('last_name')->get();

        View::renderTemplate('Books/edit.html',[
            'book' => $book,
            'categories' => $categories,
            'authors' => $authors
        ]);
    }

    public function update()
    {
        $book = Book::findOrFail($_POST['id']);
        $book->update($_POST);

        $book->authors()->sync($_POST['authors']);

        header('Location: /books');
    }

    public function destroy ()
    {
        $book = Book::findOrFail($_GET['id']);
        $book->authors()->detach();
        $book->delete();

        header('Location: /books');
    }
}
