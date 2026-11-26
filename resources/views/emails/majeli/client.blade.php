{{-- Accusé de réception client — formulaire majeliconnect.com.
     Toutes les valeurs saisies sont échappées par {{ }} (jamais {!! !!} sur une saisie). --}}
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>
<body style="margin:0; padding:16px; background:#f4f1e6;">
<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #283618; line-height: 1.6; border: 1px solid #606C38; border-radius: 12px; overflow: hidden;">
  <div style="background-color: #283618; color: #FEFAE0; padding: 24px; text-align: center;">
    <h1 style="margin: 0; font-size: 24px;">Majeli Connect</h1>
    <p style="margin: 6px 0 0 0; font-size: 13px; color: #BC6C25; font-weight: bold;">Solutions technologiques &amp; agence digitale à Dakar</p>
  </div>
  <div style="padding: 24px; background-color: #FEFAE0;">
    <p style="font-size: 16px; font-weight: bold;">Bonjour {{ $d['full_name'] }},</p>
    <p>Merci d'avoir contacté <strong>Majeli Connect</strong>. Votre demande a bien été reçue par notre équipe.</p>

    <div style="background-color: #FFFFFF; padding: 16px; border-radius: 8px; border: 1px solid #606C38; margin: 20px 0;">
      <h3 style="margin-top: 0; color: #283618; font-size: 14px; text-transform: uppercase;">Récapitulatif de votre demande</h3>
      <p style="margin: 4px 0; font-size: 13px;"><strong>Type :</strong> {{ ucfirst($d['request_type']) }}</p>
      <p style="margin: 4px 0; font-size: 13px;"><strong>Prestation ciblée :</strong> {{ $d['selected_plan'] ?? null ?: 'Non spécifiée' }}</p>
      <p style="margin: 4px 0; font-size: 13px;"><strong>Budget indicatif :</strong> {{ $d['budget_range'] ?? null ?: 'À définir' }}</p>
      <p style="margin: 4px 0; font-size: 13px;"><strong>Votre message :</strong><br><em>{!! nl2br(e($d['message'])) !!}</em></p>
    </div>

    <div style="background-color: #283618; color: #FEFAE0; padding: 14px; border-radius: 8px; text-align: center; margin-bottom: 20px;">
      <p style="margin: 0; font-size: 14px;"><strong>Notre engagement :</strong> nous étudions votre demande et revenons vers vous sous <strong>2 heures ouvrées</strong>.</p>
    </div>

    <p style="font-size: 13px;">Une urgence ? Contactez-nous directement :</p>
    <p style="font-size: 13px; margin-top: 4px;">
      📞 Téléphone : <strong>{{ config('majeli.phone') }}</strong><br>
      💬 WhatsApp : <a href="https://wa.me/{{ config('majeli.whatsapp_number') }}" style="color: #BC6C25; font-weight: bold;">ouvrir la discussion</a><br>
      📍 {{ config('majeli.address') }}
    </p>
  </div>
  <div style="background-color: #606C38; color: #FEFAE0; padding: 12px; text-align: center; font-size: 12px;">
    © {{ date('Y') }} Majeli Connect · <a href="{{ config('majeli.website') }}" style="color:#FEFAE0;">majeliconnect.com</a>
  </div>
</div>
</body>
</html>
