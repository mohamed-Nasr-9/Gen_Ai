/**
 * Vision API - Image Analysis using GPT-4 Vision
 * Usage: node vision.js <image_path> [question]
 * Example: node vision.js photo.jpg "What objects are in this image?"
 */
import "dotenv/config";
import fs from "fs";

const OPENAI_API_KEY = process.env.OPENAI_API_KEY;

if (!OPENAI_API_KEY) {
  console.error("❌ Error: OPENAI_API_KEY not found in .env file");
  process.exit(1);
}

function toDataUrl(path) {
  const ext = path.toLowerCase().endsWith(".png") ? "png" : "jpeg";
  const b64 = fs.readFileSync(path).toString("base64");
  return `data:image/${ext};base64,${b64}`;
}

async function main() {
  const imgPath = process.argv[2] || "./image.jpg";
  const question = process.argv.slice(3).join(" ") || "Analyze this image and describe what you see in detail.";

  if (!fs.existsSync(imgPath)) {
    console.error("❌ Error: Image file not found:", imgPath);
    console.error("💡 Usage: node vision.js <image_path> [question]");
    process.exit(1);
  }

  console.log("🖼️  Analyzing image:", imgPath);
  console.log("❓ Question:", question);
  console.log("\n🤔 Processing...\n");

  const body = {
    model: "gpt-4o-mini",
    messages: [{
      role: "user",
      content: [
        { type: "text", text: question },
        { type: "image_url", image_url: { url: toDataUrl(imgPath) } }
      ]
    }]
  };

  const r = await fetch("https://api.openai.com/v1/chat/completions", {
    method: "POST",
    headers: {
      "Authorization": `Bearer ${OPENAI_API_KEY}`,
      "Content-Type": "application/json",
    },
    body: JSON.stringify(body),
  });

  const data = await r.json();
  
  if (!r.ok) {
    console.error("❌ API Error:", data.error?.message || "Unknown error");
    process.exit(1);
  }
  
  const response = data.choices?.[0]?.message?.content;
  console.log("\n📝 Analysis Result:\n");
  console.log(response || "No response received");
  console.log("\n✅ Analysis complete!");
}

main().catch((err) => {
  console.error("\n❌ Fatal error:", err.message);
  process.exit(1);
});
