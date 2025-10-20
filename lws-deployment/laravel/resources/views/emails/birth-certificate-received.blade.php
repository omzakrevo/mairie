<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Demande d'extrait de naissance reçue</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #1E40AF; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">🏛️ Mairie d'ORODARA</h1>
            <p style="margin: 10px 0 0 0;">Service de l'État Civil</p>
        </div>
        
        <div style="background: #f9fafb; padding: 30px; margin-top: 20px; border-radius: 8px;">
            <h2 style="color: #1E40AF;">Demande enregistrée avec succès</h2>
            
            <p>Bonjour {{ $request->getRequesterFullName() }},</p>
            
            <p>Votre demande d'extrait de naissance a été enregistrée avec succès.</p>
            
            <div style="background: #059669; color: white; padding: 20px; border-radius: 8px; text-align: center; margin: 25px 0;">
                <p style="margin: 0; font-size: 14px;">Votre numéro de référence</p>
                <p style="margin: 10px 0 0 0; font-size: 24px; font-weight: bold; letter-spacing: 2px;">
                    {{ $request->reference_number }}
                </p>
                <p style="margin: 10px 0 0 0; font-size: 12px;">Conservez ce numéro précieusement</p>
            </div>
            
            <h3 style="color: #1E40AF; margin-top: 25px;">Détails de votre demande</h3>
            <div style="background: white; padding: 15px; border-radius: 8px;">
                <p><strong>Personne concernée :</strong> {{ $request->getPersonFullName() }}</p>
                <p><strong>Date de naissance :</strong> {{ $request->person_birth_date->format('d/m/Y') }}</p>
                <p><strong>Lieu de naissance :</strong> {{ $request->person_birth_place }}</p>
                <p><strong>Mode de retrait :</strong> {{ $request->pickup_method == 'presentiel' ? 'En personne à la mairie' : 'Envoi postal' }}</p>
            </div>
            
            <h3 style="color: #1E40AF; margin-top: 25px;">Prochaines étapes</h3>
            <ol style="padding-left: 20px;">
                <li>Votre demande sera examinée par nos services (délai : 3 à 5 jours ouvrables)</li>
                <li>Vous recevrez un email à chaque changement de statut</li>
                <li>Vous pouvez suivre votre demande en ligne avec votre numéro de référence</li>
            </ol>
            
            <div style="text-align: center; margin: 25px 0;">
                <a href="{{ route('birth-certificate.track') }}" 
                   style="display: inline-block; background: #1E40AF; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: bold;">
                    Suivre ma demande
                </a>
            </div>
            
            <p style="margin-top: 25px;">Pour toute question, n'hésitez pas à nous contacter :</p>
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

