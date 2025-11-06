# Lie After Lie

A platform for tracking personal lies privately with an anonymous public confession feed and community voting.

## Project Overview

Lie After Lie is a Black Mirror-inspired application that combines dystopian self-awareness with practical self-improvement. It consists of two main components:

### 1. Private Diary
- Log your lies privately with detailed context
- Track what you said vs. the actual truth
- Record who you lied to and why
- Categorize lies: white lies, omissions, exaggerations, fabrications
- Analytics dashboard showing patterns and frequency
- Streak tracking for self-improvement

### 2. Public Feed
- Share lies anonymously from your private diary
- Community voting system:
  - 👥 Relatable
  - 😇 Harmless
  - 🚩 Fucked Up
  - 🎭 Creative
  - 🤝 "I've told this lie too"
- Comments and discussions
- Multiple sorting options (Hot, Top, Most Relatable, Most Controversial)
- Screenshot-worthy confessions for social sharing

## Tech Stack

- **Backend**: Laravel 12
- **Frontend**: Vue 3 + Vite
- **CMS**: Statamic (for static content)
- **Database**: MySQL 8.0
- **Caching**: Redis
- **Authentication**: Laravel Sanctum
- **Containerization**: Docker + Docker Compose

## Features

### Phase 1 (MVP)
- ✅ User authentication
- ✅ Private lie logging (CRUD)
- ✅ Basic categories
- ✅ Public anonymous posting
- ✅ Voting system (4 vote types)
- ✅ Simple feed (sort by: new, top)
- ✅ Basic analytics dashboard

### Phase 2 (Planned)
- Comments system
- Advanced filtering/sorting
- Better analytics visualizations
- Moderation tools
- Mobile optimization
- Streak tracking

## Database Schema

### Tables
- **users** - Authenticated accounts
- **lie_categories** - Predefined lie types
- **lies** - User's private and public lies
  - Core content (lie told, truth, who to, reason)
  - Metadata (severity, timestamps, anonymization)
  - Engagement metrics (cached counts)
  - Moderation flags
- **votes** - Community voting
  - Vote types: relatable, harmless, fucked_up, creative, i_told_this
  - Unique constraint per user/lie/type
- **comments** - Discussion threads
  - Nested replies support
  - Anonymous commenting option
  - Moderation flags

## Installation

### Prerequisites
- Docker & Docker Compose
- Git

### Quick Start

1. **Clone the repository**
```bash
git clone https://github.com/Pinkello/LieAfterLie.git
cd LieAfterLie
```

2. **Copy environment file**
```bash
cp .env.example .env
```

3. **Update .env for Docker**
```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=lie_after_lie
DB_USERNAME=lie_user
DB_PASSWORD=lie_password

REDIS_HOST=redis
REDIS_PORT=6379
```

4. **Start Docker containers**
```bash
docker-compose up -d
```

5. **Install dependencies and setup**
```bash
# Enter app container
docker exec -it lie-after-lie-app bash

# Install PHP dependencies
composer install

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Seed categories (optional)
php artisan db:seed
```

6. **Access the application**
- Application: http://localhost:8000
- Frontend dev server: http://localhost:5173
- MySQL: localhost:3306
- Redis: localhost:6379

### Without Docker

1. **Install dependencies**
```bash
composer install
npm install
```

2. **Configure environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Setup database**
- Create MySQL database `lie_after_lie`
- Update .env with your database credentials
```bash
php artisan migrate
```

4. **Run development servers**
```bash
# Terminal 1: Laravel
php artisan serve

# Terminal 2: Vite
npm run dev
```

## Development

### Project Structure

```
├── app/
│   ├── Models/              # Eloquent models
│   ├── Http/Controllers/Api # API controllers
│   ├── Services/            # Business logic
│   └── Repositories/        # Data access layer
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── resources/
│   ├── js/
│   │   ├── components/      # Vue components
│   │   │   ├── lie/         # Lie logging components
│   │   │   ├── feed/        # Public feed components
│   │   │   ├── analytics/   # Dashboard components
│   │   │   ├── auth/        # Authentication
│   │   │   └── common/      # Shared components
│   │   ├── composables/     # Vue composables
│   │   ├── layouts/         # Layout components
│   │   ├── pages/           # Page components
│   │   ├── stores/          # Pinia stores
│   │   └── utils/           # Utility functions
│   └── views/               # Blade templates
├── content/                 # Statamic content
├── docker/                  # Docker configuration
│   ├── php/
│   └── mysql/
├── docker-compose.yml       # Docker services
└── Dockerfile               # App container image
```

### Useful Commands

```bash
# Laravel Artisan
php artisan make:model ModelName -mcr
php artisan migrate:fresh --seed
php artisan route:list
php artisan tinker

# NPM Scripts
npm run dev          # Start Vite dev server
npm run build        # Build for production
npm run lint         # Run ESLint

# Docker
docker-compose up -d             # Start all services
docker-compose down              # Stop all services
docker-compose logs -f app       # View app logs
docker exec -it lie-after-lie-app bash  # Enter app container
```

## Architecture Decisions

### Anonymization Strategy
- One-way hash per user for anonymous posts
- Cannot reverse-engineer identity from public posts
- Consistent anonymous ID per user for pattern detection

### Performance Optimization
- Cached engagement metrics on `lies` table
- Database indexes on frequently queried columns
- Redis for session and cache storage
- Pagination on public feed

### Security
- Laravel Sanctum for API authentication
- CSRF protection on forms
- SQL injection prevention via Eloquent ORM
- XSS protection via Vue template escaping
- Rate limiting on API endpoints
- Content moderation system

### Privacy
- Private lies never exposed in public API
- Anonymous posts use one-way hashing
- No IP tracking on public posts
- Soft deletes for user data removal

## Content Moderation

- Flag system for inappropriate content
- Auto-hide at flag threshold
- Human review queue for flagged items
- Clear content policy (no serious crimes)
- Moderator notes and actions tracking

## Success Metrics

This is a learning project focused on:
- Easy lie logging UX
- Standalone private diary value
- Engaging public feed
- Insightful analytics
- Personal usage validation

Monetization is not an immediate goal.

## Contributing

This is a personal learning project, but suggestions and feedback are welcome!

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

## License

This project is open-source under the MIT License.

## Credits

Built with:
- [Laravel](https://laravel.com)
- [Vue.js](https://vuejs.org)
- [Statamic](https://statamic.com)
- [Tailwind CSS](https://tailwindcss.com)
- [Chart.js](https://www.chartjs.org)

---

**Note**: This is a concept application for exploring self-awareness and honesty patterns. Use responsibly and never confess to actual crimes.
