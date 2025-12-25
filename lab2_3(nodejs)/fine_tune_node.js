/**
 * OpenAI Model Fine-Tuning
 * Upload training data and create fine-tuning jobs
 * Usage: node fine_tune_node.js
 */
import "dotenv/config";
import fs from "fs";

const KEY = process.env.OPENAI_API_KEY;
if (!KEY) {
  console.error("❌ Error: OPENAI_API_KEY not found in environment variables");
  process.exit(1);
}

console.log("🚀 Starting fine-tuning process...\n");

async function uploadTrainingFile(path) {
  console.log("📤 Uploading training file:", path);
  const form = new FormData();
  const blob = new Blob([fs.readFileSync(path)], { type: "text/jsonl" });
  form.append("file", blob, "train.jsonl");
  form.append("purpose", "fine-tune");

  const r = await fetch("https://api.openai.com/v1/files", {
    method: "POST",
    headers: { Authorization: `Bearer ${KEY}` },
    body: form,
  });
  const data = await r.json();
  if (!r.ok) {
    console.error("❌ Upload failed:", data?.error?.message || "Unknown error");
    throw new Error(data?.error?.message || "Upload failed");
  }
  console.log("✅ File uploaded successfully! ID:", data.id);
  return data.id;
}

async function createFineTuneJob(fileId) {
  console.log("\n⚙️  Creating fine-tuning job...");
  const r = await fetch("https://api.openai.com/v1/fine_tuning/jobs", {
    method: "POST",
    headers: {
      Authorization: `Bearer ${KEY}`,
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      model: "gpt-4o-mini-2024-07-18",
      training_file: fileId,
      hyperparameters: {
        n_epochs: 3  // Customize training epochs
      }
    }),
  });
  const data = await r.json();
  if (!r.ok) {
    console.error("❌ Job creation failed:", data?.error?.message || "Unknown error");
    throw new Error(data?.error?.message || "Create job failed");
  }
  console.log("✅ Fine-tuning job created successfully!");
  return data;
}

async function main() {
  const fileId = await uploadTrainingFile("./train.jsonl");

  const job = await createFineTuneJob(fileId);
  console.log("\n📋 Job Details:");
  console.log("   Job ID:", job.id);
  console.log("   Status:", job.status);
  console.log("   Model:", job.model);
  console.log("\n💡 Tip: Monitor your job at https://platform.openai.com/finetune/");
  console.log("   When complete, the fine-tuned model will be available.");
}

main().catch((err) => {
  console.error("\n❌ Fatal error:", err.message);
  process.exit(1);
});
