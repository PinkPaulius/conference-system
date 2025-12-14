<?php

namespace App\Http\Controllers;

use App\Models\Conference;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ClientController extends Controller
{
    public function index()
    {
        $items = Conference::orderBy('date', 'asc')->orderBy('time', 'asc')->get();
        return view('client.conferences.index', compact('items'));
    }

    public function show($id)
    {
        $conf = Conference::findOrFail($id);
        return view('client.conferences.show', compact('conf'));
    }

    public function register(Request $request, $id)
    {
        $conference = Conference::findOrFail($id);

        // Use the authenticated user
        $user = Auth::user();

        // Check if already registered
        if (!$conference->users()->where('user_id', $user->id)->exists()) {
            $conference->users()->attach($user->id);
        }

        return redirect()
            ->route('client.conferences.show', $id)
            ->with('status', __('messages.conferences.registered_success'));
    }
}
