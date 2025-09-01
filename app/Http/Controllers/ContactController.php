<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();
        if ($request->has('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }
        $contacts = $query->paginate(10);
        return view('contacts.index', compact('contacts'));
    }

    public function create()
    {
        return view('contacts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone_number_1' => 'required',
            'email' => 'nullable|email',
        ]);

        Contact::create($request->all());
        return redirect()->route('contacts.index')->with('success','Contact added.');
    }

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
        $request->validate([
            'name' => 'required',
            'phone_number_1' => 'required',
            'email' => 'nullable|email',
        ]);

        $contact->update($request->all());
        return redirect()->route('contacts.index')->with('success','Contact updated.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contacts.index')->with('success','Contact deleted.');
    }

    public function export()
    {
        $contacts = Contact::all();
        $csvFileName = "contacts.csv";
        $handle = fopen($csvFileName, 'w+');
        fputcsv($handle, ['ID', 'Name', 'Phone 1', 'Phone 2', 'Email', 'Notes']);
        foreach ($contacts as $c) {
            fputcsv($handle, [$c->id, $c->name, $c->phone_number_1, $c->phone_number_2, $c->email, $c->notes]);
        }
        fclose($handle);

        return response()->download($csvFileName)->deleteFileAfterSend(true);
    }
}