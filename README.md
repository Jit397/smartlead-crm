# SmartLead CRM Dashboard

A full-stack lead management web application built with React.js and PHP (MVC pattern).

## 🚀 Features

- ✅ User Registration & Login with JWT Authentication
- ✅ Add, Edit, Delete Leads
- ✅ Filter Leads by Status (New, Contacted, Qualified, Converted)
- ✅ Analytics Dashboard with Charts
- ✅ Responsive UI (Mobile + Desktop)
- ✅ RESTful API Backend
- ✅ Secure Password Hashing (bcrypt)
- ✅ Input Validation & Sanitization
- ✅ CORS Handling
- ✅ Pagination for Performance
- ✅ Proper MVC Architecture

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Node.js 14.x or higher
- npm or yarn
- Apache/Nginx web server
- Composer (optional, for dependencies)

## 🛠️ Installation

### 1. Clone the Repository

```bash
git clone <your-repo-url>
cd smartlead-crm
```

### 2. Database Setup

```bash
# Import the database schema
mysql -u root -p < backend/database/schema.sql
```

Or manually create the database:

```sql
CREATE DATABASE smartlead_crm;
USE smartlead_crm;

-- Run the SQL from backend/database/schema.sql
```

### 3. Backend Configuration

Edit `backend/app/config/Database.php` with your database credentials:

```php
private $host = 'localhost';
private $db_name = 'smartlead_crm';
private $username = 'root';
private $password = 'your_password';
```

Change the JWT secret key in `backend/app/config/JWTConfig.php`:

```php
public static $secret_key = "your_strong_secret_key_here";
```

### 4. Configure Apache

If using Apache, create a virtual host or configure `.htaccess`:

```apache
<VirtualHost *:80>
    DocumentRoot "/path/to/smartlead-crm/backend/public"
    ServerName localhost
    
    <Directory "/path/to/smartlead-crm/backend/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

The `.htaccess` file is already provided in `backend/public/.htaccess`.

### 5. Frontend Setup

```bash
cd frontend

# Install dependencies
npm install

# Create .env file
cp .env.example .env

# Edit .env and set your API URL
# REACT_APP_API_URL=http://localhost/backend/public/api
```

### 6. Run the Application

#### Backend
Make sure your Apache/Nginx server is running and pointing to `backend/public` directory.

#### Frontend
```bash
cd frontend
npm start
```

The application will open at `http://localhost:3000`

## 📚 API Documentation

### Authentication Endpoints

#### Register User
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

#### Login User
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}

Response:
{
  "message": "Login successful",
  "token": "eyJ0eXAiOiJKV1QiLCJhbGci...",
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@example.com"
  }
}
```

#### Get Current User
```http
GET /api/auth/me
Authorization: Bearer <token>
```

### Lead Endpoints

#### Get All Leads
```http
GET /api/leads?page=1&limit=10&status=New
Authorization: Bearer <token>
```

#### Get Single Lead
```http
GET /api/leads/{id}
Authorization: Bearer <token>
```

#### Create Lead
```http
POST /api/leads
Authorization: Bearer <token>
Content-Type: application/json

{
  "name": "Jane Smith",
  "email": "jane@company.com",
  "phone": "1234567890",
  "company": "Tech Corp",
  "status": "New",
  "source": "Website",
  "notes": "Interested in premium plan"
}
```

#### Update Lead
```http
PUT /api/leads/{id}
Authorization: Bearer <token>
Content-Type: application/json

{
  "name": "Jane Smith",
  "email": "jane@company.com",
  "phone": "1234567890",
  "company": "Tech Corp",
  "status": "Contacted",
  "source": "Website",
  "notes": "Follow up next week"
}
```

#### Delete Lead
```http
DELETE /api/leads/{id}
Authorization: Bearer <token>
```

#### Get Analytics
```http
GET /api/leads/analytics
Authorization: Bearer <token>

Response:
{
  "analytics": [
    {
      "status": "New",
      "count": "15",
      "percentage": "30.00"
    },
    ...
  ]
}
```

## 🏗️ Project Structure

```
smartlead-crm/
├── backend/
│   ├── app/
│   │   ├── config/
│   │   │   ├── Database.php
│   │   │   └── JWTConfig.php
│   │   ├── controllers/
│   │   │   ├── AuthController.php
│   │   │   └── LeadController.php
│   │   ├── middleware/
│   │   │   ├── AuthMiddleware.php
│   │   │   └── CorsMiddleware.php
│   │   ├── models/
│   │   │   ├── User.php
│   │   │   └── Lead.php
│   │   └── routes/
│   │       └── api.php
│   ├── database/
│   │   └── schema.sql
│   └── public/
│       ├── index.php
│       └── .htaccess
├── frontend/
│   ├── public/
│   │   └── index.html
│   ├── src/
│   │   ├── components/
│   │   │   ├── Navbar.js
│   │   │   ├── Navbar.css
│   │   │   └── ProtectedRoute.js
│   │   ├── context/
│   │   │   └── AuthContext.js
│   │   ├── pages/
│   │   │   ├── Login.js
│   │   │   ├── Register.js
│   │   │   ├── Dashboard.js
│   │   │   ├── Leads.js
│   │   │   ├── LeadForm.js
│   │   │   ├── Analytics.js
│   │   │   └── Auth.css, Dashboard.css, Leads.css, LeadForm.css, Analytics.css
│   │   ├── services/
│   │   │   ├── api.js
│   │   │   ├── authService.js
│   │   │   └── leadService.js
│   │   ├── App.js
│   │   ├── App.css
│   │   ├── index.js
│   │   └── index.css
│   ├── package.json
│   └── .env.example
└── README.md
```

## 🗄️ Database Schema (ER Diagram)

```
┌─────────────────┐         ┌──────────────────┐
│     users       │         │      leads       │
├─────────────────┤         ├──────────────────┤
│ id (PK)         │─────┐   │ id (PK)          │
│ name            │     └──<│ user_id (FK)     │
│ email (UNIQUE)  │         │ name             │
│ password        │         │ email            │
│ created_at      │         │ phone            │
│ updated_at      │         │ company          │
└─────────────────┘         │ status (ENUM)    │
                            │ source           │
                            │ notes            │
                            │ created_at       │
                            │ updated_at       │
                            └──────────────────┘

Indexes:
- users.email (UNIQUE)
- leads.user_id
- leads.status
- leads.email
```

## 🔒 Security Features

- **Password Hashing**: bcrypt algorithm
- **JWT Authentication**: Secure token-based authentication
- **Input Sanitization**: htmlspecialchars and strip_tags
- **SQL Injection Protection**: PDO prepared statements
- **CORS Configuration**: Proper cross-origin handling
- **Protected Routes**: Middleware authentication
- **XSS Prevention**: Input/output sanitization

## 🎨 Pages

1. **Login/Register**: User authentication
2. **Dashboard**: Overview with stats and recent leads
3. **Leads List**: View all leads with filtering and pagination
4. **Add/Edit Lead**: Form for creating and updating leads
5. **Analytics**: Visual charts showing lead distribution

## 📱 Responsive Design

- Mobile-first approach
- Breakpoints for tablets and desktops
- Touch-friendly UI elements
- Optimized for all screen sizes

## 🚀 Deployment

### Backend Deployment

1. Upload backend files to your server
2. Configure database credentials
3. Set up virtual host
4. Ensure mod_rewrite is enabled
5. Set proper file permissions

### Frontend Deployment

```bash
cd frontend
npm run build
```

Deploy the `build` folder to your hosting service (Netlify, Vercel, etc.)

Update the API URL in production `.env`:
```
REACT_APP_API_URL=https://yourdomain.com/api
```

## 🧪 Testing

### Manual Testing Checklist

- [ ] User registration with validation
- [ ] User login with JWT token
- [ ] Protected routes redirect to login
- [ ] Create new lead
- [ ] Edit existing lead
- [ ] Delete lead with confirmation
- [ ] Filter leads by status
- [ ] Search leads
- [ ] Pagination works correctly
- [ ] Analytics charts display data
- [ ] Responsive on mobile devices

## 📝 Notes

- Default status values: New, Contacted, Qualified, Converted
- Pagination limit: 10 leads per page (configurable)
- JWT token expires in 1 hour (configurable)
- All API responses are in JSON format

## 🤝 Contributing

1. Fork the repository
2. Create your feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📄 License

This project is open-source and available under the MIT License.

## 👤 Author

Your Name - Full Stack Developer

## 🙏 Acknowledgments

- React.js
- PHP
- MySQL
- Recharts for analytics visualization
- React Icons

---

Made with ❤️ for SmartLead CRM
"# smartlead-crm" 
