<?php

use App\Http\Controllers\NoteConrller;
use Illuminate\Support\Facades\Route;

route::get('/note', [NoteConrller::class, 'index'])->name('notes.index');
Route::get('/note/create',[NoteConrller::class, 'create'])->name('notes.create');
route::post('/note/store',[NoteConrller::class, 'store'])->name('notes.store');