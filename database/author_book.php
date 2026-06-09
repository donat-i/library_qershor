<?php
require "../vendor/autoload.php";
require "../Bootstrap.php";

use Illuminate\Database\Capsule\Manager as Capsule;

Capsule::schema()->create('author_book', function ($table) {
    $table->bigInteger('author_id');
    $table->bigInteger('book_id');
});