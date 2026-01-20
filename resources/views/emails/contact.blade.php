<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nouvelle demande de contact</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #1a365d;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .content {
            background-color: #f8fafc;
            padding: 20px;
            border: 1px solid #e2e8f0;
            border-radius: 0 0 5px 5px;
        }
        .info-block {
            margin-bottom: 15px;
        }
        .label {
            font-weight: bold;
            color: #4a5568;
        }
        .message {
            background-color: white;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            margin-top: 20px;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #718096;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Nouvelle demande de contact</h1>
    </div>
    
    <div class="content">
        <p>Une nouvelle demande de contact a été reçue sur le site Entreprise Duval.</p>
        
        <div class="info-block">
            <p><span class="label">Nom :</span> {{ $firstname }} {{ $lastname }}</p>
            <p><span class="label">Email :</span> {{ $email }}</p>
            <p><span class="label">Téléphone :</span> {{ $phone }}</p>
            @if($address)
                <p><span class="label">Adresse :</span> {{ $address }}</p>
            @endif
            @if($city || $postal_code)
                <p><span class="label">Ville :</span> {{ $city }} {{ $postal_code }}</p>
            @endif
            @if($service)
                <p><span class="label">Service demandé :</span> {{ $service }}</p>
            @endif
        </div>
        
        <div class="message">
            <p><span class="label">Message :</span></p>
            <p>{{ $user_message }}</p>
        </div>
    </div>
    
    <div class="footer">
        <p>Cet email a été envoyé automatiquement depuis le formulaire de contact du site Entreprise Duval.</p>
        <p>© {{ date('Y') }} Entreprise Duval. Tous droits réservés.</p>
    </div>
</body>
</html> 