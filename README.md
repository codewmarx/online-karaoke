Online Karaoke

A web application that allows users to create and join karaoke rooms using a room code.
Participants in a room can interact, queue songs, and play karaoke videos sourced from YouTube.

This project focuses on a clean backend architecture built with PHP and Supabase, alongside a modular JavaScript frontend.

Status

Work in progress.

Core routing, room validation, and project architecture are implemented.
Real-time room interaction and karaoke playback features are under development.

Stack

Backend
PHP
Supabase (PostgreSQL via REST API)

Frontend
Vanilla JavaScript (ES modules)
Tailwind CSS

Infrastructure
Apache (.htaccess routing)
Composer
dotenv configuration

Clone the repository.

git clone https://github.com/yourusername/online-karaoke.git

Install dependencies.

composer install

Create an environment file.

cp .env.example .env

Configure the Supabase credentials in .env.

Run the project using Apache (XAMPP or similar):

http://localhost/online-karaoke
Environment Variables

Example configuration:

APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost/online-karaoke

SUPABASE_URL=https://your-project-id.supabase.co
SUPABASE_ANON_KEY=your-supabase-anon-key
SUPABASE_SERVICE_ROLE_KEY=your-service-role-key

Planned Features

Room chat
Song queue management
YouTube karaoke search
Synchronized playback across room participants
User presence tracking