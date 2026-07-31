<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = auth()->user()->contacts()->with('group')->latest()->paginate(20);

        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        $groups = auth()->user()->contactGroups;

        return view('contacts.create', compact('groups'));
    }

    public function store(StoreContactRequest $request)
    {
        $this->authorizeGroupOwnership($request->validated('contact_group_id'));

        auth()->user()->contacts()->create($request->validated());

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil ditambahkan');
    }

    public function edit(Contact $contact)
    {
        $this->authorizeOwnership($contact);

        $groups = auth()->user()->contactGroups;

        return view('contacts.edit', compact('contact', 'groups'));
    }

    public function update(StoreContactRequest $request, Contact $contact)
    {
        $this->authorizeOwnership($contact);
        $this->authorizeGroupOwnership($request->validated('contact_group_id'));

        $contact->update($request->validated());

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil diupdate');
    }

    public function destroy(Contact $contact)
    {
        $this->authorizeOwnership($contact);

        $contact->delete();

        return redirect()->route('contacts.index')->with('success', 'Kontak berhasil dihapus');
    }

    private function authorizeOwnership(Contact $contact): void
    {
        abort_if($contact->user_id !== auth()->id(), 403);
    }

    private function authorizeGroupOwnership(?int $groupId): void
    {
        if ($groupId === null) return;

        abort_if(
            !auth()->user()->contactGroups()->where('id', $groupId)->exists(),
            403
        );
    }
}
