<?php
/**
 * Text Embeddings Generator
 * Generate vector embeddings using OpenAI's text-embedding-3-small model
 * 
 * Usage: php embeddings.php "your text here"
 * Example: php embeddings.php "Sample text for semantic analysis"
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

load_env_if_present();
$apiKey = getenv("OPENAI_API_KEY");
if (!$apiKey) {
  fwrite(STDERR, "❌ Error: OPENAI_API_KEY not found in .env file\n");
  fwrite(STDERR, "💡 Please add your OpenAI API key to the .env file\n");
  exit(1);
}

$text = $argv[1] ?? "Sample text for embedding generation";
echo "📝 Generating embeddings for: $text\n";

[$code, $data] = http_post_json(
  "https://api.openai.com/v1/embeddings",
  [
    "Authorization: Bearer $apiKey",
    "Content-Type: application/json",
  ],
  [
    "model" => "text-embedding-3-small",
    "input" => $text,
  ]
);

if ($code < 200 || $code >= 300) {
  $msg = $data["error"]["message"] ?? ($data["raw"] ?? "Embeddings error ($code)");
  fwrite(STDERR, "❌ API Error: $msg\n");
  exit(1);
}

$emb = $data["data"][0]["embedding"] ?? [];
$model = $data["model"] ?? "unknown";

echo "\n✅ Embedding generated successfully!\n";
echo "📊 Vector dimension: " . count($emb) . "\n";
echo "🔢 First 10 values: " . json_encode(array_slice($emb, 0, 10)) . "\n";
echo "📈 Model used: $model\n";

