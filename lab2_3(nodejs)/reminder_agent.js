/**
 * AI-Powered Reminder Agent
 * Uses OpenAI agents to parse natural language and send email reminders
 * Example: "Remind me to submit the report tomorrow at 2 PM"
 */
import "dotenv/config";
import nodemailer from "nodemailer";
import { Agent, run, tool } from "@openai/agents";
import { z } from "zod";

const DEFAULT_TO = process.env.REMINDER_TO;

if (!process.env.OPENAI_API_KEY) {
  console.error("❌ Error: OPENAI_API_KEY not found");
  process.exit(1);
}

console.log("🤖 Initializing AI Reminder Agent...\n");

const transporter = nodemailer.createTransport({
  host: process.env.SMTP_HOST,
  port: Number(process.env.SMTP_PORT || 587),
  secure: false,
  auth: { user: process.env.SMTP_USER, pass: process.env.SMTP_PASS },
});

const sendEmailReminder = tool({
  name: "send_email_reminder",
  description: "Send or schedule an email reminder at a specific ISO datetime. Supports both immediate and scheduled sending.",
  parameters: z.object({
    to: z.string().email(),
    task: z.string(),
    sendAtISO: z.string().describe("ISO8601 datetime. Example: 2025-12-25T10:00:00Z"),
  }),
  async execute({ to, task, sendAtISO }) {
    to = to || process.env.REMINDER_TO;
    const t = Date.parse(sendAtISO);
    if (Number.isNaN(t)) return `Invalid date: ${sendAtISO}`;

    const subject = "⏰ Task Reminder";
    const body = `Hello!\n\nThis is your scheduled reminder:\n\n📋 Task: ${task}\n🕐 Scheduled for: ${sendAtISO}\n\n---\nSent by AI Reminder Agent`;

    const sendNow = async () => {
      console.log("📧 Sending email to:", to);
      await transporter.sendMail({
        from: process.env.SMTP_USER,
        to,
        subject,
        text: body,
      });
      console.log("✅ Email sent successfully!");
    };

    const delay = t - Date.now();
    if (delay <= 0) {
      await sendNow();
      return `Sent immediately to ${to}.`;
    }

    setTimeout(() => sendNow().catch(console.error), delay);
    return `Scheduled reminder to ${to} at ${sendAtISO}.`;
  },
});

const agent = new Agent({
  name: "Smart Reminder Assistant",
  instructions: `
You are an intelligent reminder assistant that helps users schedule tasks.
If user doesn't provide an email, use this default: ${DEFAULT_TO}.
Parse natural language dates and times accurately.
ALWAYS call send_email_reminder with to, task, and sendAtISO parameters.
Be friendly and confirm the scheduled reminder details to the user.
`,
  model: "gpt-4o-mini",
  tools: [sendEmailReminder],
});

async function main() {
  const input = process.argv.slice(2).join(" ") || "Remind me tomorrow at 7pm to submit the assignment.";
  console.log("📝 User request:", input);
  console.log("\n🤔 Processing...\n");
  
  const result = await run(agent, input);
  console.log("\n📬 Result:", result.finalOutput);
}

main().catch((err) => {
  console.error("\n❌ Error:", err.message);
  process.exit(1);
});
