<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nom' => ['required', 'string', 'max:150'], 'email' => ['required', 'email', 'max:180'],
            'telephone' => ['nullable', 'string', 'max:30'], 'sujet' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        Contact::create($data);
        return response()->json(['message' => 'Merci. Votre message a bien été transmis à notre atelier.'], 201);
    }
}
