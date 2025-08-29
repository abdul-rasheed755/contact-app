<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;


class ContactController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        if ($q) {
            $contacts = Contact::where('name', 'LIKE', "%{$q}%")
                ->orderBy('id', 'desc')
                ->paginate(10)
                ->withQueryString();
        } else {
            $contacts = Contact::orderBy('id', 'desc')->paginate(10);
        }

        return view('contacts.index', compact('contacts', 'q'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number_1' => 'required|string|max:50',
            'phone_number_2' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string',
        ]);

        Contact::create($validated);

        return redirect()->route('contacts.index')->with('success', 'Contact created.');
    }

    // route model binding
    public function show(Contact $contact)
    {
        return view('contacts.show', compact('contact'));
    }

    public function edit(Contact $contact)
    {
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, Contact $contact)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number_1' => 'required|string|max:50',
            'phone_number_2' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string',
        ]);

        $contact->update($validated);

        return redirect()->route('contacts.index')->with('success', 'Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success', 'Contact deleted.');
    }

    public function export()
    {
        $filename = 'contacts.csv';

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Phone 1', 'Phone 2', 'Email', 'Notes']);
            Contact::chunk(100, function ($contacts) use ($handle) {
                foreach ($contacts as $c) {
                    fputcsv($handle, [$c->id, $c->name, $c->phone_number_1, $c->phone_number_2, $c->email, $c->notes]);
                }
            });
            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }
}