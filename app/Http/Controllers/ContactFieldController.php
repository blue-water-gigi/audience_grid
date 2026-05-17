<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactFieldController extends Controller
{
    public function show(Contact $contact): View
    {
        return view('contacts.fields.show', [
            'contact' => $contact,
            'fields' => $contact->fields
        ]);
    }

    public function update(Contact $contact)
    {

    }
}
