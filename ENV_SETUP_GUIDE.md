# 🔐 Environment Variables Setup Guide

## 📁 Project Structure

Your project folder should look like this:
```
your-project-folder/
├── .env                    # Your API key (NEVER commit this!)
├── .env.example           # Template file (safe to commit)
├── .gitignore             # Prevents .env from being committed
├── Dockerfile
├── docker-compose.yml
├── index.html
├── openai.php
└── README.md
```

---

## 🚀 Quick Setup (3 Steps)

### Step 1: Create `.env` File

In VSCode:
1. Click on "New File" in your project folder
2. Name it exactly: `.env` (with the dot at the beginning)
3. Add your OpenAI API key:

```env
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxxxxxxxxxx
```

**Important:** Replace `sk-proj-xxxxxxxxxxxxxxxxxxxxx` with your actual API key from OpenAI.

### Step 2: Verify `.gitignore` Exists

Make sure you have a `.gitignore` file with this content:
```
.env
```

This prevents your API key from being accidentally committed to Git!

### Step 3: Run Docker

```bash
docker-compose up -d
```

That's it! Docker will automatically load your API key from `.env` file.

---

## 🔄 How It Works

### Docker Method (Recommended)
- Docker Compose reads `.env` file automatically
- Passes `OPENAI_API_KEY` as environment variable to container
- PHP reads it using `getenv('OPENAI_API_KEY')`

### Direct PHP Method (Without Docker)
- PHP script reads `.env` file manually
- Parses the key and uses it
- Works on any PHP server (Apache, Nginx, built-in PHP server)

---

## 💻 VSCode Tips

### 1. Install DotENV Extension (Optional but Helpful)

In VSCode:
- Go to Extensions (Ctrl+Shift+X)
- Search for "DotENV"
- Install "DotENV" by mikestead
- This adds syntax highlighting for `.env` files

### 2. Create `.env` File Easily

**Method 1: Using Command Palette**
1. Press `Ctrl+Shift+P` (Windows/Linux) or `Cmd+Shift+P` (Mac)
2. Type "New File"
3. Name it `.env`

**Method 2: Using Terminal in VSCode**
1. Open terminal: `Ctrl+` ` (backtick)
2. Run:
```bash
touch .env
```
3. Edit the file and add your API key

### 3. View Hidden Files

If you can't see `.env` file in VSCode:
1. Go to Settings (Ctrl+,)
2. Search for "files.exclude"
3. Make sure `.env` is NOT in the exclude list

---

## 🔒 Security Best Practices

### ✅ DO:
- Keep `.env` file in `.gitignore`
- Use different API keys for development and production
- Share `.env.example` (without real keys) with your team
- Rotate API keys regularly

### ❌ DON'T:
- Commit `.env` file to Git
- Share `.env` file via email or messaging
- Hardcode API keys in your code
- Push API keys to public repositories

---

## 🧪 Testing Your Setup

### Test 1: Check if `.env` is loaded

Create a test file `test-env.php`:
```php
<?php
echo "API Key from ENV: " . getenv('OPENAI_API_KEY');
?>
```

Run:
```bash
docker-compose exec testcase-generator php /var/www/html/test-env.php
```

You should see your API key (first few characters).

### Test 2: Access the application

1. Open: http://localhost:8080/openai.php
2. You should see status: "Ready"
3. Try generating test cases from the main page

---

## 🔧 Troubleshooting

### Issue: "API key not found"

**Solution 1:** Make sure `.env` file exists in project root
```bash
ls -la .env
```

**Solution 2:** Restart Docker to reload environment variables
```bash
docker-compose restart
```

**Solution 3:** Rebuild container
```bash
docker-compose down
docker-compose up -d --build
```

### Issue: Can't see `.env` file in VSCode

**Solution:** Enable hidden files
- VSCode Settings → Search "files.exclude"
- Remove `.env` from exclude patterns

### Issue: `.env` file not working in Docker

**Solution:** Check `docker-compose.yml` has:
```yaml
env_file:
  - .env
environment:
  - OPENAI_API_KEY=${OPENAI_API_KEY}
```

---

## 📝 Example `.env` File

```env
# OpenAI API Configuration
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx

# Optional: Other configurations
# OPENAI_MODEL=gpt-4o-mini
# MAX_TOKENS=2000
```

---

## 🌍 Different Environments

### Development (.env)
```env
OPENAI_API_KEY=sk-proj-dev-xxxxx
```

### Production (.env.production)
```env
OPENAI_API_KEY=sk-proj-prod-xxxxx
```

Use different files:
```bash
# Development
docker-compose --env-file .env up -d

# Production
docker-compose --env-file .env.production up -d
```

---

## ✅ Verification Checklist

Before running your app:
- [ ] `.env` file exists in project root
- [ ] `.env` contains your OpenAI API key
- [ ] `.gitignore` includes `.env`
- [ ] `docker-compose.yml` has `env_file: - .env`
- [ ] `openai.php` reads from `getenv('OPENAI_API_KEY')`

---

**Your API key is now securely stored and won't be accidentally exposed!** 🔐
