<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactGroupRequest;
use App\Models\ContactGroup;

class ContactGroupController extends Controller
{
    public function index()
    {
        $groups = auth()->user()->contactGroups()->withCount('contacts')->get();

        return view('contact-groups.index', compact('groups'));
    }

    public function create()
    {
        return view('contact-groups.create');
    }

    public function store(StoreContactGroupRequest $request)
    {
        auth()->user()->contactGroups()->create($request->validated());

        return redirect()->route('contact-groups.index')->with('success', 'Grup berhasil dibuat');
    }

    public function edit(ContactGroup $contactGroup)
    {
        $this->authorizeOwnership($contactGroup);

        return view('contact-groups.edit', compact('contactGroup'));
    }

    public function update(StoreContactGroupRequest $request, ContactGroup $contactGroup)
    {
        $this->authorizeOwnership($contactGroup);

        $contactGroup->update($request->validated());

        return redirect()->route('contact-groups.index')->with('success', 'Grup berhasil diupdate');
    }

    public function destroy(ContactGroup $contactGroup)
    {
        $this->authorizeOwnership($contactGroup);

        $contactGroup->delete();

        return redirect()->route('contact-groups.index')->with('success', 'Grup berhasil dihapus');
    }

    private function authorizeOwnership(ContactGroup $contactGroup): void
    {
        abort_if($contactGroup->user_id !== auth()->id(), 403);
    }
}
