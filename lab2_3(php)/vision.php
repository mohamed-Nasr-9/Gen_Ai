<?php
/**
 * Vision API - Image Analysis using GPT-4 Vision
 * Analyze images with OpenAI's GPT-4 Vision model
 * 
 * Usage: php vision.php <image_path> [question]
 * Example: php vision.php photo.jpg "What objects are in this image?"
 * 
 * @author Your Name
 * @version 2.0.0
 */

function load_env_if_present(string $path = ".env"): void {
  if (!file_exists($path)) return;
  $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  foreach ($lines as $line) {
    $line = trim($line);
    if ($line === "" || str_starts_with($line, "#")) continue;
    $pos = strpos($line, "=");
    if ($pos === false) continue;
    $k = trim(substr($line, 0, $pos));
    $v = trim(substr($line, $pos + 1));
    $v = trim($v, "\"'");
    if (getenv($k) === false) putenv("$k=$v");
  }
}

function http_post_json(string $url, array $headers, array $payload): array {
  $ch = curl_init($url);
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => $headers,
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
  ]);
  $res = curl_exec($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $err = curl_error($ch);
  curl_close($ch);

  if ($res === false) {
    return [$code ?: 0, ["error" => ["message" => $err ?: "Unknown cURL error"]]];
  }
  $json = json_decode($res, true);
  if (!is_array($json)) $json = ["raw" => $res];
  return [$code, $json];
}

function to_data_url(string $path): string {
  if (!file_exists($path)) {
    throw new RuntimeException("Image not found: $path");
  }
  $lower = strtolower($path);
  $mime = str_ends_with($lower, ".png") ? "image/png"
        : (str_ends_with($lower, ".webp") ? "image/webp" : "image/jpeg");
  $b64 = base64_encode(file_get_contents($path));
  return "data:$mime;base64,$b64";
}

load_env_if_present();
$apiKey = getenv("OPENAI_API_KEY");
if (!$apiKey) {
  fwrite(STDERR, "❌ Error: OPENAI_API_KEY not found in .env file\n");
  fwrite(STDERR, "💡 Please add your OpenAI API key to the .env file\n");
  exit(1);
}

$imgPath = $argv[1] ?? "./photo.png";
$question = $argv[2] ?? "Analyze this image and describe what you see in detail.";

echo "🖼️  Analyzing image: $imgPath\n";
echo "❓ Question: $question\n\n";
echo "🤔 Processing...\n\n";

try {
  $dataUrl = to_data_url($imgPath);
} catch (Throwable $e) {
  fwrite(STDERR, "❌ Error: " . $e->getMessage() . "\n");
  fwrite(STDERR, "💡 Usage: php vision.php <image_path> [question]\n");
  exit(1);
}

$payload = [
  "model" => "gpt-4o-mini",
  "messages" => [[
    "role" => "user",
    "content" => [
      ["type" => "text", "text" => $question],
      ["type" => "image_url", "image_url" => ["url" => $dataUrl]],
    ],
  ]],
  "temperature" => 0.2,
];

[$code, $data] = http_post_json(
  "https://api.openai.com/v1/chat/completions",
  [
    "Authorization: Bearer $apiKey",
    "Content-Type: application/json",
  ],
  $payload
);

if ($code < 200 || $code >= 300) {
  $msg = $data["error"]["message"] ?? ($data["raw"] ?? "Vision error ($code)");
  fwrite(STDERR, "❌ API Error: $msg\n");
  exit(1);
}

$response = $data["choices"][0]["message"]["content"] ?? "No response received";
echo "📝 Analysis Result:\n\n";
echo $response;
echo "\n\n✅ Analysis complete!\n";
