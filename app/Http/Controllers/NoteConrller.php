<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Note;

class NoteConrller extends Controller
{
    //
    public function index(){
        $notes = Note::all();
        //$notes = Note::where('done', '==', '0')->get();
        return view('note.index',['notes' => $notes]);
    }
    public function create()
    {
        return view('note.create');
        /*$note = new Note;
        $note-> title = "Titulo 6";
        $note-> description = "nota 6";
        $note-> done = 0;
        $note-> author = "Gerber";
        $note-> save();*/

        /*Note::create([
            "title" => "titule6",
            "description" =>"description 6",
            "done" => 0,
            "author" => "Gerber"
        ]);*/

        //return redirect()->route('notes.index');
    }

    public function store(Request $request){
        Note::create([
            "title" => $request->title,
            "description" => $request->descriptio,
            "done" => $request->done,
            "author" => $request->Author
        ]);
        return redirect()->route('notes.index');
    }
}
