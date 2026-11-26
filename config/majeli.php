<?php

/*
|--------------------------------------------------------------------------
| Formulaire de contact du site Majeli Connect (majeliconnect.com)
|--------------------------------------------------------------------------
| Cette API héberge aussi l'envoi des emails du formulaire de Majeli Connect.
| Ces réglages sont SÉPARÉS de ceux d'AMEG : expéditeur, boîte de réception
| et compte SMTP propres à Majeli Connect (voir le mailer "majeli" dans
| config/mail.php). Rien ici ne modifie les emails d'AMEG International.
*/

return [
    // Clé secrète partagée avec le serveur Next.js de majeliconnect.com
    // (en-tête X-Majeli-Key). Sans clé configurée, la route reste fermée.
    'api_key' => env('MAJELI_API_KEY'),

    // Boîte qui reçoit les alertes « nouveau prospect »
    'admin_email' => env('MAJELI_ADMIN_EMAIL', 'contact@majeliconnect.com'),
    'admin_name' => env('MAJELI_ADMIN_NAME', 'Majeli Connect'),

    // Expéditeur : doit être la boîte du compte SMTP MAJELI_MAIL_USERNAME
    'from_address' => env('MAJELI_MAIL_FROM_ADDRESS', env('MAJELI_MAIL_USERNAME', 'contact@majeliconnect.com')),
    'from_name' => env('MAJELI_MAIL_FROM_NAME', 'Majeli Connect'),

    // Coordonnées affichées dans l'email de confirmation envoyé au client
    'phone' => env('MAJELI_PHONE', '+221 78 264 34 38'),
    'whatsapp_number' => env('MAJELI_WHATSAPP', '221782643438'),
    'address' => env('MAJELI_ADDRESS', 'Liberté 5, Dakar, Sénégal'),
    'website' => env('MAJELI_WEBSITE', 'https://majeliconnect.com'),
];
