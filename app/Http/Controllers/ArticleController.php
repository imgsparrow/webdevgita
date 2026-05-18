<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ArticleController extends Controller
{
        function list()
    {
        return 'Daftar Artikel';
    }

        function create()
    {
        return 'ini halaman Create';
    }
}
