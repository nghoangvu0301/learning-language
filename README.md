web learning language

A full-stack web application for learning English and Chinese vocabulary with interactive exercises, writing practice, and listening lessons.

## Features

### 🇬🇧 English Module
- **Vocabulary Management** — Add, edit, delete vocabulary with meanings, example sentences, and pronunciations
- **Fill-in-the-Blank Exercises** — Auto-generated exercises from your vocabulary list
- **Multiple Choice Questions (MCQ)** — Interactive MCQ with instant scoring
- **Writing Practice** — Write sentences using target vocabulary with AI-powered evaluation
- **Listening Lessons** — Structured listening exercises with comprehension checks
- **Text-to-Speech** — Pronunciation support via browser Speech API
- **AI Extraction** — Extract vocabulary from any text using Google Gemini API
- **Dictionary Lookup** — Built-in dictionary integration

### 🇨🇳 Chinese Module
- **Chinese Vocabulary Management** — Characters, pinyin, tones, strokes, and radicals
- **MCQ Exercises** — Chinese-specific multiple choice questions
- **Stroke Order Reference** — Visual stroke order diagrams
- **Tone Practice** — Pronunciation and tone recognition
- **AI-Powered Character Extraction** — Extract Chinese characters from text

### 👤 Authentication & User Management
- **JWT Authentication** — Secure token-based auth with refresh tokens
- **Email Verification** — Verify email addresses for account security
- **Google OAuth** — Sign in with Google
- **Role-Based Access Control** — Admin dashboard with user management
- **Rate Limiting** — Throttle sensitive endpoints

### 🛠️ Admin Dashboard
- User management (CRUD, role assignment)
- Content moderation
- Statistics overview (user growth, activity logs)

## Tech Stack

| Layer | Technology |
|-------|-----------|
| **Backend** | Laravel 11 (PHP 8.2+) |
| **Frontend** | Blade templates, Vanilla JS, CSS3 |
| **Database** | MySQL |
| **Authentication** | JWT (tymon/jwt-auth), Laravel Sanctum |
| **AI Integration** | Google Gemini API |
| **Email** | Mailtrap (dev), SMTP (production) |
| **OAuth** | Google OAuth 2.0 |
| **Build Tool** | Vite |

## Requirements

- PHP 8.2+
- Composer
- MySQL 8.0+
- Vite / Laravel Mix (để biên dịch các asset CSS/JS nếu có)
- Redis (Tùy chọn, dùng cho Caching/Queue)

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/your-username/tieng-anh-app.git
cd tieng-anh-app
```

### 2. Install dependencies

```bash
composer install
npm install && npm run build
```

### 3. Environment setup

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials and API keys:

| Variable | Description |
|----------|-------------|
| `DB_DATABASE` | MySQL database name |
| `DB_USERNAME` | MySQL username |
| `DB_PASSWORD` | MySQL password |
| `GEMINI_API_KEY` | Google Gemini API key (get from [Google AI Studio](https://aistudio.google.com/)) |
| `GOOGLE_CLIENT_ID` | Google OAuth client ID (get from [Google Cloud Console](https://console.cloud.google.com/)) |
| `GOOGLE_CLIENT_SECRET` | Google OAuth client secret |

### 4. Generate JWT secret

```bash
php artisan jwt:secret
```

### 5. Run migrations and seed

```bash
php artisan migrate --seed
```

### 6. Start the development server

```bash
php artisan serve
npm run dev
```

Visit `http://127.0.0.1:8000` in your browser.

## Project Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/            # Admin dashboard controllers
│   │   ├── Api/
│   │   │   ├── Admin/        # Admin API controllers
│   │   │   ├── Auth/         # Authentication API controllers
│   │   │   ├── Chinese/      # Chinese module API controllers
│   │   │   └── ...           # Other API controllers
│   │   └── WebAuthController # Web authentication
│   ├── Middleware/
│   │   ├── AdminMiddleware   # Admin role check
│   │   ├── JwtAuthWeb        # JWT auth for web routes
│   │   └── CheckPermission   # Permission check
│   └── Requests/             # Form request validation
├── Models/                   # Eloquent models
├── Services/                 # Business logic layer
│   ├── English/              # English module services
│   └── Chinese/              # Chinese module services
└── Notifications/            # Email notifications

database/
├── migrations/               # Database migrations
└── seeders/                  # Database seeders

resources/
├── views/                    # Blade templates
│   ├── auth/                 # Login/register views
│   ├── admin/                # Admin dashboard views
│   ├── vocabulary/           # English module views
│   └── chinese/              # Chinese module views
├── js/                       # JavaScript modules
│   ├── core/                 # Core utilities (API client, auth, helpers)
│   ├── english/              # English module JS
│   └── chinese/              # Chinese module JS
└── css/                      # Stylesheets

routes/
├── api.php                   # API routes (English + Chinese)
├── api/english.php           # English module API routes
├── api/chinese.php           # Chinese module API routes
└── web.php                   # Web routes

tests/
├── Unit/
│   ├── English/              # English module unit tests
│   └── Chinese/              # Chinese module unit tests
└── ...
```

## API Endpoints

### Authentication
| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/api/auth/register` | Register a new user |
| POST | `/api/auth/login` | Login |
| POST | `/api/auth/logout` | Logout (auth required) |
| POST | `/api/auth/refresh` | Refresh JWT token |
| GET | `/api/auth/me` | Get current user |

### English Module (auth required)
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET/POST | `/api/english/vocabulary` | List / Create vocabulary |
| GET/PUT/DELETE | `/api/english/vocabulary/{id}` | Read / Update / Delete |
| POST | `/api/english/vocabulary/extract` | AI vocabulary extraction |
| POST | `/api/english/exercise/generate` | Generate exercises |
| POST | `/api/english/exercise/submit` | Submit exercise answers |
| POST | `/api/english/writing/submit` | Submit writing practice |

### Chinese Module (auth required)
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET/POST | `/api/chinese/vocabulary` | List / Create Chinese vocab |
| GET/PUT/DELETE | `/api/chinese/vocabulary/{id}` | Read / Update / Delete |
| POST | `/api/chinese/exercise/generate` | Generate Chinese exercises |
| POST | `/api/chinese/exercise/submit` | Submit Chinese exercise answers |

### Admin (admin role required)
| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/admin/stats/overview` | Dashboard statistics |
| GET | `/api/admin/stats/user-growth` | User growth data |
| GET | `/api/admin/stats/activities` | Activity logs |

## Testing

```bash
# Run all tests
php artisan test

# Run specific test suites
php artisan test --filter=English
php artisan test --filter=Chinese
php artisan test --filter=Auth
```

## Security

- JWT tokens with configurable TTL and refresh window
- Token blacklisting on logout
- Rate limiting on auth endpoints (5 requests/minute on refresh)
- Admin middleware with role verification
- Form request validation on all inputs
- SQL injection protection via Eloquent ORM
- XSS protection via Blade templating
- CSRF protection on web routes

## Deployment

1. Set `APP_ENV=production` and `APP_DEBUG=false` in `.env`
2. Regenerate keys: `php artisan key:generate` and `php artisan jwt:secret`
3. Create new API keys (Gemini, Google OAuth) for production
4. Run migrations: `php artisan migrate --force`
5. Optimize: `php artisan optimize`
6. Set up a web server (Nginx/Apache) pointing to `public/` directory

## License

[MIT](LICENSE)
