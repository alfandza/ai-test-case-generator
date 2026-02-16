# AI Test Case Generator - Docker Setup

## 📦 What You Need

1. **Docker** - [Install Docker](https://docs.docker.com/get-docker/)
2. **Docker Compose** - Usually comes with Docker Desktop
3. **OpenAI API Key** - Get it from [OpenAI Platform](https://platform.openai.com/api-keys)

---

## 🚀 Quick Start (3 Simple Steps!)

### Step 1: Setup Your Files

Make sure all these files are in the same folder:
```
your-project-folder/
├── Dockerfile
├── docker-compose.yml
├── index.html
└── openai.php
```

### Step 2: Add Your OpenAI API Key

Open `openai.php` and replace this line:
```php
define('OPENAI_API_KEY', 'your-openai-api-key-here');
```

With your actual API key:
```php
define('OPENAI_API_KEY', 'sk-proj-xxxxxxxxxxxxx');
```

### Step 3: Run Docker

Open terminal/command prompt in your project folder and run:

```bash
# Build and start the container
docker-compose up -d

# That's it! 🎉
```

---

## 🌐 Access Your Application

Open your browser and go to:
- **http://localhost:8080**

You should see the AI Test Case Generator interface!

---

## 📋 Useful Docker Commands

```bash
# Start the application
docker-compose up -d

# Stop the application
docker-compose down

# View logs
docker-compose logs -f

# Restart the application
docker-compose restart

# Rebuild after code changes
docker-compose up -d --build

# Check if container is running
docker ps
```

---

## 🔧 Troubleshooting

### Issue: "Port 8080 is already in use"

**Solution:** Change the port in `docker-compose.yml`:
```yaml
ports:
  - "8081:80"  # Change 8080 to any available port
```

### Issue: "Cannot connect to OpenAI API"

**Solutions:**
1. Check your API key is correct in `openai.php`
2. Make sure you have internet connection
3. Check OpenAI API status: https://status.openai.com/

### Issue: "403 Forbidden" or "File not found"

**Solution:** Rebuild the container:
```bash
docker-compose down
docker-compose up -d --build
```

### Issue: Changes to code not reflecting

**Solution:** The files are mounted as volumes, so changes should reflect immediately. If not:
```bash
docker-compose restart
# Or force rebuild:
docker-compose up -d --build
```

---

## 🛑 Stop and Remove Everything

```bash
# Stop and remove containers
docker-compose down

# Remove containers and images
docker-compose down --rmi all

# Remove everything including volumes
docker-compose down -v --rmi all
```

---

## 🎯 Production Deployment

For production, you might want to:

1. **Use environment variables for API key:**

Create a `.env` file:
```env
OPENAI_API_KEY=sk-proj-xxxxxxxxxxxxx
```

Update `docker-compose.yml`:
```yaml
environment:
  - OPENAI_API_KEY=${OPENAI_API_KEY}
```

Update `openai.php`:
```php
define('OPENAI_API_KEY', getenv('OPENAI_API_KEY'));
```

2. **Use a proper domain with HTTPS:**
- Add Nginx reverse proxy
- Use Let's Encrypt for SSL certificate

3. **Change port to 80:**
```yaml
ports:
  - "80:80"
```

---

## ✅ Verify Installation

Test if everything is working:

1. **Check container is running:**
```bash
docker ps
```
You should see `ai-testcase-generator` running.

2. **Test the API endpoint:**
Visit: http://localhost:8080/openai.php
You should see a JSON response with status information.

3. **Generate test cases:**
- Open http://localhost:8080
- Fill in Feature Name and Description
- Click "Generate Test Cases"
- Should see generated test cases!

---

## 📞 Need Help?

If you encounter any issues:
1. Check the logs: `docker-compose logs -f`
2. Make sure Docker is running: `docker --version`
3. Verify your OpenAI API key is valid
4. Check if port 8080 is available

---

**That's it! You now have a fully working AI Test Case Generator running in Docker! 🎉**
