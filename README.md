# TRACKMOVIE

TRACKMOVIE is a movie and TV series tracking and recommendation web application built with Laravel. It allows users to manage their watchlists, track their watching progress, discover new series, and receive personalized recommendations based on their interests.

## Features

- **User Authentication** – User registration and login.
- **Watchlist Management** – Add and manage movies and TV series.
- **Watch Status Tracking** – Organize content by status:
  - Watched
  - Watching
  - Want to Watch
  - Not Finished
- **Genre Management** – Store and organize genres associated with each title.
- **Personalized Recommendations** – Discover new series based on user preferences and watchlist activity.
- **Similarity-Based Recommendations** – Compare user interests using the Cosine Similarity algorithm.
- **Collaborative Filtering** – Use the watchlists of users with similar interests to find new recommendations.
- **TVmaze API Integration** – Retrieve TV series information and posters.
- **Responsive Design** – Interface adapted for different screen sizes.

## Recommendation System

TRACKMOVIE uses a hybrid recommendation approach that combines:

1. **Content-Based Filtering** – Analyzes the genres of titles in a user's watchlist.
2. **Collaborative Filtering** – Identifies potentially interesting titles from other users' watchlists.
3. **Cosine Similarity** – Measures similarity between users based on their genre preferences.
4. **Weighted Preferences** – Assigns different importance to titles depending on their watching status.
5. **TVmaze API** – Provides additional series recommendations when local watchlist data is insufficient.

## Technologies Used

- PHP 8.4
- Laravel 12
- SQLite
- Bootstrap 4
- HTML5
- CSS3
- JavaScript
- TVmaze API

## Database Structure

TRACKMOVIE uses an SQLite relational database consisting of four main tables: `users`, `watchlists`, `movie_types`, and `movie_genres`.

### 1. Users

Stores registered user information and authentication details.

| Column | Type | Description |
|---|---|---|
| id | Integer (PK) | Unique user identifier |
| name | Varchar | User's name |
| email | Varchar (Unique) | User's email address |
| email_verified_at | Datetime | Email verification timestamp |
| password | Varchar | Hashed password |
| is_admin | Integer | Indicates administrator privileges |
| remember_token | Varchar | Authentication remember token |
| created_at | Datetime | Record creation date |
| updated_at | Datetime | Last update date |

### 2. Watchlists

Stores movies and TV series added by users to their personal watchlists.

| Column | Type | Description |
|---|---|---|
| id | Integer (PK) | Unique watchlist entry identifier |
| movie_name | Varchar | Movie or TV series title |
| cover_photo | Varchar | Poster image URL |
| movie_type_id | Integer (FK) | References the watching status |
| user_id | Integer (FK) | References the user who added the title |
| tvmaze_id | Integer | External TVmaze identifier |
| created_at | Datetime | Record creation date |
| updated_at | Datetime | Last update date |

**Unique constraint:** The combination of `user_id` and `tvmaze_id` must be unique, preventing the same TVmaze title from being added multiple times by the same user.

### 3. Movie Types

Stores the available watching statuses.

| Column | Type | Description |
|---|---|---|
| id | Integer (PK) | Unique status identifier |
| type | Varchar | Watching status name |
| created_at | Datetime | Record creation date |
| updated_at | Datetime | Last update date |

Available statuses:

- Watched
- Not Finished
- Want to Watch
- Watching

### 4. Movie Genres

Stores genres associated with watchlist entries and users.

| Column | Type | Description |
|---|---|---|
| id | Integer (PK) | Unique genre record identifier |
| genre | Varchar | Genre name |
| movie_id | Integer (FK) | References a watchlist entry |
| user_id | Integer (FK) | References the user |
| created_at | Datetime | Record creation date |
| updated_at | Datetime | Last update date |

### Entity Relationships

The database uses the following relationships:

- One user can have multiple watchlist entries.
- One user can have multiple genre records.
- One movie type can be assigned to multiple watchlist entries.
- One watchlist entry can have multiple genre records.
- Each genre record belongs to one user and one watchlist entry.

### Database Relationship Diagram

```mermaid
erDiagram
    USERS ||--o{ WATCHLISTS : owns
    USERS ||--o{ MOVIE_GENRES : has
    MOVIE_TYPES ||--o{ WATCHLISTS : defines
    WATCHLISTS ||--o{ MOVIE_GENRES : contains

    USERS {
        integer id PK
        string name
        string email UK
        string password
        integer is_admin
    }

    WATCHLISTS {
        integer id PK
        string movie_name
        string cover_photo
        integer movie_type_id FK
        integer user_id FK
        integer tvmaze_id
    }

    MOVIE_TYPES {
        integer id PK
        string type
    }

    MOVIE_GENRES {
        integer id PK
        string genre
        integer movie_id FK
        integer user_id FK
    }
```

## External API

TRACKMOVIE uses the [TVmaze API](https://www.tvmaze.com/api) to retrieve TV series information, genres, and poster images.

The API endpoints used in this project do not require an API key.

## Installation and Setup

### 1. Clone the repository

```bash
git clone YOUR_REPOSITORY_URL
cd movie-recommendation
```

### 2. Install dependencies

```bash
composer install
npm install
```

### 3. Configure environment

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Configure the database

Create the SQLite database file if it does not exist:

```powershell
New-Item database/database.sqlite -ItemType File
```

Configure the `.env` file:

```env
DB_CONNECTION=sqlite
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Start the application

Run the frontend development server:

```bash
npm run dev
```

In another terminal, start Laravel:

```bash
php artisan serve
```

Open the application at:

`http://127.0.0.1:8000`

## Project Structure

```text
movie-recommendation/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── MovieController.php
│   └── Models/
│       ├── User.php
│       ├── Watchlist.php
│       ├── MovieGenres.php
│       └── MovieType.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── public/
│   └── assets/
│       └── css/
├── resources/
│   └── views/
│       ├── layouts/
│       └── site/
├── routes/
│   └── web.php
└── README.md
```

## Author

Developed as a Laravel web application project.

## License

This project is intended for educational and demonstration purposes.
