<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Services\ConferenceService;

class ConferencesController extends Controller
{
    public function index(ConferenceService $conferences)
    {
        $items = $conferences->all();
        return view('admin.conferences.index', compact('items'));
    }

    public function create()
    {
        $conference = [
            'title' => '',
            'description' => '',
            'speakers' => '',
            'date' => '',
            'time' => '',
            'address' => '',
        ];
        return view('admin.conferences.create', compact('conference'));
    }

    public function store(ConferenceRequest $request, ConferenceService $conferences)
    {
        $data = $request->validated();
        $conferences->create($data);

        return redirect()
            ->route('admin.conferences.index')
            ->with('status', __('messages.conferences.created_success'));
    }

    /**
     * @param ConferenceService $conferences
     * @param int $id
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function edit(ConferenceService $conferences, int $id)
    {
        $conference = $conferences->find($id);
        abort_unless($conference, 404);
        return view('admin.conferences.edit', compact('conference'));
    }

    public function update(ConferenceRequest $request, ConferenceService $conferences, int $id)
    {
        $data = $request->validated();
        $updated = $conferences->update($id, $data);
        abort_unless($updated, 404);

        return redirect()
            ->route('admin.conferences.index')
            ->with('status', __('messages.conferences.updated_success'));
    }

    public function destroy(ConferenceService $conferences, int $id)
    {
        $ok = $conferences->delete($id);
        if (!$ok) {
            return redirect()
                ->route('admin.conferences.index')
                ->with('error', __('messages.conferences.cannot_delete_past'));
        }
        return redirect()
            ->route('admin.conferences.index')
            ->with('status', __('messages.conferences.deleted_success'));
    }
}
