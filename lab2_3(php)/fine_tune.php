<?php
/**
 * OpenAI Model Fine-Tuning Tool
 * Upload training data and create fine-tuning jobs
 * 
 * Usage: php fine_tune.php
 * 
 * Requirements:
 * - train.jsonl file in the current directory
 * - OPENAI_API_KEY in .env file
 * 
 * @author Your Name
 * @version 2.0.0
 */

function load_env($path = ".env"): void {
  if (!file_exists($path)) return;
  foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);
    if ($line === "" || str_starts_with($line, "#")) continue;
    $p = strpos($line, "=");
    if ($p === false) continue;
    $k = trim(substr($line, 0, $p));
    $v = trim(substr($line, $p + 1));
    $v = trim($v, "\"'");
    if (getenv($k) === false) putenv("$k=$v");
  }
}

function post_json(string $url, string $apiKey, array $payload): array {
  $ch = curl_init($url);
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
      "Authorization: Bearer $apiKey",
      "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
  ]);
  $res = curl_exec($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  curl_close($ch);
  $json = json_decode($res, true);
  return [$code, $json ?: ["raw" => $res]];
}

load_env();

$apiKey = getenv("OPENAI_API_KEY");
$baseModel = getenv("FT_BASE_MODEL") ?: "gpt-4o-mini-2024-07-18";
$trainPath = "./train.jsonl";

echo "🚀 Starting fine-tuning process...\n\n";

if (!$apiKey) { 
  fwrite(STDERR, "❌ Error: OPENAI_API_KEY not found in environment variables\n"); 
  exit(1); 
}
if (!file_exists($trainPath)) { 
  fwrite(STDERR, "❌ Error: train.jsonl not found in current folder\n"); 
  exit(1); 
}

echo "📤 Uploading training file: $trainPath\n";

// 1) Upload file (purpose = fine-tune)
$ch = curl_init("https://api.openai.com/v1/files");
curl_setopt_array($ch, [
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_POST => true,
  CURLOPT_HTTPHEADER => ["Authorization: Bearer $apiKey"],
  CURLOPT_POSTFIELDS => [
    "purpose" => "fine-tune",
    "file" => new CURLFile($trainPath, "text/plain", "train.jsonl"),
  ],
]);
$uploadRes = curl_exec($ch);
$uploadCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$upload = json_decode($uploadRes, true) ?: ["raw" => $uploadRes];
if ($uploadCode < 200 || $uploadCode >= 300) {
  $msg = $upload["error"]["message"] ?? "Upload failed ($uploadCode)";
  fwrite(STDERR, "❌ Upload Error: $msg\n");
  exit(1);
}

$fileId = $upload["id"];
echo "✅ File uploaded successfully! ID: $fileId\n\n";

echo "⚙️  Creating fine-tuning job...\n";

// 2) Create fine-tuning job with hyperparameters
[$jobCode, $job] = post_json("https://api.openai.com/v1/fine_tuning/jobs", $apiKey, [
  "model" => $baseModel,
  "training_file" => $fileId,
  "hyperparameters" => [
    "n_epochs" => 3  // Customize training epochs
  ]
]);

if ($jobCode < 200 || $jobCode >= 300) {
  $msg = $job["error"]["message"] ?? "Create job failed ($jobCode)";
  fwrite(STDERR, "❌ Job Creation Error: $msg\n");
  exit(1);
}

echo "✅ Fine-tuning job created successfully!\n\n";
echo "📋 Job Details:\n";
echo "   Job ID: " . $job["id"] . "\n";
echo "   Status: " . $job["status"] . "\n";
echo "   Model: " . $job["model"] . "\n\n";
echo "💡 Tip: Monitor your job at https://platform.openai.com/finetune/\n";
echo "   When complete, the fine-tuned model will be available.\n";
