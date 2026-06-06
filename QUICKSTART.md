# TrackMyLGA - Quick Start Guide

## 🚀 Getting Started in 5 Minutes

### Option 1: Docker Setup (Recommended)

1. **Start the application:**
```bash
bash scripts/start.sh
```

2. **Initialize sample data (optional):**
```bash
bash scripts/init-sample-data.sh
```

3. **Access the application:**
   - Open your browser: `http://localhost:8080`
   - View budget allocations for different LGAs
   - Browse projects and their status
   - Upload anonymous photos of project progress

### Option 2: Local Development (Without Docker)

#### Prerequisites
- PHP 8.1+
- PHP GD extension
- PHP SQLite extension (or MySQL)

#### Setup
```bash
# Navigate to project directory
cd trackMyLGA

# Start built-in PHP server
cd public
php -S localhost:8000

# Access at http://localhost:8000
```

---

## 📱 Using the Application

### Dashboard Features

1. **View LGAs**
   - See all Local Government Areas
   - View total budget allocation per LGA
   - See number of projects per LGA

2. **Browse Projects**
   - Filter by status (In Progress, Completed, Planned)
   - View project details:
     - Budget allocation
     - Timeline (start & completion dates)
     - Current status
     - Project description
   - See submitted photos from citizens

3. **Upload Project Photos**
   - Tap "Submit Project Status Photo"
   - Select an image from your device
   - Add optional description
   - Submit anonymously
   - Image is automatically compressed for low bandwidth

---

## 🛠️ Development

### Project Structure
```
trackMyLGA/
├── config/           → Configuration files
├── src/              → PHP classes (Database, Session, Image handlers)
├── public/           → Web root
│   ├── api/          → REST API endpoints
│   ├── pages/        → HTML pages
│   └── assets/       → CSS & JavaScript
├── database/         → Database schema & files
├── uploads/          → User-submitted images
└── scripts/          → Startup & initialization scripts
```

### Key Files

| File | Purpose |
|------|---------|
| `config/config.php` | Configuration & environment variables |
| `src/Database.php` | Database abstraction layer |
| `src/SessionHandler.php` | Anonymous session management |
| `src/ImageHandler.php` | Image compression & GD processing |
| `public/api/*.php` | REST API endpoints |
| `public/pages/index.php` | Main dashboard HTML |
| `public/assets/js/app.js` | Client-side application logic |
| `public/assets/css/style.css` | Mobile-first responsive styles |

---

## 🔧 API Endpoints

### GET /api/lgas
Returns all Local Government Areas
```bash
curl http://localhost:8080/api/lgas
```

### GET /api/projects?lga_id=1
Returns projects for specific LGA
```bash
curl http://localhost:8080/api/projects?lga_id=1
```

### GET /api/photos?project_id=1
Returns photos submitted for a project
```bash
curl http://localhost:8080/api/photos?project_id=1
```

### POST /api/photos/upload
Upload a photo for a project
```bash
curl -X POST \
  -F "photo=@image.jpg" \
  -F "project_id=1" \
  -F "description=Foundation work ongoing" \
  -F "csrf_token=<token>" \
  http://localhost:8080/api/photos/upload
```

---

## 🛡️ Security Features

✅ **Anonymous by Design**
- No personal information collected
- Session IDs are hashed
- Sessions expire automatically

✅ **Request Validation**
- CSRF token protection
- File type validation
- Size restrictions (5MB)
- MIME type verification

✅ **Database Security**
- Prepared statements (SQL injection prevention)
- Foreign key constraints
- Indexed queries for performance

✅ **Image Security**
- Validated before processing
- Compressed to save bandwidth
- Stored outside web root
- Unique filenames to prevent collision

---

## 📊 Image Compression

All uploaded images are automatically:
- **Resized**: Max 1920x1080 pixels
- **Compressed**: 85% JPEG quality
- **Thumbnails**: Generated at 200x200px
- **Optimized**: Reduces data usage for mobile users

---

## 🐳 Docker Commands

### View logs
```bash
docker-compose logs -f
```

### Stop containers
```bash
docker-compose down
```

### Rebuild after code changes
```bash
docker-compose up --build
```

### Access MySQL directly
```bash
docker-compose exec db mysql -u trackuser -p trackmylga
```

### Access PHP container
```bash
docker-compose exec php-app bash
```

---

## ❓ Troubleshooting

### Port 8080 already in use
Edit `docker-compose.yml` and change:
```yaml
ports:
  - "8081:80"  # Use 8081 instead
```

### Database connection error
```bash
# Check container status
docker-compose ps

# View database logs
docker-compose logs db

# Wait for MySQL to start
sleep 10 && curl http://localhost:8080/api/lgas
```

### Images not uploading
1. Check upload directory permissions:
   ```bash
   docker-compose exec php-app chmod -R 755 /var/www/html/uploads
   ```

2. Verify GD library:
   ```bash
   docker-compose exec php-app php -m | grep gd
   ```

### Clear all data and restart fresh
```bash
docker-compose down -v
docker-compose up --build
bash scripts/init-sample-data.sh
```

---

## 📚 Additional Resources

- **[Full README](README.md)** - Comprehensive documentation
- **[Database Schema](database/schema.sql)** - Database structure
- **[Configuration Guide](config/config.php)** - Settings reference
- **[API Documentation](README.md#api-endpoints)** - Full API reference

---

## 🎯 Next Steps

1. ✅ Start the application
2. ✅ Browse LGAs and projects
3. ✅ Test photo upload
4. ✅ Initialize sample data for more content
5. ✅ Customize configuration as needed
6. ✅ Deploy to production

---

## 📝 Notes

- The application is completely anonymous - no user accounts needed
- Photos are compressed automatically to save mobile data
- All data is encrypted in transit (HTTPS in production)
- Sessions expire after 7 days of inactivity

---

**Happy tracking!** 🎉
