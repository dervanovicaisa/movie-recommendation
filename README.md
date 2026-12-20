# TRACKMOVIE

**TRACKMOVIE** is a movie and TV series tracking and recommendation web application built with Laravel. It allows users to manage their watchlists, track their watching progress, discover new series, and receive personalized recommendations based on their interests.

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
- MySQL/PostgreSQL compatibility can be configured through Laravel database settings
- Bootstrap 4
- HTML5
- CSS3
- JavaScript
- TVmaze API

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
cp .env.example .env
```

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure the database

For SQLite, create the database file if it does not exist:

```bash
touch database/database.sqlite
```

Configure `.env`:

```env
DB_CONNECTION=sqlite
```

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Start the application

```bash
npm run dev
```

In another terminal:

```bash
php artisan serve
```

Open the application at:

`http://127.0.0.1:8000`

## External API

TRACKMOVIE uses the [TVmaze API](https://www.tvmaze.com/api) to retrieve TV series information.

No API key is required for the endpoints used by this project.

## Project Structure

```text
app/
 ├── Http/Controllers/
 │    └── MovieController.php
 └── Models/
      ├── User.php
      ├── Watchlist.php
      ├── MovieGenres.php
      └── MovieType.php

resources/
 └── views/
      ├── layouts/
      └── site/

public/
 └── assets/
      └── css/

database/
 └── migrations/
```

## Author

Developed as a Laravel web application project.

## License

This project is intended for educational and demonstration purposes.
