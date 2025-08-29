<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Services\DatabaseManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ContactController extends Controller
{
    protected $db;

    public function __construct(DatabaseManager $db)
    {
        $this->db = $db;
    }

    public function index(Request $request)
    {
        $q = $request->query('q');
        if ($q) {
            $contacts = Contact::where('name', 'LIKE', "%{$q}%")
                ->orderBy('id', 'desc')->paginate(10)->withQueryString();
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

        $this->db->insert('contacts', array_merge($validated, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));

        return redirect()->route('contacts.index')->with('success', 'Contact created.');
    }

    public function show($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.show', compact('contact'));
    }

    public function edit($id)
    {
        $contact = Contact::findOrFail($id);
        return view('contacts.edit', compact('contact'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number_1' => 'required|string|max:50',
            'phone_number_2' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
            'notes' => 'nullable|string',
        ]);

        $this->db->update('contacts', $id, array_merge($validated, [
            'updated_at' => now(),
        ]));

        return redirect()->route('contacts.index')->with('success', 'Contact updated.');
    }

    public function destroy($id)
    {
        $this->db->delete('contacts', $id);
        return redirect()->route('contacts.index')->with('success', 'Contact deleted.');
    }

    public function export()
    {
        $filename = 'contacts.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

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

        return new StreamedResponse($callback, 200, $headers);
    }
}