# 🔐 Wachtwoord Manager

Een veilige, zelf-gehoste wachtwoordmanager gebouwd met PHP, MySQL, Python en Docker.

> **Onderdeel van mijn GitHub portfolio voor HBO ICT / Cybersecurity**

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?logo=php&logoColor=white)
![Python](https://img.shields.io/badge/Python-3.12-3776AB?logo=python&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker&logoColor=white)

---

## ✨ Features

- 🔑 Veilig inloggen met gehashed hoofdwachtwoord (bcrypt)
- 🔒 Wachtwoorden versleuteld opgeslagen (AES-256-CBC)
- ➕ Wachtwoorden toevoegen, bewerken en verwijderen
- 🐍 Sterk wachtwoord genereren via **Python microservice**
- 👁 Wachtwoorden tonen/verbergen per kaart
- 📋 Kopiëren naar klembord met één klik
- 🔍 Live zoeken op website of gebruikersnaam
- 🐳 Volledig Docker-based — geen installatie nodig

---

## 🏗️ Architectuur

```
Browser
  │
  ▼
PHP + Apache (port 8080)
  │
  ├── MySQL database (port 3306)   ← wachtwoorden opgeslagen (versleuteld)
  │
  └── Python Flask API (port 5000) ← wachtwoord generator microservice
        └── password_generator.py  ← zelfde logica als CLI tool (project 5)
```

---

## 🚀 Starten met Docker

### Vereisten
- [Docker Desktop](https://www.docker.com/products/docker-desktop/) geïnstalleerd en actief

### 1. Repository klonen
```bash
git clone https://github.com/jouw-gebruikersnaam/wachtwoord-manager.git
cd wachtwoord-manager
```

### 2. Starten
```bash
docker-compose up --build
```

### 3. Database instellen (eenmalig)
Ga naar: `http://localhost:8080/setup.php`

Standaard account:
- **Gebruikersnaam:** `admin`
- **Wachtwoord:** `Admin123!`

> ⚠️ Verander je wachtwoord na inloggen en verwijder `setup.php`!

### 4. Inloggen
Ga naar: **http://localhost:8080**

---

## 🛑 Stoppen

```bash
docker-compose down        # stoppen (data blijft bewaard)
docker-compose down -v     # stoppen + alle data verwijderen
```

---

## 🔒 Beveiliging

| Maatregel | Implementatie |
|---|---|
| Wachtwoord hashing | bcrypt via `password_hash()` |
| Data encryptie | AES-256-CBC via `openssl_encrypt()` |
| SQL injection | PDO prepared statements |
| XSS preventie | `htmlspecialchars()` op alle output |
| Session fixation | `session_regenerate_id()` na login |
| Cookie beveiliging | `httponly` + `samesite=Strict` |

---

## 📁 Projectstructuur

```
wachtwoord-manager/
├── index.php              Login pagina
├── dashboard.php          Overzicht wachtwoorden
├── toevoegen.php          Wachtwoord toevoegen
├── bewerken.php           Wachtwoord bewerken
├── verwijderen.php        Wachtwoord verwijderen
├── logout.php             Uitloggen
├── config.php             Database + encryptie configuratie
├── setup.php              Eenmalige database setup
├── style.css              Dark theme UI
├── Dockerfile             PHP + Apache container
├── docker-compose.yml     Alle services samen
└── generator-api/         Python microservice
    ├── app.py             Flask API
    ├── password_generator.py  Generator logica
    ├── requirements.txt   Python dependencies
    └── Dockerfile         Python container
```

---

## 💡 Wat ik heb geleerd

- **PHP**: PDO, sessies, encryptie, MVC-structuur
- **Python**: Flask microservice, REST API, modules hergebruiken
- **MySQL**: Database ontwerp, foreign keys, prepared statements
- **Docker**: Multi-container setup met Docker Compose
- **Security**: AES-256, bcrypt, XSS/SQL-injection preventie
- **Microservices**: PHP en Python laten samenwerken via HTTP

---

## 📄 Licentie

MIT — vrij te gebruiken en aan te passen.
