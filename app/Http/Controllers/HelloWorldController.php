<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class HelloWorldController extends Controller
{
    public function index()
    {
        $name = DB::table('names')
            ->where('id', 1)
            ->value('name');

        return view('hello-world', ['name' => $name]);
    }
}