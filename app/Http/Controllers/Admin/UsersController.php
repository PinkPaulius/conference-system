<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\UserService;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    public function index(UserService $users)
    {
        $items = $users->all();
        return view('admin.users.index', compact('items'));
    }

    public function edit(UserService $users, int $id)
    {
        $user = $users->find($id);
        abort_unless($user, 404);
        return view('admin.users.edit', compact('user'));
    }

    public function update(UserService $users, Request $request, int $id)
    {
        // Server-side validation (required fields)
        $data = $request->validate([
            'first_name' => ['required', 'string'],
            'last_name'  => ['required', 'string'],
            'email'      => ['required', 'email'],
        ]);

        $updated = $users->update($id, $data);
        abort_unless($updated, 404);

        return redirect()
            ->route('admin.users.index')
            ->with('status', __('messages.users.updated'));
    }
}
