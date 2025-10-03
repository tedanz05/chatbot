<?php
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);
$userMessage = $input["message"] ?? "";

$apiKey = "TU_API_KEY_AQUI";

$data = [
  "model" => "gpt-4o-mini",
  "messages" => [
    ["role" => "system", "content" => "Sos un asistente para ayudar a clientes interesados en propiedades inmobiliarias."],
    ["role" => "user", "content" => $userMessage]
  ]
];

$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Content-Type: application/json",
  "Authorization: Bearer $apiKey"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);
curl_close($ch);

if ($response) {
  $result = json_decode($response, true);
  echo json_encode([
    "reply" => $result["choices"][0]["message"]["content"] ?? "No entendí tu mensaje."
  ]);
} else {
  echo json_encode(["reply" => "Error al conectar con OpenAI"]);
}