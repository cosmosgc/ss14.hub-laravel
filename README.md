# 🚀 SS14 Hub - Laravel Edition

<p align="center">
  <img src="https://raw.githubusercontent.com/space-wizards/asset-dump/de329a7898bb716b9d5ba9a0cd07f38e61f1ed05/github-logo.svg" alt="SS14 Logo" width="200">
</p>

<p align="center">
  <a href="https://laravel.com"><img src="https://img.shields.io/badge/Laravel-12.x-red?style=for-the-badge&logo=laravel" alt="Laravel 12"></a>
  <a href="https://www.php.net"><img src="https://img.shields.io/badge/PHP-8.2+-blue?style=for-the-badge&logo=php" alt="PHP 8.2"></a>
  <a href="#"><img src="https://img.shields.io/badge/Tests-49%20Passing-success?style=for-the-badge&logo=pestphp" alt="49 Tests Passing"></a>
  <a href="#"><img src="https://img.shields.io/badge/PostgreSQL-15+-blue?style=for-the-badge&logo=postgresql" alt="PostgreSQL"></a>
  <a href="#"><img src="https://img.shields.io/badge/License-MIT-green?style=for-the-badge&logo=opensourceinitiative" alt="MIT License"></a>
  <img src="https://img.shields.io/badge/Status-Beta-yellow?style=for-the-badge" alt="Beta Status">
</p>

<p align="center">
  <img src="https://readme-typing-svg.herokuapp.com/?lines=Space+Station+14+Hub+API;Laravel+12+Port;49+Tests+Passing;OAuth2+%7C+Passport;Admin+Panel+%7C+Breeze;PostgreSQL+Database&center=true&width=500&height=50" alt="Typing SVG">
</p>

---

## 🌟 Overview

> **SS14 Hub** is the official server hub for [Space Station 14](https://spacestation14.io/), ported from .NET to Laravel 12 with modern PHP practices.

This project provides:
- 🎮 **Server Hub API** - Advertise and discover SS14 game servers
- 🔐 **OAuth2 Server** - Identity provider for game clients (via Laravel Passport)
- 👥 **Admin Panel** - Manage users, servers, and communities
- 📝 **Audit Logging** - Complete action tracking
- 🚫 **Community Banning** - IP/CIDR and domain-based ban checking
- 🔑 **HWID Tracking** - Hardware ID tracking for user management

---

## ✨ Features

| Feature | Status | Description |
|--------|--------|-------------|
| 🎮 Server Hub API | ✅ Complete | `GET /api/servers`, `POST /api/servers/advertise`, `GET /api/servers/info` |
| 🔐 OAuth2 Server | ✅ Complete | Passport integration with PKCE support |
| 👥 Admin Panel | ✅ Complete | User management, server moderation, community tracking |
| 📝 Audit Logs | ✅ Complete | Track all admin actions and user changes |
| 🚫 Community Bans | ✅ Complete | IP/CIDR + domain matching |
| 🔑 HWID Tracking | ✅ Complete | Hardware ID tracking and linking |
| 📧 Patreon OAuth | 🔄 Pending | Socialite integration ready |
| 🎭 Role System | ✅ Complete | SysAdmin, ServerHubAdmin roles |

---

## 🚀 Quick Start

### Prerequisites

```bash
PHP >= 8.2
PostgreSQL >= 15
Composer
Node.js & NPM (for assets)
```

### Installation

```bash
# Clone the repository
git clone https://github.com/yourusername/ss14hub.git
cd ss14hub

# Install PHP dependencies
composer install

# Install NPM dependencies
npm install && npm run build

# Copy environment file
cp .env.example .env

# Configure your database in .env
# DB_CONNECTION=pgsql
# DB_HOST=127.0.0.1
# DB_PORT=5432
# DB_DATABASE=ss14hub
# DB_USERNAME=postgres
# DB_PASSWORD=your_password

# Generate application key
php artisan key:generate

# Run migrations
php artisan migrate

# Install Passport
php artisan passport:install

# Start the development server
php artisan serve
```

---

## 📡 API Endpoints

### Server Hub API

<details>
<summary><b>🎮 View API Documentation</b></summary>

#### `GET /api/servers`
Returns all active servers with status data and inferred tags.

**Response:**
```json
[
  {
    "address": "ss14://192.168.1.1:1212/",
    "statusData": {
      "players": 42,
      "name": "[EN] SS14 Server"
    },
    "inferredTags": ["lang:en", "region:us"]
  }
]
```

#### `POST /api/servers/advertise`
Advertise a server to the hub. Auto-fetches status and info.

**Request:**
```json
{
  "address": "ss14://your-server:1212/"
}
```

#### `GET /api/servers/info?url=ss14://...`
Get detailed server information by address.

</details>

---

## 🎨 Admin Panel

Access the admin panel at `/admin` (requires SysAdmin or ServerHubAdmin role).

### Available Routes

| Route | Method | Description |
|-------|--------|-------------|
| `/admin/dashboard` | GET | Admin dashboard |
| `/admin/users` | GET/POST | User management |
| `/admin/servers` | GET/DELETE | Server management |
| `/admin/communities` | GET/POST | Community tracking |
| `/admin/clients` | GET/DELETE | OAuth client management |
| `/admin/audit-logs` | GET | View audit logs |

---

## 🧪 Testing

We use **Pest PHP** for testing with 49 passing tests!

```bash
# Run all tests
php artisan test

# Run with coverage
php artisan test --coverage

# Run specific test suite
php artisan test --filter=ServerHubTest
```

### Test Status

| Suite | Tests | Status |
|------|-------|--------|
| ServerHubTest | 9 | ✅ 9/9 Passing |
| UserManagementTest | 8 | ✅ 8/8 Passing |
| AuditLogTest | 7 | ✅ 7/7 Passing |
| Auth Tests | 19 | ✅ 19/19 Passing |
| Profile Tests | 5 | ✅ 5/5 Passing |
| Other | 1 | ✅ 1/1 Passing |
| **Total** | **49** | **✅ 49/49 Passing** |

---

## 📁 Project Structure

```
ss14hub/
├── app/
│   ├── Http/Controllers/
│   │   ├── Api/
│   │   │   └── ServerHubController.php  # 🎮 Hub API
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── UserManagementController.php
│   │       ├── ServerHubAdminController.php
│   │       └── OAuthClientController.php
│   └── Models/
│       ├── User.php
│       ├── AdvertisedServer.php
│       ├── TrackedCommunity.php
│       ├── Hwid.php                    # 🔑 HWID Tracking
│       └── ReservedUsername.php
├── database/
│   └── migrations/                    # 23 migrations
├── resources/
│   └── views/
│       ├── admin/                      # 👥 Admin panel views
│       └── dashboard.blade.php
└── tests/
    └── Feature/
        ├── Api/
        │   └── ServerHubTest.php
        └── Feature/
            ├── Admin/
            │   └── UserManagementTest.php
            └── AuditLogTest.php
```

---

## 🔧 Configuration

### Environment Variables

<details>
<summary><b>Click to view .env configuration</b></summary>

```env
# Application
APP_NAME="SS14 Hub"
APP_ENV=local
APP_KEY=base64:...

# Database
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ss14hub
DB_USERNAME=postgres
DB_PASSWORD=password

# Passport
PASSPORT_PERSONAL_ACCESS_CLIENT_ID=
PASSPORT_PERSONAL_ACCESS_CLIENT_SECRET=

# HCaptcha (Optional)
HCAPTCHA_SITE_KEY=
HCAPTCHA_SECRET_KEY=

# Patreon OAuth (Pending)
PATREON_CLIENT_ID=
PATREON_CLIENT_SECRET=
```

</details>

---

## 🎯 Roadmap

- [x] Server Hub API
- [x] OAuth2 with Passport
- [x] Admin Panel
- [x] Audit Logging
- [x] Community Ban System
- [x] HWID Tracking
- [x] Reserved Usernames
- [ ] Patreon OAuth Integration
- [ ] Rate Limiting
- [ ] WebSocket Status Updates
- [ ] Docker Deployment

---

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

---

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🌟 Acknowledgments

- [Space Station 14](https://spacestation14.io/) - The original game
- [SS14.Web](https://github.com/space-wizards/SS14.Web) - Original .NET implementation
- [Laravel](https://laravel.com) - The PHP framework
- [Laravel Passport](https://laravel.com/docs/passport) - OAuth2 server

---

<p align="center">
  <img src="https://komarev.com/ghpvc/?username=ss14hub&label=Project+Views&color=blue&style=flat-square" alt="Profile Views">
</p>

<p align="center">
  <sub>Built with ❤️ and ☕ by the SS14 Community</sub>
</p>

---

<details>
<summary><b>🎭 ASCII Art</b></summary>

```
   _____ ____  _        _   _  __  __
  / ____|  _ \| |      | \ | |/ _|/ _|
 | (___ | |_) | |      |  \| | |_| |_
  \___ \|  _ <| |      | |\  |  _|  _|
  ____) | |_) | |____  | | \  | | | |
 |_____/|____/|______| |_|  \_|_| |_|
   Server Hub - Laravel Edition
```

</details>

![Wave](https://raw.githubusercontent.com/mayhemantt/mayhemantt/main/wave.gif)
