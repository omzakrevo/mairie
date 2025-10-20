<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nouvelle demande d'extrait de naissance</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px;">
        <div style="background: #1E40AF; color: white; padding: 20px; text-align: center;">
            <h1 style="margin: 0;">🏛️ Administration ORODARA</h1>
        </div>
        
        <div style="background: #f9fafb; padding: 30px; margin-top: 20px; border-radius: 8px;">
            <h2 style="color: #1E40AF;">Nouvelle demande d'extrait de naissance</h2>
            
            <p>Une nouvelle demande d'extrait de naissance a été soumise en ligne.</p>
            
            <div style="background: #F59E0B; color: white; padding: 15px; border-radius: 8px; text-align: center; margin: 20px 0;">
                <p style="margin: 0; font-size: 14px;">Numéro de référence</p>
                <p style="margin: 5px 0 0 0; font-size: 20px; font-weight: bold; letter-spacing: 2px;">
                    {{ $request->reference_number }}
                </p>
            </div>
            
            <h3 style="color: #1E40AF;">Informations du demandeur</h3>
            <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                <p><strong>Nom :</strong> {{ $request->getRequesterFullName() }}</p>
                <p><strong>Email :</strong> {{ $request->requester_email }}</p>
                <p><strong>Téléphone :</strong> {{ $request->requester_phone }}</p>
                <p><strong>Adresse :</strong> {{ $request->requester_address }}</p>
            </div>
            
            <h3 style="color: #1E40AF;">Personne concernée</h3>
            <div style="background: white; padding: 15px; border-radius: 8px; margin-bottom: 15px;">
                <p><strong>Nom :</strong> {{ $request->getPersonFullName() }}</p>
                <p><strong>Date de naissance :</strong> {{ $request->person_birth_date->format('d/m/Y') }}</p>
                <p><strong>Lieu de naissance :</strong> {{ $request->person_birth_place }}</p>
                <p><strong>Père :</strong> {{ $request->father_name }}</p>
                <p><strong>Mère :</strong> {{ $request->mother_name }}</p>
            </div>
            
            <h3 style="color: #1E40AF;">Autres informations</h3>
            <div style="background: white; padding: 15px; border-radius: 8px;">
                <p><strong>Lien familial :</strong> {{ $request->family_relationship }}</p>
                <p><strong>Mode de retrait :</strong> {{ $request->pickup_method == 'presentiel' ? 'En personne à la mairie' : 'Envoi postal' }}</p>
                <p><strong>Date de demande :</strong> {{ $request->created_at->format('d/m/Y à H:i') }}</p>
                @if($request->attachments && count($request->attachments) > 0)
                <p><strong>Pièces jointes :</strong> {{ count($request->attachments) }} document(s)</p>
                @endif
            </div>
            
            <div style="text-align: center; margin: 25px 0;">
                <a href="{{ route('admin.requests.show', $request) }}" 
                   style="display: inline-block; background: #1E40AF; color: white; padding: 12px 30px; text-decoration: none; border-radius: 8px; font-weight: bold;">
                    Traiter cette demande
                </a>
            </div>
        </div>
        
        <div style="text-align: center; margin-top: 20px; color: #666; font-size: 12px;">
            <p>Email automatique - Ne pas répondre</p>
        </div>
    </div>
</body>
</html>

