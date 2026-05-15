iMovies Control Panel
A Laravel-based Media Management System that synchronizes real-time movie data, cast information, and streaming links from the TMDB (The Movie Database) API.

🚀 Features
TMDB Deep Sync: Automatically fetches movie details, trailers, and full cast lists via a custom Artisan command.

Dynamic Dashboard: A SortableJS-powered dashboard with real-time statistics for movies, actors, and blog posts.

Automated Streaming Links: Generates vidlink.pro streaming URLs automatically for every synced movie.

Many-to-Many Relationships: Robust data structure linking movies and actors with pivot data (character names and cast order).

Ad Management: Integrated system for managing advertisements and tracking performance.

🛠 Tech Stack
Framework: Laravel 11.x

Database: MySQL

Frontend: Bootstrap 5, SortableJS, AdminLTE (Dashboard Template)

API: TMDB API v3

📦 Installation
01. Clone the repository:
  ```
git clone https://github.com/yourusername/imovies-cms.git
cd imovies-cms
  ```

02. Install dependencies:
composer install
    npm install && npm run dev
    ```

3.  **Environment Setup:**
    
```bash
    cp .env.example .env
    php artisan key:generate
    ```

4.  **Configure TMDB API:**
    Add your TMDB API key to the `.env` file:
    
```env
    TMDB_TOKEN=your_api_key_here
    ```

5.  **Database Migration:**
    
```bash
    php artisan migrate
    ```

6.  **create a symbolic link from source directory storage/app/public to target directory public/storage:**
php artisan storage:link

---

## 🎬 Commands

The project includes a flexible syncing command to keep your database updated.

| Command | Description |
| :--- | :--- |
| `php artisan movies:sync popular` | Syncs current top 20 popular movies (Default). |
| `php artisan movies:sync day` | Syncs trending movies for the last 24 hours. |
| `php artisan movies:sync week` | Syncs trending movies for the current week. |
| `php artisan movies:sync popular` | Syncs current top 20 popular movies (Default). |

---

## 🏗 Database Schema

The project utilizes a relational structure to minimize data duplication:

*   **Movies:** Stores metadata like `tmdb_id`, `vote_average`, and generated `video_url`.
*   **Actors:** Stores unique performer profiles to be reused across multiple movies.
*   **Actor_Movie (Pivot):** Connects actors to movies with specific metadata:
    *   `character_name`: The role played in that specific movie.
    *   `order`: The billing order (e.g., Lead actor = 0).

---

## 📈 Dashboard Layout

The dashboard is fully customizable. Admins can drag and drop cards to rearrange:
1.  **Movie Blog Views** (Chart)
2.  **Ad Performance** (Map)
3.  **Recent Movie-Actor Links** (Relationship Table)

---

## 📝 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.