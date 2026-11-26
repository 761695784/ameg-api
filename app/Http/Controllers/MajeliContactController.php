<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMajeliContactRequest;
use App\Mail\MajeliContactAdminNotification;
use App\Mail\MajeliContactClientAcknowledgment;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * POST /api/majeli/contact
 *
 * Reçoit une demande du formulaire de majeliconnect.com (appel serveur à
 * serveur depuis Next.js) et envoie deux emails avec le compte SMTP de
 * Majeli Connect :
 *   1. l'alerte « nouveau prospect » à l'équipe Majeli (obligatoire) ;
 *   2. l'accusé de réception au client (best effort).
 *
 * Rien n'est enregistré en base AMEG : les données de Majeli ne se mélangent
 * pas avec celles d'AMEG International.
 */
class MajeliContactController extends Controller
{
    public function store(StoreMajeliContactRequest $request): JsonResponse
    {
        $data = $request->validated();

        // 1. Alerte à l'équipe Majeli : si elle échoue, la demande est perdue,
        //    donc on renvoie une erreur et le site propose WhatsApp au visiteur.
        try {
            Mail::mailer('majeli')
                ->to(config('majeli.admin_email'), config('majeli.admin_name'))
                ->send(new MajeliContactAdminNotification($data));
        } catch (Throwable $e) {
            Log::error('Majeli contact : échec de l\'alerte équipe', [
                'error' => $e->getMessage(),
                'email_prospect' => $data['email'],
            ]);

            return response()->json([
                'message' => 'L\'envoi de la demande a échoué.',
            ], 502);
        }

        // 2. Accusé de réception au client : un échec ne bloque pas la demande,
        //    l'équipe l'a déjà reçue.
        $acknowledged = true;
        try {
            Mail::mailer('majeli')
                ->to($data['email'], $data['full_name'])
                ->send(new MajeliContactClientAcknowledgment($data));
        } catch (Throwable $e) {
            $acknowledged = false;
            Log::warning('Majeli contact : échec de l\'accusé de réception client', [
                'error' => $e->getMessage(),
            ]);
        }

        return response()->json([
            'success' => true,
            'acknowledgment_sent' => $acknowledged,
        ], 201);
    }
}
