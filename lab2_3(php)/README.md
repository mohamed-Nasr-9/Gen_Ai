# OpenAI GenAI PHP Toolkit

A comprehensive PHP toolkit for working with OpenAI's generative AI features including embeddings, fine-tuning, RAG (Retrieval-Augmented Generation), vision analysis, and AI-powered reminder agents.

## 📋 Prerequisites

- PHP 8.0 or higher
- cURL extension enabled
- OpenAI API key
- For RAG: `pdftotext` utility (from poppler-utils)
- For reminders: SMTP email account (Gmail recommended)

## 🚀 Quick Start

1. **Configure environment variables**:
   ```bash
   cp .env.example .env
   ```
   Edit `.env` and add your API keys and email settings.

2. **Verify PHP installation**:
   ```bash
   php --version
   php -m | grep curl
   ```

## 🛠️ Available Tools

### 1. Text Embeddings
Generate vector embeddings for semantic search and similarity analysis.

```bash
php embeddings.php "your text here"
```

**Example:**
```bash
php embeddings.php "Machine learning is fascinating"
```

### 2. Model Fine-Tuning
Fine-tune GPT models with custom training data.

```bash
php fine_tune.php
```

**Requirements:**
- `train.jsonl` file in the current directory
- Each line should be a valid JSON with messages format

### 3. RAG System (PDF Q&A)
Index PDF documents and answer questions using semantic search.

**Index a PDF:**
```bash
php rag_pdf.php index document.pdf
```

**Query the indexed documents:**
```bash
php rag_pdf.php query "What is the main topic?"
```

**Installation (Ubuntu/Debian):**
```bash
sudo apt-get install poppler-utils
```

### 4. Reminder Agent
Natural language reminder scheduling with email notifications.

**Examples:**
```bash
php reminder_agent.php --in 5 "submit the assignment"
php reminder_agent.php "Remind me in 10 minutes to check email"
```

**Email Setup:**
- Use Gmail with App-Specific Password
- Enable 2FA on your Gmail account
- Generate app password: https://myaccount.google.com/apppasswords

### 5. Vision Analysis
Analyze images using GPT-4 Vision.

```bash
php vision.php image.jpg "What objects are in this image?"
php vision.php photo.png "Describe the scene"
```

**Supported formats:** JPG, PNG, WebP

## 📁 Project Structure

```
lab2_3(php)/
├── embeddings.php       # Text embedding generation
├── fine_tune.php        # Model fine-tuning
├── rag_pdf.php          # PDF RAG system
├── reminder_agent.php   # Email reminder agent
├── vision.php           # Image analysis
├── train.jsonl          # Training data for fine-tuning
├── .env                 # Environment configuration (not tracked)
├── .env.example         # Environment template
└── README.md            # This file
```

## ⚙️ Configuration

### Environment Variables

Create a `.env` file with the following:

```env
# Required
OPENAI_API_KEY=your_openai_api_key_here

# Optional (for Gemini features)
GEMINI_API_KEY=your_gemini_api_key_here

# Email Configuration (for Reminder Agent)
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=your_email@gmail.com
SMTP_PASS=your_app_specific_password
REMINDER_TO=recipient_email@gmail.com

# Fine-tuning Configuration (optional)
FT_BASE_MODEL=gpt-4o-mini-2024-07-18
```

## 🔧 Troubleshooting

### Common Issues

**1. cURL not found:**
```bash
# Ubuntu/Debian
sudo apt-get install php-curl

# Check if enabled
php -m | grep curl
```

**2. pdftotext not found:**
```bash
# Ubuntu/Debian
sudo apt-get install poppler-utils

# macOS
brew install poppler

# Verify
pdftotext -v
```

**3. SMTP authentication failed:**
- Ensure 2FA is enabled on Gmail
- Generate an app-specific password
- Use the app password in SMTP_PASS, not your regular password

**4. OpenSSL errors:**
```bash
# Ubuntu/Debian
sudo apt-get install php-openssl
```

## 📝 Training Data Format

For fine-tuning, `train.jsonl` should contain JSON lines like:

```jsonl
{"messages": [{"role": "user", "content": "Hello"}, {"role": "assistant", "content": "Hi there!"}]}
{"messages": [{"role": "user", "content": "What is AI?"}, {"role": "assistant", "content": "AI stands for Artificial Intelligence..."}]}
```

## 🔒 Security Notes

- Never commit `.env` file to version control
- Keep your API keys secure
- Use app-specific passwords for email
- Rotate keys regularly

## 📚 Resources

- [OpenAI API Documentation](https://platform.openai.com/docs)
- [Fine-tuning Guide](https://platform.openai.com/docs/guides/fine-tuning)
- [Vision API Guide](https://platform.openai.com/docs/guides/vision)

## 📝 License

MIT

## 👤 Author

Your Name

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!
