<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index()
    {
        $items = User::with('roles')->get();
        return view('admin.users.index', compact('items'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:255'],
            'last_name'  => ['required', 'string', 'max:255'],
            'email'      => ['required', 'email', 'unique:users,email,' . $id],
        ]);

        $user = User::findOrFail($id);
        $user->update($data);

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('messages.users.updated'));
    }
}
