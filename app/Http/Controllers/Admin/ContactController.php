<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $r)
    {
        $items = Contact::query()->latest()->get();

        return view('admin.contacts.index', compact('items'));
    }

    public function show(Contact $contact)
    {
        if ($contact->statut === 'non_lu') {
            $contact->update(['statut' => 'lu']);
        }

return view('admin.contacts.show', ['item' => $contact]);
    }

    public function toggle(Contact $contact)
    {
        $contact->update(['statut' => $contact->statut === 'lu' ? 'non_lu' : 'lu']);

        return back()->with('success', 'Statut modifié.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')->with('success','Message supprimé.');
    }
}
