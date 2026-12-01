<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('hello world funciona corretamente', function () {

    DB::table('names')->insert([
        'id' => 1,
        'name' => 'Hello World!',
    ]);

    $this->get('/hello-world')
        ->assertStatus(200)
        ->assertSee('Hello World!');
});