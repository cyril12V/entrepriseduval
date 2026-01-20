<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Validation des données
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'service' => 'nullable|string|max:255',
            'message' => 'required|string',
            'recipients' => 'required|array'
        ]);

        if (isset($validated['message'])) {
            $validated['user_message'] = $validated['message'];
            unset($validated['message']);
        }

        try {
            // Envoi des emails à tous les destinataires
            foreach ($validated['recipients'] as $recipient) {
                \Log::info('Envoi du mail à : ' . $recipient); // log destinataire
                Mail::to($recipient)->send(new ContactFormMail($validated));
            }

            return response()->json(['message' => 'Message envoyé avec succès'], 200);
        } catch (\Exception $e) {
            \Log::error('Erreur envoi mail : ' . $e->getMessage()); // log erreur
            return response()->json([
                'message' => 'Erreur lors de l\'envoi du message',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 