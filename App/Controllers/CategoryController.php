<?php

namespace App\Controllers;

use App\Helper\Session;
use App\Models\Category;
use \Core\View;
use \Core\Controller;

class CategoryController extends Controller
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
        $categories = Category::orderBy('name')->get();


        View::renderTemplate('Categories/index.html',[
            'categories' => $categories,
        ]);
    }

    public function create()
    {
        View::renderTemplate('Categories/create.html');
    }

    public function store()
    {
        $category = new Category();
        $category->name = $_POST['name'];
        $category->save();

        header('Location: /categories');
    }

    public function edit()
    {
        $category = Category::findOrFail($_GET['id']);

        View::renderTemplate('Categories/edit.html',[
            'category' => $category,
        ]);
    }

    public function update()
    {
        $category = Category::findOrFail($_POST['id']);
        $category->name = $_POST['name'];
        $category->save();

        header('Location: /categories');
    }

    public function destroy ()
    {
        $category = Category::findOrFail($_GET['id']);
        $category->delete();

        header('Location: /categories');
    }
}
