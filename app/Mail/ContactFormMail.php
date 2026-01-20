<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $contactData;

    public function __construct($contactData)
    {
        // Vérifier si 'message' existe et le renommer en 'user_message' si nécessaire
        if (isset($contactData['message']) && !isset($contactData['user_message'])) {
            $contactData['user_message'] = $contactData['message'];
            unset($contactData['message']);
        }
        
        $this->contactData = $contactData;
    }

    public function build()
    {
        // S'assurer que tous les champs existent ou définir des valeurs par défaut
        $data = [
            'firstname' => $this->contactData['firstname'] ?? '',
            'lastname' => $this->contactData['lastname'] ?? '',
            'email' => $this->contactData['email'] ?? '',
            'phone' => $this->contactData['phone'] ?? '',
            'address' => $this->contactData['address'] ?? '',
            'city' => $this->contactData['city'] ?? '',
            'postal_code' => $this->contactData['postal_code'] ?? '',
            'service' => $this->contactData['service'] ?? '',
            'user_message' => $this->contactData['user_message'] ?? '(Aucun message)'
        ];

        return $this->subject('Nouvelle demande de contact - Entreprise Duval')
                    ->view('emails.contact')
                    ->with($data);
    }
} 