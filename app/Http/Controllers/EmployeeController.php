<?php

namespace App\Http\Controllers;

use App\Models\Conference;

class EmployeeController extends Controller
{
    public function index()
    {
        $items = Conference::orderBy('date', 'asc')->orderBy('time', 'asc')->get();
        return view('employee.conferences.index', compact('items'));
    }

    public function show($id)
    {
        $conf = Conference::with('users')->findOrFail($id);
        $registered = $conf->users;

        return view('employee.conferences.show', compact('conf', 'registered'));
    }
}
