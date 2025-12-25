# OpenAI GenAI Toolkit

A comprehensive Node.js toolkit for working with OpenAI's generative AI features including embeddings, fine-tuning, RAG (Retrieval-Augmented Generation), vision analysis, and AI-powered reminder agents.

## 📋 Prerequisites

- Node.js 16+ installed
- OpenAI API key
- Gmail account (for reminder agent)

## 🚀 Quick Start

1. **Install dependencies**:
   ```bash
   npm install
   ```

2. **Configure environment variables**:
   - Copy `.env.example` to `.env`
   - Add your OpenAI API key
   - Configure email settings for reminder agent

## 🛠️ Available Scripts

- `npm run embeddings` - Generate text embeddings
- `npm run finetune` - Fine-tune GPT models
- `npm run rag` - RAG system for PDF documents
- `npm run reminder` - AI-powered reminder agent
- `npm run vision` - Analyze images with GPT-4 Vision

## 📚 Features

### 1. Text Embeddings
Generate vector embeddings for semantic search and similarity analysis.
```bash
node embeddings.js "your text here"
```

### 2. Model Fine-Tuning
Fine-tune GPT models with custom training data.
```bash
node fine_tune_node.js
```

### 3. RAG System
Index PDF documents and answer questions using semantic search.
```bash
node rag_pdf.js index document.pdf
node rag_pdf.js query "your question"
```

### 4. Reminder Agent
Natural language reminder scheduling with email notifications.
```bash
node reminder_agent.js
```

### 5. Vision Analysis
Analyze images using GPT-4 Vision.
```bash
node vision.js image.jpg "what's in this image?"
```

## 📝 License

MIT

## 👤 Author

Your Name
