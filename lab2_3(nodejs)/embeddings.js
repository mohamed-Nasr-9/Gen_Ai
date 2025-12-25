/**
 * Text Embeddings Generator
 * Generates vector embeddings using OpenAI's text-embedding-3-small model
 * Usage: node embeddings.js [your text here]
 */
import "dotenv/config";

const OPENAI_API_KEY = process.env.OPENAI_API_KEY;

if (!OPENAI_API_KEY) {
  console.error("❌ Error: OPENAI_API_KEY not found in .env file");
  process.exit(1);
}

async function main() {
  const text = process.argv.slice(2).join(" ") || "Sample text for embedding generation";
  
  console.log("📝 Generating embeddings for:", text);

  const r = await fetch("https://api.openai.com/v1/embeddings", {
    method: "POST",
    headers: {
      "Authorization": `Bearer ${OPENAI_API_KEY}`,
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      model: "text-embedding-3-small",
      input: text,
    }),
  });

  const data = await r.json();
  
  if (!r.ok) {
    console.error("❌ API Error:", data.error?.message || "Unknown error");
    process.exit(1);
  }
  
  const embedding = data.data?.[0]?.embedding;
  console.log("\n✅ Embedding generated successfully!");
  console.log("📊 Vector dimension:", embedding?.length);
  console.log("🔢 First 10 values:", embedding?.slice(0, 10));
  console.log("📈 Model used:", data.model);
}

main().catch((err) => {
  console.error("❌ Fatal error:", err.message);
  process.exit(1);
});
