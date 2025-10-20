<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $emailSubject }}</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #1E40AF; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">🏛️ Mairie d'ORODARA</h1>
        </div>
        
        <div style="background: #f9fafb; padding: 30px; margin-top: 20px; border-radius: 8px;">
            <h2 style="color: #1E40AF;">{{ $emailSubject }}</h2>
            
            <p>Bonjour {{ $request->getRequesterFullName() }},</p>
            
            <div style="background: white; padding: 15px; border-left: 4px solid #1E40AF; margin: 20px 0;">
                <p style="margin: 0; font-size: 14px; color: #666;">Concernant votre demande</p>
                <p style="margin: 5px 0 0 0; font-weight: bold; font-family: monospace;">
                    {{ $request->reference_number }}
                </p>
            </div>
            
            <div style="background: white; padding: 20px; border-radius: 8px; margin: 20px 0;">
                {!! nl2br(e($emailMessage)) !!}
            </div>
            
            <p>Pour toute question :</p>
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

