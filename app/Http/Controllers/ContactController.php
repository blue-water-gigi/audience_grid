<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $contacts = Contact::all();
        return view('contacts.index',[
            'contacts' => $contacts
        ]);
    }

    /**
     * Store a newly created resource in storage.
     * @throws \JsonException
     */
    public function store(Request $request): JsonResponse
    {
        //log incoming data
        Log::info('Receive AudienceGrid', [
            'payload' => json_encode(
                $request->all(),
                JSON_THROW_ON_ERROR
                | JSON_PRETTY_PRINT
                | JSON_UNESCAPED_UNICODE
            )
        ]);

        $data = $request->validate([
            'event' => ['required', 'string'],
            'properties' => ['required', 'array'],
            'user' => ['required', 'array'],
            'user.id' => ['required', 'string'],
            'user.email' => ['required', 'email'],
            'user.region' => ['required', 'string', 'size:2'],
        ]);

        $contact = Contact::updateOrCreate(
            ['email' => $data['user']['email']],
            ['region' => $data['user']['region']]
        );

        foreach ($data['properties'] as $key => $value) {
            $contact->fields()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return response()->json([
            'message' => 'Successfully saved contact and fields.',
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Contact $contact)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Contact $contact)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Contact $contact)
    {
        //
    }
}
