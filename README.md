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
- **TVmaze API Integration** – Retrieve TV series information, genres, and posters.
- **AI Movie Assistant** – Get movie and TV series recommendations through an AI-powered conversational assistant.
- **Automatic Recommendation Sources** – The AI assistant considers the user's watchlist, Explore titles, and general recommendations.
- **Ollama Integration** – Run the AI assistant locally using the Ollama framework and the Llama 3.2 model.
- **Chat Management** – Start a new conversation or clear the current chat.
- **Responsive Design** – Interface adapted for different screen sizes.

## Recommendation System

TRACKMOVIE uses a hybrid recommendation approach that combines:

1. **Content-Based Filtering** – Analyzes the genres of titles in a user's watchlist.
2. **Collaborative Filtering** – Identifies potentially interesting titles from other users' watchlists.
3. **Cosine Similarity** – Measures similarity between users based on their genre preferences.
4. **Weighted Preferences** – Assigns different importance to titles depending on their watching status.
5. **TVmaze API** – Provides additional series recommendations when local watchlist data is insufficient.

## AI Assistant

TRACKMOVIE includes an AI-powered conversational assistant that helps users discover movies and TV series.

The assistant uses **Ollama** with the **Llama 3.2** model to generate recommendations locally.

### AI Assistant Features

- **Watchlist-Based Recommendations** – Suggests titles based on the user's personal watchlist and watching preferences.
- **Explore Recommendations** – Considers additional titles retrieved from the TVmaze API.
- **General Recommendations** – Provides recommendations based on user requests, genres, and preferences.
- **Automatic Source Selection** – Automatically considers available recommendation sources without requiring the user to select one manually.
- **Conversational Interaction** – Allows users to ask questions and receive recommendations in natural language.
- **New Chat** – Starts a new conversation and resets the displayed messages.
- **Clear Chat** – Clears the current conversation.

### AI Integration

The application communicates with a locally running Ollama instance through its HTTP API.

Configuration is stored in the `.env` file:

```env
OLLAMA_HOST=http://127.0.0.1:11434
OLLAMA_MODEL=llama3.2
```

The corresponding configuration is defined in `config/services.php`:

```php
'ollama' => [
    'host' => env('OLLAMA_HOST', 'http://127.0.0.1:11434'),
    'model' => env('OLLAMA_MODEL', 'llama3.2'),
],
```

### AI Security

- The assistant is available only to authenticated users.
- User-specific watchlist data is retrieved on the Laravel backend.
- The assistant receives only the recommendation context required to generate responses.
- The AI model does not have direct access to the application database.
- API communication is handled server-side.
- Request validation and rate limiting help protect the assistant endpoint.

## Technologies Used

- PHP 8.4
- Laravel 12
- SQLite
- Bootstrap 4
- HTML5
- CSS3
- JavaScript
- TVmaze API
- Ollama
- Llama 3.2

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

## External APIs and Services

### TVmaze API

TRACKMOVIE uses the [TVmaze API](https://www.tvmaze.com/api) to retrieve TV series information, genres, and poster images.

The API endpoints used in this project do not require an API key.

### Ollama

TRACKMOVIE uses [Ollama](https://ollama.com/) to run its AI assistant locally.

The assistant uses the Llama 3.2 model and communicates with Ollama through its local HTTP API.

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

### 6. Configure the AI assistant

Install Ollama from [ollama.com](https://ollama.com/).

Download the Llama 3.2 model:

```bash
ollama pull llama3.2
```

Start Ollama and configure the `.env` file:

```env
OLLAMA_HOST=http://127.0.0.1:11434
OLLAMA_MODEL=llama3.2
```

Make sure Ollama is running before using the AI assistant.

### 7. Start the application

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
│   │       ├── MovieController.php
│   │       └── MovieAssistantController.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Watchlist.php
│   │   ├── MovieGenres.php
│   │   └── MovieType.php
│   └── Services/
│       ├── MovieAssistantService.php
│       └── MovieRecommendationContext.php
├── config/
│   └── services.php
├── database/
│   ├── migrations/
│   └── database.sqlite
├── public/
│   └── assets/
│       ├── css/
│       │   └── components/
│       │       └── assistant.css
│       └── js/
│           └── assistant.js
├── resources/
│   └── views/
│       ├── layouts/
│       └── site/
│           └── assistant.blade.php
├── routes/
│   └── web.php
└── README.md
```

## Author

Developed as a Laravel web application project.

## License

This project is intended for educational and demonstration purposes.
