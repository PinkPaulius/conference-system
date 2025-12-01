<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $studentName = 'Paulius Pinkevičius';
        $studentGroup = 'PIT-22-I-NT';

        return view('home', compact('studentName', 'studentGroup'));
    }
}
