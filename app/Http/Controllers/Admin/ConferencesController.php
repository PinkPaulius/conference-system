<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConferenceRequest;
use App\Models\Conference;

class ConferencesController extends Controller
{
    public function index()
    {
        $items = Conference::orderBy('date', 'asc')->orderBy('time', 'asc')->get();
        return view('admin.conferences.index', compact('items'));
    }

    public function create()
    {
        return view('admin.conferences.create');
    }

    public function store(ConferenceRequest $request)
    {
        Conference::create($request->validated());

        return redirect()
            ->route('admin.conferences.index')
            ->with('status', __('messages.conferences.created_success'));
    }

    public function edit($id)
    {
        $conference = Conference::findOrFail($id);
        return view('admin.conferences.edit', compact('conference'));
    }

    public function update(ConferenceRequest $request, $id)
    {
        $conference = Conference::findOrFail($id);
        $conference->update($request->validated());

        return redirect()
            ->route('admin.conferences.index')
            ->with('status', __('messages.conferences.updated_success'));
    }

    public function destroy($id)
    {
        $conference = Conference::findOrFail($id);

        if ($conference->isPast()) {
            return redirect()
                ->route('admin.conferences.index')
                ->with('error', __('messages.conferences.cannot_delete_past'));
        }

        $conference->delete();

        return redirect()
            ->route('admin.conferences.index')
            ->with('status', __('messages.conferences.deleted_success'));
    }
}
