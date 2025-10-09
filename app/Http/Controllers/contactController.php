<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\contact;

class contactController extends Controller
{
    //
    public function index(){
        return view('contact');
    }

    public function send(Request $request)
    {
        // Validation du formulaire
        $validated = $request->validate([
            'nom' => 'required|string|max:100',
            'email' => 'required|email',
            'message' => 'required|string|max:1000',
        ]);
 

        // sauvegarde dans la base de données
        contact::create($validated);
 
 
        // Redirection avec message de succès
        return redirect()->route('contact')->with('success', 'Votre message a été envoyé avec succès !');
    }

    public function liste()
    {
        $contacts = contact::all(); // Récupère tous les messages de contact depuis la base de données
        return view('listContact', compact('contacts')); // Passe les messages à la vue
    }
}


