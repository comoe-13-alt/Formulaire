<?php
// Désactiver l'affichage des erreurs en production
error_reporting(0);
ini_set('display_errors', 0);

// Nettoyer le buffer de sortie
if (ob_get_level()) {
    ob_end_clean();
}

// Permettre les requêtes AJAX
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

// Import PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Required files
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Récupérer et nettoyer les données
    $nom = htmlspecialchars(trim($_POST['nom'] ?? ''));
    $prenom = htmlspecialchars(trim($_POST['prenom'] ?? ''));
    $telephone = htmlspecialchars(trim($_POST['telephone'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $annee = htmlspecialchars(trim($_POST['annee'] ?? ''));
    
    // Validation basique
    if (empty($nom) || empty($prenom) || empty($telephone) || empty($email) || empty($annee)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Tous les champs sont requis']);
        exit;
    }
    
    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Email invalide']);
        exit;
    }
    
    // Calculer l'âge
    $age = date('Y') - intval($annee);
    
    // Créer une instance PHPMailer
    $mail = new PHPMailer(true);
    
    try {
        // Configuration du serveur SMTP
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'emmanuelnda013@gmail.com';  // Votre email
        $mail->Password   = 'hitg ygoe wolb zrbz';       // Votre mot de passe d'application
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;
        $mail->CharSet    = 'UTF-8';
        
         //Recipients
        $mail->setFrom( $_POST["email"], $_POST["name"]); // Sender Email and name
        $mail->addAddress('emmanuel.nda@comar.ci');
        $mail->addAddress('emmanuelnda013@gmail.com');       //Add a recipient email  
        $mail->addReplyTo($_POST["email"], $_POST["name"]); // reply to sender emai
        
        // Contenu de l'email
        $mail->isHTML(true);
        $mail->Subject = "Nouveau contact : $prenom $nom";
        
        // Corps de l'email avec tableau professionnel
        $mail->Body = '
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle soumission de formulaire</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, \'Helvetica Neue\', Arial, sans-serif; background-color: #102133ff;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #142637ff; padding: 40px 20px;">
        <tr>
            <td align="center">
                <!-- Container principal -->
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="max-width: 600px; background-color: #bd3f3fff; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); overflow: hidden;">
                    
                    <!-- En-tête avec gradient -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%); padding: 40px 30px; text-align: center;">
                            <h1 style="margin: 0; color: #df3737ff; font-size: 28px; font-weight: 700; letter-spacing: -0.5px;">
                                Nouveau Contact
                            </h1>
                            <p style="margin: 8px 0 0 0; color: rgba(98, 42, 42, 0.9); font-size: 14px; font-weight: 400;">
                                Formulaire soumis le ' . date('d/m/Y à H:i') . '
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Contenu principal -->
                    <tr>
                        <td style="padding: 40px 30px;">
                            <p style="margin: 0 0 30px 0; color: #4a5568; font-size: 16px; line-height: 1.5;">
                                Vous avez reçu une nouvelle soumission de formulaire avec les informations suivantes :
                            </p>
                            
                            <!-- Tableau des informations -->
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden;">
                                
                                <!-- Ligne 1: Nom -->
                                <tr>
                                    <td style="padding: 18px 20px; background-color: #f7fafc; border-bottom: 1px solid #e2e8f0; width: 35%;">
                                        <strong style="color: #2d3748; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                            Nom
                                        </strong>
                                    </td>
                                    <td style="padding: 18px 20px; background-color: #ffffff; border-bottom: 1px solid #e2e8f0; color: #1a202c; font-size: 16px;">
                                        ' . $nom . '
                                    </td>
                                </tr>
                                
                                <!-- Ligne 2: Prénom -->
                                <tr>
                                    <td style="padding: 18px 20px; background-color: #f7fafc; border-bottom: 1px solid #e2e8f0;">
                                        <strong style="color: #2d3748; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                            Prénom
                                        </strong>
                                    </td>
                                    <td style="padding: 18px 20px; background-color: #ffffff; border-bottom: 1px solid #e2e8f0; color: #1a202c; font-size: 16px;">
                                        ' . $prenom . '
                                    </td>
                                </tr>
                                
                                <!-- Ligne 3: Téléphone -->
                                <tr>
                                    <td style="padding: 18px 20px; background-color: #f7fafc; border-bottom: 1px solid #e2e8f0;">
                                        <strong style="color: #2d3748; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                            Téléphone
                                        </strong>
                                    </td>
                                    <td style="padding: 18px 20px; background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                                        <a href="tel:' . $telephone . '" style="color: #0066FF; text-decoration: none; font-size: 16px; font-weight: 500;">
                                            ' . $telephone . '
                                        </a>
                                    </td>
                                </tr>
                                
                                <!-- Ligne 4: Email -->
                                <tr>
                                    <td style="padding: 18px 20px; background-color: #f7fafc; border-bottom: 1px solid #e2e8f0;">
                                        <strong style="color: #2d3748; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                            Email
                                        </strong>
                                    </td>
                                    <td style="padding: 18px 20px; background-color: #ffffff; border-bottom: 1px solid #e2e8f0;">
                                        <a href="mailto:' . $email . '" style="color: #0066FF; text-decoration: none; font-size: 16px; font-weight: 500;">
                                            ' . $email . '
                                        </a>
                                    </td>
                                </tr>
                                
                                <!-- Ligne 5: Année de naissance -->
                                <tr>
                                    <td style="padding: 18px 20px; background-color: #f7fafc;">
                                        <strong style="color: #2d3748; font-size: 14px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">
                                            Année de naissance
                                        </strong>
                                    </td>
                                    <td style="padding: 18px 20px; background-color: #ffffff; color: #1a202c; font-size: 16px;">
                                        ' . $annee . ' <span style="color: #718096; font-size: 14px;">(' . $age . ' ans)</span>
                                    </td>
                                </tr>
                            </table>
                            
                            
                            <div style="margin-top: 35px; text-align: center;">
                                <a href="mailto:' . $email . '" style="display: inline-block; padding: 14px 32px; background: linear-gradient(135deg, #0066FF 0%, #0052CC 100%); color: #761010ff; text-decoration: none; border-radius: 8px; font-weight: 600; font-size: 15px; letter-spacing: 0.5px; box-shadow: 0 4px 12px rgba(0, 102, 255, 0.3);">
                                    Répondre au contact
                                </a>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- Pied de page -->
                    <tr>
                        <td style="padding: 30px; background-color: #f7fafc; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="margin: 0; color: #718096; font-size: 13px; line-height: 1.6;">
                                Cet email a été généré automatiquement par votre formulaire de contact.<br>
                                <span style="color: #a0aec0;">Pour toute question, contactez votre administrateur système.</span>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>';
        
        // Version texte brut (fallback)
        $mail->AltBody = "Nouveau contact\n\n" .
                        "Nom: $nom\n" .
                        "Prénom: $prenom\n" .
                        "Téléphone: $telephone\n" .
                        "Email: $email\n" .
                        "Année de naissance: $annee ($age ans)\n\n" .
                        "Soumis le " . date('d/m/Y à H:i');
        
        // Envoyer l'email
        $mail->send();
        
        // Réponse de succès
        http_response_code(200);
        echo json_encode([
            'success' => true, 
            'message' => 'Email envoyé avec succès'
        ]);
        exit;
        
    } catch (Exception $e) {
        // Réponse d'erreur
        http_response_code(500);
        echo json_encode([
            'success' => false, 
            'message' => "Erreur lors de l'envoi: {$mail->ErrorInfo}"
        ]);
        exit;
    }
    
} else {
    // Méthode non autorisée
    http_response_code(405);
    echo json_encode([
        'success' => false, 
        'message' => 'Méthode non autorisée'
    ]);
    exit;
}
?>