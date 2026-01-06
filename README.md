
# Laravel 12 CRUD Application

A simple and clean CRUD (Create, Read, Update, Delete) system built with **Laravel 12** and **Tailwind CSS 4**. This project demonstrates basic database operations using Eloquent ORM and modern frontend styling.

## 🚀 Features

- **Create Posts**: Add new posts to the database.
- **Read Posts**: View a list of all posts and individual post details.
- **Update Posts**: Edit existing posts.
- **Delete Posts**: Remove posts from the system.
- **Responsive Design**: Styled with Tailwind CSS for a modern look.

## 🛠 Tech Stack

- **Backend**: [Laravel Framework 12.x](https://laravel.com)
- **Frontend**: [Tailwind CSS 4.x](https://tailwindcss.com)
- **Build Tool**: [Vite](https://vitejs.dev)
- **Database**: SQLite (default) / MySQL

## ⚙️ Prerequisites

Ensure you have the following installed on your local machine:

- [PHP](https://www.php.net/downloads) (v8.2 or higher)
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) & NPM

## 📥 Installation

1. **Clone the repository** (if applicable) or navigate to the project directory:

   ```bash
   cd crud
   ```

2. **Install PHP dependencies**:

   ```bash
   composer install
   ```

3. **Install Node.js dependencies**:

   ```bash
   npm install
   ```

4. **Setup Configuration**:

   Copy the example environment file:
   ```bash
   cp .env.example .env
   ```

5. **Generate Application Key**:

   ```bash
   php artisan key:generate
   ```

6. **Run Database Migrations**:

   Ensure your database is configured in `.env` (defaults to SQLite), then run:
   ```bash
   php artisan migrate
   ```

## 🏃‍♂️ Usage

To start the development environment:

1. **Start the Vite development server** (for Tailwind CSS & assets):
   ```bash
   npm run dev
   ```

2. **Start the Laravel local server** (in a separate terminal):
   ```bash
   php artisan serve
   ```

3. **Access the application**:
   Open your browser and visit [http://localhost:8000](http://localhost:8000). You will be redirected to the posts index page.

## 📂 Project Structure

- `app/Http/Controllers/PostController.php` - Handles CRUD logic.
- `routes/web.php` - Defines application routes.
- `resources/views/posts/` - Blade templates for the UI.

## 📄 API Routes (Optional)

If API features are enabled, routes are located in `routes/api.php`.

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
#
