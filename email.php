<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo 'Metodo non consentito';
    exit;
}

$firstname = trim($_POST['firstname'] ?? '');
$lastname = trim($_POST['lastname'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');
$privacyAccepted = isset($_POST['privacy_accepted']) ? '1' : '';

if (
    $firstname === '' ||
    $lastname === '' ||
    $email === '' ||
    $message === '' ||
    $privacyAccepted !== '1' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    http_response_code(400);
    echo 'Dati non validi. Compila correttamente tutti i campi.';
    exit;
}

$to = 'destinatario@example.com';
$subject = 'Nuovo messaggio dal form contatti';

$body = "Hai ricevuto un nuovo messaggio:\n\n" .
        "Nome: {$firstname}\n" .
        "Cognome: {$lastname}\n" .
        "Email: {$email}\n\n" .
        "Messaggio:\n{$message}\n";

$headers = [
    'From: no-reply@example.com',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
];

$sent = mail($to, $subject, $body, implode("\r\n", $headers));

if ($sent) {
    echo 'Messaggio inviato con successo.';
} else {
    http_response_code(500);
    echo 'Errore durante l\'invio del messaggio.';
}
