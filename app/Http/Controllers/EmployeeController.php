<?php

namespace App\Http\Controllers;

use App\Services\ConferenceService;
use App\Services\UserService;

class EmployeeController extends Controller
{
    public function index(ConferenceService $conferences)
    {
        $items = $conferences->all();
        return view('employee.conferences.index', compact('items'));
    }

    public function show(ConferenceService $conferences, UserService $users, int $id)
    {
        $conf = $conferences->find($id);
        abort_unless($conf, 404);

        $registered = [];
        foreach ($conf['registered_user_ids'] as $uid) {
            $u = $users->find($uid);
            if ($u) {
                $registered[] = $u;
            }
        }

        return view('employee.conferences.show', compact('conf', 'registered'));
    }
}
