<?php
namespace App\Http\Controllers;

class LibraryController extends Controller
{
    public function index()
    {
        $books = [
            "C++ Programming",
            "Database Management System",
            "Web Technology",
            "Python Programming"
        ];

        return view('library', compact('books'));
    }
}
