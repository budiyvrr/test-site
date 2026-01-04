<?php
if (ob_get_length()) {
    ob_clean();
}
header('Content-Type: application/json; charset=utf-8');

// Read JSON input
$input = json_decode(file_get_contents('php://input'), true);
$userMessage = trim($input['message'] ?? '');

if ($userMessage === '') {
    echo json_encode(['reply' => 'Please say something!']);
    exit;
}

// Gemini API
$apiKey = "AIzaSyAzHhkZzRUo0Yu_aqaLw_SnOzwAAqo2vK4";
$url = "https://generativelanguage.googleapis.com/v1/models/gemini-2.5-flash-lite:generateContent?key={$apiKey}";

$data = [
    "contents" => [
        [
            "parts" => [
                ["text" => $userMessage]
            ]
        ]
    ]
];

// cURL
$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);
curl_close($ch);

$json = json_decode($response, true);

if (!$json || !isset($json['candidates'][0]['content']['parts'][0]['text'])) {
    echo json_encode([
        'reply' => 'Sorry, I could not get a response from the AI at the moment.'
    ]);
    exit;
}

echo json_encode([
    'reply' => $json['candidates'][0]['content']['parts'][0]['text']
]);
