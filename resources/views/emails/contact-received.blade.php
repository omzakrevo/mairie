<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Confirmation de réception</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #1E40AF; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">🏛️ Mairie d'ORODARA</h1>
        </div>
        
        <div style="background: #f9fafb; padding: 30px; margin-top: 20px; border-radius: 8px;">
            <h2 style="color: #1E40AF;">Confirmation de réception</h2>
            
            <p>Bonjour {{ $contact->name }},</p>
            
            <p>Nous avons bien reçu votre message concernant "<strong>{{ $contact->subject }}</strong>".</p>
            
            <p>Notre équipe prendra connaissance de votre demande et vous répondra dans les plus brefs délais.</p>
            
            <div style="background: white; padding: 15px; border-left: 4px solid #1E40AF; margin: 20px 0;">
                <p style="margin: 0;"><strong>Votre message :</strong></p>
                <p style="margin-top: 10px;">{{ $contact->message }}</p>
            </div>
            
            <p>Vous pouvez nous contacter directement :</p>
            <ul>
                <li>📞 Téléphone : +226 XX XX XX XX</li>
                <li>✉️ Email : mairie@orodara.bf</li>
            </ul>
            
            <p>Cordialement,<br><strong>L'équipe de la Mairie d'ORODARA</strong></p>
        </div>
        
        <div style="text-align: center; margin-top: 20px; color: #666; font-size: 12px;">
            <p>&copy; {{ date('Y') }} Mairie d'ORODARA - Tous droits réservés</p>
        </div>
    </div>
</body>
</html>

