Integrative Programming
Academic Dashboard System
IT15 Final Project Developed by Laica Onggao

A high-performance academic management dashboard built with a modern full-stack architecture. This system provides real-time visualization of student data, enrollment trends, and integrated weather forecasting for campus management.

Key Features
Live Dashboard Stats: Instant overview of total students and active courses.

Interactive Visualizations:

Line Chart: Attendance patterns over time.

Pie Chart: Program distribution across 20+ courses.

Bar Chart: Monthly enrollment trends.

Real-time Weather: Integrated OpenWeatherMap API providing live updates for Tagum City.

Student Directory: A searchable, filterable modal displaying the full student database.

Secure Authentication: JWT-based login system with protected API routes.

Tech Stack
Frontend
React (TypeScript)

Tailwind CSS (Advanced glassmorphism and animations)

Chart.js (Data visualization)

Lucide React (Iconography)

Axios (API handling)

Backend
Laravel 10/11

MySQL

Eloquent ORM

Installation & Setup
1. Backend Setup (Laravel)
Bash
# Clone the repository
git clone [your-repo-link]

# Install dependencies
composer install

# Configure environment
cp .env.example .env
php artisan key:generate

# Run migrations and seeders
php artisan migrate --seed

# Start the server
php artisan serve
2. Frontend Setup (React)
Bash
# Install npm packages
npm install

# Start the development server
npm run dev

System Architecture
The application follows an Integrative Programming approach by connecting a decoupled React Single Page Application (SPA) with a Laravel REST API. Data flow is secured via JSON Web Tokens (JWT) and styled using a utility-first CSS framework to ensure a responsive and professional user interface.