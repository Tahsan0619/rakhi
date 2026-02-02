README.md

# 🎮 Tournament Platform

A comprehensive Laravel-based gaming tournament platform for hosting competitive tournaments, managing matches, handling wallets, and tracking player rankings.

## Features

### Frontend (User Side)
- **General Pages**: Home, About Us, How It Works, Contact, FAQ, Terms & Conditions, Privacy Policy
- **User Authentication**: Registration, Login, Forgot Password, Email Verification, User Profile
- **Tournament Section**: Listing with filters, tournament details, rules, entry fees, prize pools, registration
- **Match System**: Room details, match scheduling, live status, results
- **Wallet & Payments**: Dashboard, add money, transaction history
- **Leaderboard & Rankings**: Global and game-wise rankings
- **Notifications**: In-site, match reminders, results, wallet updates

### Backend (Admin & System)
- **Authentication & Roles**: Admin, Player, Moderator roles with permissions
- **User Management**: CRUD operations, ban/block users, wallet adjustments
- **Tournament Management**: Create, edit, set fees, manage slots, cancel tournaments
- **Match Management**: Create matches, assign room details, schedule, update status, upload results
- **Wallet System**: Balance management, fee deduction, prize distribution, refunds
- **Payment Integration**: Support for bKash, Nagad, Rocket, manual approval
- **Leaderboard System**: Auto-ranking and performance tracking
- **Notifications**: Email, SMS (optional), in-app notifications
- **Security**: Anti-cheat reporting, dispute handling, IP logging

## Tech Stack

- **Backend**: Laravel 10+
- **Frontend**: HTML, CSS (Bootstrap 5), JavaScript
- **Database**: SQLite (default) / MySQL
- **Authentication**: Laravel Sanctum

---

## 🚀 Windows Deployment Guide (Step-by-Step)

Follow these steps to deploy the Tournament Platform on your Windows machine.

### Prerequisites

Before starting, make sure you have these installed:

#### 1. Install PHP 8.1+

1. Download PHP from: https://windows.php.net/download/
2. Choose **VS16 x64 Thread Safe** zip file
3. Extract to `C:\php`
4. Add `C:\php` to your System PATH:
   - Press `Win + X` → System → Advanced system settings → Environment Variables
   - Under "System variables", find `Path`, click Edit
   - Click New, add `C:\php`
   - Click OK to save
5. Open a new Command Prompt and verify:
   ```
   php -v
   ```

#### 2. Enable Required PHP Extensions

1. Go to `C:\php`
2. Rename `php.ini-development` to `php.ini`
3. Open `php.ini` in a text editor
4. Find and uncomment (remove the `;`) these lines:
   ```ini
   extension=curl
   extension=fileinfo
   extension=mbstring
   extension=openssl
   extension=pdo_sqlite
   extension=pdo_mysql
   extension=sqlite3
   ```
5. Save the file

#### 3. Install Composer

1. Download from: https://getcomposer.org/Composer-Setup.exe
2. Run the installer
3. Select your PHP installation path (`C:\php\php.exe`)
4. Complete the installation
5. Verify in a new terminal:
   ```
   composer -V
   ```

---

### Installation Steps

#### Step 1: Download/Clone the Project

```powershell
# Option A: Clone with Git
git clone https://github.com/your-repo/tournament-platform.git
cd tournament-platform

# Option B: Download ZIP and extract, then navigate to folder
cd C:\path\to\tournament-platform
```

#### Step 2: Install Dependencies

```powershell
composer install
```

Wait for all packages to download and install.

#### Step 3: Environment Setup

```powershell
# Copy environment file
copy .env.example .env

# Generate application key
php artisan key:generate
```

#### Step 4: Database Setup

**Option A: SQLite (Recommended for beginners)**

1. The `.env` file is already configured for SQLite
2. Create the database file:
   ```powershell
   # Create empty database file
   New-Item -Path database -Name database.sqlite -ItemType File
   ```

**Option B: MySQL**

1. Install MySQL/XAMPP/Laragon
2. Create a database named `tournament_platform`
3. Update `.env` file:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=tournament_platform
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

#### Step 5: Run Migrations & Seed Data

```powershell
# Create database tables and add sample data
php artisan migrate --seed
```

#### Step 6: Start the Development Server

```powershell
php artisan serve
```

You should see:
```
INFO  Server running on [http://127.0.0.1:8000].
```

#### Step 7: Open in Browser

Visit: **http://127.0.0.1:8000**

---

### 🔐 Default Login Credentials

| Role | Email | Password |
|------|-------|----------|
| **Admin** | `admin@test.com` | `password` |
| **Player** | `user@test.com` | `password` |

---

### 📍 Available Routes

#### Public Pages
| URL | Description |
|-----|-------------|
| `/` | Home page |
| `/tournaments` | Browse tournaments |
| `/login` | Login page |
| `/register` | Create account |
| `/about` | About us |
| `/contact` | Contact page |
| `/faq` | FAQ |
| `/how-it-works` | How it works |
| `/terms` | Terms & Conditions |
| `/privacy` | Privacy Policy |

#### User Pages (Login Required)
| URL | Description |
|-----|-------------|
| `/profile` | View profile |
| `/profile/edit` | Edit profile |
| `/wallet` | Wallet dashboard |
| `/wallet/add-money` | Add funds |
| `/tournaments/{id}` | Tournament details |

#### Admin Pages (Admin Login Required)
| URL | Description |
|-----|-------------|
| `/admin/dashboard` | Admin dashboard |
| `/admin/tournaments/create` | Create tournament |
| `/admin/matches/tournament/{id}/create` | Create match |

---

### 🛠️ Common Commands

```powershell
# Start server
php artisan serve

# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Reset database with fresh data
php artisan migrate:fresh --seed

# List all routes
php artisan route:list

# Create new admin user via tinker
php artisan tinker
>>> $user = App\Models\User::create(['name'=>'Admin', 'email'=>'admin@example.com', 'password'=>bcrypt('password'), 'role'=>'admin']);
>>> $user->wallet()->create(['balance' => 1000]);
>>> exit
```

---

### 🔧 Troubleshooting

#### "php is not recognized"
- Add PHP to your System PATH (see Prerequisites Step 1)
- Restart your terminal/command prompt

#### "composer is not recognized"
- Reinstall Composer and make sure to add it to PATH
- Restart your terminal

#### "Class not found" errors
```powershell
composer dump-autoload
php artisan config:clear
```

#### "SQLSTATE[HY000]: could not find driver"
- Enable `pdo_sqlite` or `pdo_mysql` in `php.ini`
- Restart the server

#### "The stream or file could not be opened"
```powershell
# Create storage directories
mkdir storage\framework\cache\data -Force
mkdir storage\framework\sessions -Force
mkdir storage\framework\views -Force
mkdir storage\logs -Force
```

#### Port 8000 already in use
```powershell
# Use a different port
php artisan serve --port=8080
```

---

### 📁 Project Structure

```
tournament-platform/
├── app/
│   ├── Console/           # Console commands
│   ├── Exceptions/        # Exception handlers
│   ├── Http/
│   │   ├── Controllers/   # Request handlers
│   │   └── Middleware/    # HTTP middleware
│   ├── Models/            # Eloquent models
│   └── Providers/         # Service providers
├── bootstrap/             # App bootstrap files
├── config/                # Configuration files
├── database/
│   ├── factories/         # Model factories
│   ├── migrations/        # Database migrations
│   └── seeders/           # Database seeders
├── public/                # Public assets (CSS, JS)
├── resources/
│   └── views/             # Blade templates
├── routes/
│   ├── web.php            # Web routes
│   └── api.php            # API routes
├── storage/               # Logs, cache, sessions
├── .env                   # Environment config
├── artisan                # CLI tool
└── composer.json          # PHP dependencies
```

---

## Database Schema

Core tables:
- `users` - User accounts and profiles
- `wallets` - User wallet balances
- `tournaments` - Tournament details
- `tournament_players` - Player-tournament relationships
- `matches` - Match information
- `match_players` - Match participant relationships
- `match_results` - Match results and rankings
- `transactions` - Wallet transactions
- `payments` - Payment records
- `notifications` - User notifications

---

## Future Enhancements

- Live match tracking
- Auto bracket system
- Clan/Team tournaments
- In-game shop
- Mobile app API
- Real-time notifications with WebSockets
- Advanced reporting and analytics

---

## License

This project is open-source and available under the MIT License.
