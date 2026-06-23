# Running the Laravel POS Dashboard App

## Requirements
- PHP 8.2 or newer
- Composer
- Node.js and npm
- SQLite PHP extension enabled

## Setup
1. Install PHP dependencies:
   ```bash
   composer install
   ```

2. Install frontend dependencies:
   ```bash
   npm install
   ```

3. Copy the environment file:
   ```powershell
   copy .env.example .env
   ```
   or in Bash:
   ```bash
   cp .env.example .env
   ```

4. Generate a new application key:
   ```bash
   php artisan key:generate
   ```

5. Create the SQLite database file:
   ```powershell
   type NUL > database\database.sqlite
   ```
   or in Bash:
   ```bash
   touch database/database.sqlite
   ```

6. Verify `.env` contains:
   ```dotenv
   DB_CONNECTION=sqlite
   ```

7. Run database migrations:
   ```bash
   php artisan migrate
   ```

8. Build assets for production:
   ```bash
   npm run build
   ```

## Development
To start the Laravel app with Vite in development mode:
```bash
php artisan serve
npm run dev
```

If you want to use the project `setup` script defined in `composer.json`:
```bash
composer run setup
```

## Notes
- The project uses Laravel 12 and Vite.
- The `package.json` scripts are:
  - `npm run build` — compile production assets
  - `npm run dev` — start the Vite development server
- The `.env.example` file is already configured for SQLite.