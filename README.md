# TrackMyLGA - Local Governance Transparency Portal

A lightweight, mobile-first web application that promotes budget accountability and transparency at the local government level. Citizens can view budget allocations by Local Government Area (LGA) and anonymously submit photos of government projects to track their progress.

## Features

### 🎯 Core Functionality
- **Budget Transparency**: View detailed budget allocations for each LGA across categories
- **Project Tracking**: Browse government projects with status, timeline, and allocated budget
- **Anonymous Submissions**: Securely upload photos of project progress without personal identification
- **Mobile-First Design**: Optimized for low-bandwidth feature phones and slow networks
- **Automatic Image Compression**: PHP GD library compresses images to save data bundles

### 🛡️ Security & Privacy
- **Session-Based Anonymous Tracking**: No personal data collected
- **CSRF Protection**: Token-based request validation
- **Secure File Upload**: Validation of file types, sizes, and MIME types
- **Secure Image Processing**: Safe handling of user uploads with GD library

## Technology Stack

| Component | Technology |
|-----------|-----------|
| Backend | PHP 8.1+ |
| Database | MySQL 8.0 (Production) / SQLite (Development) |
| Frontend | Vanilla JavaScript (no dependencies) |
| Styling | CSS3 (Mobile-first responsive) |
| Image Processing | PHP GD Library |
| Container | Docker & Docker Compose |
| Compression | Automatic image resizing and optimization |

## Project Structure

```
trackMyLGA/
├── .github/
│   └── copilot-instructions.md
├── config/
│   └── config.php                 # Configuration & constants
├── database/
│   ├── schema.sql                # Database schema
│   └── trackmylga.sqlite         # SQLite database (dev)
├── src/
│   ├── Database.php              # Database handler
│   ├── SessionHandler.php        # Session management
│   └── ImageHandler.php          # Image processing & compression
├── public/
│   ├── index.php                 # Router & bootstrap
│   ├── api/
│   │   ├── lgas.php              # LGA endpoints
│   │   ├── projects.php          # Projects endpoints
│   │   ├── photos.php            # Photo upload/retrieval
│   │   └── check_db.php          # Database status
│   ├── pages/
│   │   └── index.php             # Main dashboard
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css         # Mobile-first styles
│   │   └── js/
│   │       └── app.js            # Client-side logic
├── uploads/
│   ├── [image files]             # Compressed images
│   ├── thumbnails/               # Thumbnail images
│   └── temp/                     # Temporary uploads
├── sessions/                     # Session storage
├── .htaccess                     # Apache routing
├── Dockerfile                    # Container configuration
├── docker-compose.yml            # Multi-container setup
└── README.md                     # This file
```

## Database Schema

### Tables
- **lgas**: Local Government Areas with budget allocations
- **projects**: Government projects with timeline and status
- **project_photos**: Citizen-submitted photos of project progress
- **budget_history**: Historical budget allocation records

## Getting Started

### Prerequisites
- Docker & Docker Compose installed
- Git

### Installation

1. **Clone the repository**
```bash
git clone <repository-url>
cd trackMyLGA
```

2. **Build and start containers**
```bash
docker-compose up --build
```

3. **Initialize database** (automatic on first run)
```bash
curl -X POST http://localhost:8080/api/check-db
```

4. **Access the application**
Open your browser and navigate to:
```
http://localhost:8080
```

### Development Setup (Without Docker)

1. **Install PHP**
```bash
# Ubuntu/Debian
sudo apt-get install php php-gd php-sqlite3 php-mysql

# macOS
brew install php
```

2. **Start development server**
```bash
cd public
php -S localhost:8000
```

3. **Access at**: `http://localhost:8000`

## API Endpoints

### Get All LGAs
```http
GET /api/lgas
```

Response:
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "name": "Ikeja",
      "state": "Lagos",
      "budget_allocation": 500000000,
      "project_count": 12
    }
  ],
  "total_lgas": 37
}
```

### Get Projects by LGA
```http
GET /api/projects?lga_id=1
```

### Get Photos for Project
```http
GET /api/photos?project_id=1
```

### Upload Photo
```http
POST /api/photos/upload
Content-Type: multipart/form-data

photo: <image file>
project_id: 1
description: Project status description
csrf_token: <token from page>
```

## Image Compression

The application automatically processes all uploaded images:

| Operation | Dimension | Quality |
|-----------|-----------|---------|
| Thumbnail | 200x200px | N/A |
| Main Image | Max 1920x1080 | 85% JPEG |
| File Limit | 5MB max | - |

**Benefits**:
- Reduced data usage for mobile users
- Faster page loads
- Consistent image dimensions

## Configuration

Edit `config/config.php` to customize:

```php
// Database
define('DB_TYPE', 'mysql');      // 'mysql' or 'sqlite'
define('DB_HOST', 'db');
define('DB_NAME', 'trackmylga');

// Upload limits
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5MB

// Image processing
define('MAX_IMAGE_WIDTH', 1920);
define('MAX_IMAGE_HEIGHT', 1080);
define('IMAGE_QUALITY', 85);

// Session
define('SESSION_LIFETIME', 86400 * 7); // 7 days
```

## Security Considerations

### Data Privacy
- ✅ No personal information collected
- ✅ Anonymous session identifiers
- ✅ Sessions expire after 7 days
- ✅ No cookies tracking

### Input Validation
- ✅ CSRF token validation on all POST requests
- ✅ File type and MIME type validation
- ✅ File size restrictions (5MB)
- ✅ SQL prepared statements (PDO)
- ✅ HTML entity encoding on output

### File Security
- ✅ Images validated before processing
- ✅ Original uploads not directly served
- ✅ Upload directory protected via .htaccess
- ✅ Unique filenames to prevent collision

## Performance Optimization

### For Low-Bandwidth Networks
- Mobile-first responsive design (minimal CSS)
- Automatic image compression and resizing
- Lazy loading of images (client-side)
- Minimal JavaScript dependencies
- Efficient database indexing

### Caching Strategy
- Browser caching for static assets
- Database query optimization
- Thumbnail generation for gallery views

## Browser Support

- ✅ Chrome/Chromium (latest)
- ✅ Firefox (latest)
- ✅ Safari (latest)
- ✅ Edge (latest)
- ✅ Opera (latest)
- ✅ Basic mobile browsers (Android 5+, iOS 12+)

## Troubleshooting

### Database Connection Error
```bash
# Check if MySQL container is running
docker-compose ps

# View container logs
docker-compose logs db
```

### Permission Denied (uploads)
```bash
# Fix upload directory permissions
docker-compose exec php-app chmod -R 755 /var/www/html/uploads
```

### Images Not Uploading
1. Check `config/config.php` - `MAX_UPLOAD_SIZE`
2. Verify GD library is installed: `docker-compose exec php-app php -m | grep gd`
3. Check upload directory permissions

### Session Issues
```bash
# Clear sessions
docker-compose exec php-app rm -rf /var/www/html/sessions/*
```

## Development

### Running Tests
```bash
# Check database connectivity
curl -X POST http://localhost:8080/api/check-db

# List all LGAs
curl http://localhost:8080/api/lgas

# List projects for LGA 1
curl http://localhost:8080/api/projects?lga_id=1
```

### Adding Sample Data

Connect to the database:
```bash
docker-compose exec db mysql -u trackuser -p trackmylga
```

Insert sample LGA:
```sql
INSERT INTO lgas (name, state, budget_allocation) 
VALUES ('Ikeja', 'Lagos', 500000000);
```

## Deployment

### Production Checklist
- [ ] Set `APP_DEBUG = false` in `config/config.php`
- [ ] Use environment variables for sensitive data
- [ ] Enable HTTPS (`COOKIE_SECURE = true`)
- [ ] Set appropriate file permissions
- [ ] Configure automatic backups
- [ ] Set up error logging
- [ ] Review and update database credentials
- [ ] Test on production database

### Environment Variables
```bash
DB_TYPE=mysql
DB_HOST=mysql.example.com
DB_NAME=trackmylga
DB_USER=trackuser
DB_PASS=secure_password
APP_DEBUG=false
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Commit changes
4. Push to the branch
5. Create a Pull Request

## License

This project is released under the MIT License. See LICENSE file for details.

## Support

For issues, questions, or suggestions:
- Open an issue on GitHub
- Contact the development team
- Check existing documentation

## Roadmap

### Phase 1 (Current)
- ✅ Basic budget transparency
- ✅ Project tracking
- ✅ Anonymous photo submissions
- ✅ Mobile-first UI

### Phase 2
- [ ] Advanced filtering and search
- [ ] Budget analytics and charts
- [ ] Community comments (moderated)
- [ ] Admin dashboard for verifiers
- [ ] Multi-language support

### Phase 3
- [ ] Mobile app (React Native)
- [ ] Real-time notifications
- [ ] AI-powered image analysis
- [ ] Integration with government APIs

## Credits

Developed with a commitment to transparency and civic engagement in local governance.

---

**Last Updated**: June 2024  
**Version**: 1.0.0  
**Status**: Production Ready
