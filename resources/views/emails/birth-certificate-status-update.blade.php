<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Mise à jour de votre demande</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #1E40AF; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">🏛️ Mairie d'ORODARA</h1>
        </div>
        
        <div style="background: #f9fafb; padding: 30px; margin-top: 20px; border-radius: 8px;">
            <h2 style="color: #1E40AF;">Mise à jour de votre demande</h2>
            
            <p>Bonjour {{ $request->getRequesterFullName() }},</p>
            
            <p>Le statut de votre demande d'extrait de naissance a été mis à jour.</p>
            
            <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0; border-left: 4px solid #1E40AF;">
                <p style="margin: 0; font-size: 14px; color: #666;">Numéro de référence</p>
                <p style="margin: 5px 0; font-size: 20px; font-weight: bold; font-family: monospace;">
                    {{ $request->reference_number }}
                </p>
            </div>
            
            @php
                $statusConfig = [
                    'recu' => ['color' => '#3B82F6', 'label' => 'Demande reçue'],
                    'en_traitement' => ['color' => '#F59E0B', 'label' => 'En cours de traitement'],
                    'pret' => ['color' => '#10B981', 'label' => 'Document prêt'],
                    'rejete' => ['color' => '#EF4444', 'label' => 'Demande rejetée'],
                ];
                $config = $statusConfig[$request->status] ?? ['color' => '#6B7280', 'label' => 'Statut inconnu'];
            @endphp
            
            <div style="background: {{ $config['color'] }}; color: white; padding: 20px; border-radius: 8px; text-align: center; margin: 25px 0;">
                <p style="margin: 0; font-size: 14px;">Nouveau statut</p>
                <p style="margin: 10px 0 0 0; font-size: 24px; font-weight: bold;">
                    {{ $config['label'] }}
                </p>
            </div>
            
            @if($request->status == 'pret')
                <div style="background: #D1FAE5; border: 2px solid #10B981; padding: 20px; border-radius: 8px; margin: 20px 0;">
                    <h3 style="color: #065F46; margin-top: 0;">✅ Votre document est prêt !</h3>
                    @if($request->pickup_method == 'presentiel')
                        <p style="color: #065F46; margin: 0;">
                            Vous pouvez venir retirer votre extrait de naissance à la mairie pendant les horaires d'ouverture.
                            N'oubliez pas d'apporter votre pièce d'identité.
                        </p>
                        <p style="color: #065F46; margin: 10px 0 0 0;">
                            <strong>Horaires :</strong> Lundi - Vendredi, 7h30 - 12h30 / 15h00 - 17h30
                        </p>
                    @else
                        <p style="color: #065F46; margin: 0;">
                            Votre document sera envoyé à l'adresse que vous avez indiquée dans les prochains jours.
                        </p>
                    @endif
                </div>
            @elseif($request->status == 'rejete')
                <div style="background: #FEE2E2; border: 2px solid #EF4444; padding: 20px; border-radius: 8px; margin: 20px 0;">
                    <h3 style="color: #991B1B; margin-top: 0;">❌ Demande rejetée</h3>
                    <p style="color: #991B1B; margin: 0;">
                        Malheureusement, votre demande n'a pas pu être traitée. Veuillez contacter la mairie pour plus d'informations.
                    </p>
                </div>
            @elseif($request->status == 'en_traitement')
                <p>Votre demande est actuellement en cours de vérification par nos services. Nous vous tiendrons informé de son avancement.</p>
            @endif
            
            @if($request->admin_notes)
            <div style="background: white; padding: 15px; border-left: 4px solid #F59E0B; margin: 20px 0;">
                <p style="margin: 0; font-weight: bold; color: #92400E;">Note de l'administration :</p>
                <p style="margin: 10px 0 0 0; color: #92400E;">{{ $request->admin_notes }}</p>
            </div>
            @endif
            
            <div style="text-align: center; margin: 25px 0;">
                <a href="{{ route('birth-certificate.track') }}" 
                   style="display: inline-block; background: #1E40AF; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: bold;">
                    Consulter le détail
                </a>
            </div>
            
            <p style="margin-top: 25px;">Pour toute question :</p>
            <ul>
                <li>📞 Téléphone : +226 XX XX XX XX</li>
                <li>✉️ Email : mairie@orodara.bf</li>
            </ul>
            
            <p>Cordialement,<br><strong>La Mairie d'ORODARA</strong></p>
        </div>
        
        <div style="text-align: center; margin-top: 20px; color: #666; font-size: 12px;">
            <p>&copy; {{ date('Y') }} Mairie d'ORODARA - Tous droits réservés</p>
        </div>
    </div>
</body>
</html>

