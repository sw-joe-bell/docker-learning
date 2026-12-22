<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('books', ['books' => DB::table('books')->get()]);
});

Route::post('/books', function (Request $request) {
    DB::table('books')->insert($request->validate([
        'title' => ['required', 'string', 'max:255'],
        'author' => ['required', 'string', 'max:255'],
    ]));

    return redirect('/');
});
