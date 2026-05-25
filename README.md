# 🎬 iMovies Control Panel

A powerful Laravel-based media management system that automatically synchronizes movies, cast data, trailers, and streaming links using the TMDB API.

---

# 🚀 Features

## 🎥 TMDB Deep Synchronization

Automatically fetch and synchronize:

- Movie metadata
- Posters & backdrops
- Genres
- Ratings & popularity
- Release dates
- Trailers & videos
- Full cast lists
- Actor profile images

Using custom Laravel Artisan commands.

---

## 👥 Advanced Actor Relationships

Implements a robust Many-to-Many Relationship structure between movies and actors.

### Includes:
- Character names
- Cast billing order
- Actor reuse across movies
- Efficient pivot table architecture

---

## 🔗 Automated Streaming Links

Automatically generates streaming URLs using:

```txt
https://vidlink.pro/movie/{tmdb_id}
```

---

## 📊 Dynamic Admin Dashboard

Interactive admin dashboard powered by:

- AdminLTE
- Bootstrap 5
- SortableJS

### Dashboard Widgets

- Movie Statistics
- Actor Analytics
- Blog Performance
- Ad Revenue Tracking
- Recent Sync Logs
- Trending Movies
- Relationship Tables

---

## 📰 Blog & Content Management

Integrated blog management system for:

- Movie news
- Reviews
- SEO articles
- Featured content
- Homepage banners

---

## 📢 Advertisement Management

Manage advertisements directly from the admin panel.

### Features:
- Banner ads
- Popup ads
- Sidebar ads
- Impression tracking
- Click analytics
- Revenue monitoring

---

# 🛠 Tech Stack

| Category | Technology |
|---|---|
| Framework | Laravel 11.x |
| Language | PHP 8.2+ |
| Database | MySQL |
| Frontend | Bootstrap 5 |
| Dashboard | AdminLTE |
| Drag & Drop | SortableJS |
| API | TMDB API v3 |

---

# 📦 Installation Guide

## 1️⃣ Clone Repository

```bash
git clone https://github.com/yourusername/imovies-cms.git

cd imovies-cms
```

---

## 2️⃣ Install Dependencies

### PHP Dependencies

```bash
composer install
```

### Node Dependencies

```bash
npm install
npm run dev
```

---

## 3️⃣ Environment Setup

```bash
cp .env.example .env

php artisan key:generate
```

---

## 4️⃣ Configure Database

Update your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=imovies
DB_USERNAME=root
DB_PASSWORD=
```

---

## 5️⃣ Configure TMDB API

Add your TMDB API token:

```env
TMDB_TOKEN=your_tmdb_api_token
```

TMDB API:
https://www.themoviedb.org/settings/api

---

## 6️⃣ Run Database Migration

```bash
php artisan migrate
```

Optional:

```bash
php artisan db:seed
```

---

## 7️⃣ Create Storage Link

```bash
php artisan storage:link
```

---

## 8️⃣ Start Development Server

```bash
php artisan serve
```

Visit:

```txt
http://127.0.0.1:8000
```

---

# 🎬 Available Artisan Commands

## Sync Popular Movies

```bash
php artisan movies:sync popular
```

---

## Sync Trending Today

```bash
php artisan movies:sync day
```

---

## Sync Trending Weekly

```bash
php artisan movies:sync week
```

---

## Sync Upcoming Movies

```bash
php artisan movies:sync upcoming
```

---

## Sync Top Rated Movies

```bash
php artisan movies:sync top
```

---

# 🏗 Database Structure

## Movies Table

Stores:

- TMDB IDs
- Titles
- Posters
- Backdrops
- Ratings
- Genres
- Runtime
- Video URLs

---

## Actors Table

Stores:

- Actor names
- Profile images
- TMDB IDs
- Biographies

---

## actor_movie Pivot Table

| Column | Description |
|---|---|
| actor_id | Related actor |
| movie_id | Related movie |
| character_name | Character played |
| order | Billing order |

---

# 📈 Dashboard Features

## Widgets Included

### 🎬 Movie Statistics
- Total movies
- Trending movies
- Average ratings

### 👥 Actor Analytics
- Most featured actors
- Cast appearances

### 📢 Advertisement Reports
- Click tracking
- Revenue reports

### 📰 Blog Analytics
- Most viewed posts
- Traffic summaries

### 🔄 Recent Synchronizations
- Latest imported movies
- Sync logs

---

# 📂 Storage Structure

```txt
storage/app/public/
├── movies/
├── actors/
├── banners/
```

---

# 🔒 Security Recommendations

- Use HTTPS
- Hide API keys
- Enable rate limiting
- Use Laravel validation
- Protect admin routes with middleware
- Use queued jobs for heavy syncing

---

# 🚀 Future Improvements

Planned features:

- TV Show synchronization
- Multi-language support
- Watchlist system
- User accounts
- Subscription system
- AI-generated movie summaries
- Advanced SEO tools
- Trailer auto-import
- Streaming server management

---

# 🤝 Contributing

Contributions are welcome.

## Steps

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push branch
5. Open Pull Request

---

# 📝 License

This project is licensed under the MIT License.

---

# ❤️ Credits

- Laravel Framework
- TMDB API
- Bootstrap
- AdminLTE
- SortableJS

---

# ⭐ Support The Project

If you like this project:

- ⭐ Star the repository
- 🍴 Fork the project
- 🛠 Contribute improvements
- 📢 Share with others