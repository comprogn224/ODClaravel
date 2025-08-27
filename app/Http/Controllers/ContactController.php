<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validation des champs
        $request->validate([
            'nom_complet' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        // Enregistrement du contact
        Contact::create($request->all());

        // Redirection ou réponse JSON
        return response()->json(['success' => 'Message envoyé avec succès !']);
    }
}
