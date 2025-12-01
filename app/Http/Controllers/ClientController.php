<?php

namespace App\Http\Controllers;

use App\Services\ConferenceService;

class ClientController extends Controller
{
    public function index(ConferenceService $conferences)
    {
        $items = $conferences->all();
        return view('client.conferences.index', compact('items'));
    }

    public function show(ConferenceService $conferences, int $id)
    {
        $conf = $conferences->find($id);
        abort_unless($conf, 404);
        return view('client.conferences.show', compact('conf'));
    }

    public function register(ConferenceService $conferences, int $id)
    {
        $currentUserId = session('current_user_id');
        $conf = $conferences->register($id, (int)$currentUserId);
        abort_unless($conf, 404);

        return redirect()
            ->route('client.conferences.show', $id)
            ->with('status', __('messages.conferences.registered_success'));
    }
}
