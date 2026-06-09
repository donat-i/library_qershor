<?php

namespace App\Controllers;

use App\Helper\Session;
use App\Models\Author;
use \Core\View;
use \Core\Controller;

/**
 * Home controller
 */
class AuthorController extends Controller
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
        $authors = Author::orderBy('id','desc')->get();

        View::renderTemplate("Authors/index.html",['authors' => $authors]);

    }

    public function show()
    {

    }

    public function create()
    {
        View::renderTemplate("Authors/create.html");
    }

    public function store()
    {
//        $author = new Author();
//        $author->first_name = $_POST['first_name'];
//        $author->last_name = $_POST['last_name'];
//        $author->country = $_POST['country'];
//        $author->save();

        Author::create($_POST);

        header('Location: /authors');
    }

    public function edit()
    {
        $author = Author::findOrFail($_GET['id']);

        View::renderTemplate("Authors/edit.html", ['author' => $author]);
    }

    public function update()
    {
        $author = Author::findOrFail($_POST['id']);

        $author->update($_POST);
//        $author->first_name = $_POST['first_name'];
//        $author->last_name = $_POST['last_name'];
//        $author->country = $_POST['country'];
//        $author->save();

        header('Location: /authors');
    }

    public function destroy ()
    {
        $author = Author::findOrFail($_GET['id']);
        $author->delete();

        header('Location: /authors');
    }
}
