{{-- Alerte équipe — nouveau prospect depuis majeliconnect.com.
     Toutes les valeurs saisies sont échappées par {{ }} (jamais {!! !!} sur une saisie). --}}
<!DOCTYPE html>
<html lang="fr">
<head><meta charset="utf-8"></head>
<body style="font-family: Arial, sans-serif; color: #283618; line-height: 1.5;">
  <h2 style="margin-top:0;">Nouvelle demande reçue sur majeliconnect.com</h2>
  <ul>
    <li><strong>Nom complet :</strong> {{ $d['full_name'] }}</li>
    <li><strong>Entreprise :</strong> {{ $d['company'] ?? null ?: 'Particulier / non renseignée' }}</li>
    <li><strong>Email :</strong> <a href="mailto:{{ $d['email'] }}">{{ $d['email'] }}</a></li>
    <li><strong>Téléphone :</strong> <a href="tel:{{ $d['phone'] }}">{{ $d['phone'] }}</a>
      @if($whatsappProspect)
        (WhatsApp direct : <a href="https://wa.me/{{ $whatsappProspect }}">ouvrir</a>)
      @endif
    </li>
    <li><strong>Type de demande :</strong> {{ $d['request_type'] }}</li>
    <li><strong>Forfait ciblé :</strong> {{ $d['selected_plan'] ?? null ?: 'Non spécifié' }}</li>
    <li><strong>Fourchette budget :</strong> {{ $d['budget_range'] ?? null ?: 'À définir' }}</li>
    @if(!empty($d['equipment_count']))
      <li><strong>Nombre d'équipements :</strong> {{ $d['equipment_count'] }}</li>
    @endif
    <li><strong>Urgence :</strong> {{ $d['urgency'] ?? null ?: 'Non précisée' }}</li>
  </ul>
  <h3>Message du prospect</h3>
  <blockquote style="background:#f4f4f4; padding:12px; border-left:4px solid #283618; margin:0;">
    {!! nl2br(e($d['message'])) !!}
  </blockquote>
  <p><strong>Délai de rappel recommandé :</strong> moins de 2 h ouvrées. Pour répondre, utilisez simplement « Répondre » : la réponse part vers le prospect.</p>
</body>
</html>
