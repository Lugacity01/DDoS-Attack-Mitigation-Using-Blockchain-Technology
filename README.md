# Prevention of Distributed Denial‑of‑Service (DDoS) Attack Using Blockchain Technology
*BSc Dissertation – Federal University Oye Ekiti*

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE.txt)
[![Platform: Windows](https://img.shields.io/badge/Platform-Windows-blue)](https://www.microsoft.com/windows)
[![PHP](https://img.shields.io/badge/Language-PHP%207.4%2B-777bb4.svg)](https://www.php.net/)

## Table of Contents
- [Overview](#overview)  
- [Features](#features)  
- [Demo](#demo)  
- [Installation](#installation)  
- [Usage](#usage)  
- [Project Structure](#project-structure)  
- [Database Setup](#database-setup)  
- [Contributing](#contributing)  
- [License](#license)  
- [Acknowledgements](#acknowledgements)  
- [Citation](#citation)  

## Overview
This project is a **proof‑of‑concept web portal** that showcases how **blockchain‑based consensus** can be used to mitigate Distributed Denial‑of‑Service (DDoS) attacks. 
Instead of relying solely on traditional firewalls, the system records request metadata on a lightweight private blockchain. Malicious request patterns are detected via consensus rules, and offending IPs are temporarily black‑listed, dramatically reducing the attack surface.

> **Why it matters** – DDoS attacks cost businesses billions each year. Leveraging an immutable ledger provides transparent, tamper‑proof evidence of attack vectors and enables automated, trustworthy mitigation.

## Features
- Responsive UI built with Bootstrap 4 + custom SCSS  
- User registration & login (PHP + MySQL)  
- **Wallet** page for simulated cryptocurrency transactions  
- Real‑time price tickers (BTC, BCH, LTC, ETH, XRP)  
- Private blockchain implementation that stores request hashes  
- Simple consensus algorithm to flag abnormal request bursts  
- Admin dashboard for manual block‑list management  

## Demo
A short video (or GIF) of the app in action can be placed here, e.g.:

```
[Demo GIF / Video – link or embed]
```

## Installation  
> **Prerequisites**  
> - **Windows 10/11** (PowerShell 5+),  
> - **PHP 7.4** or later (with `pdo_mysql` extension),  
> - **MySQL** (or MariaDB) server,  
> - **Composer** (optional – only if you add PHP packages later).  

1. **Clone the repository**  
   ```powershell
   git clone https://github.com/<your‑username>/softchain.git
   cd softchain
   ```

2. **Create the database**  
   ```powershell
   # Open MySQL client
   mysql -u root -p
   ```
   Then run the supplied script:
   ```sql
   SOURCE sql/softchain.sql;
   ```
   (The script creates a `softchain` database and the required tables.)

3. **Configure connection settings**  
   Edit `dbcon.php` and set your MySQL credentials:
   ```php
   $servername = "localhost";
   $username = "root";
   $password = "<your‑password>";
   $dbname = "softchain";
   ```

4. **Start a local PHP server** (built‑in dev server is fine)  
   ```powershell
   php -S localhost:8000
   ```
   Open your browser at <http://localhost:8000> and you should see the home page.

### Optional – Composer dependencies
If you later add Composer packages, run:
```powershell
composer install
```

## Usage  
1. **Register a new user** – click *Register* → fill the form.  
2. **Log in** – use the credentials you just created.  
3. **Navigate** the wallet, price tabs, and the “Send Coins” page.  
4. **Simulate an attack** – open several browser tabs and repeatedly request a protected endpoint (e.g., `server.php`). After a threshold is crossed, the blockchain records the request hash, the consensus rule flags the IP, and the UI will show the IP in the *black‑list* section.  

> **Tip:** Look at `server.php` to see the request‑hashing and consensus logic.

## Project Structure  
```
softchain/
│
├─ amc/                     # Third‑party assets (charts, carousel, etc.)
│   ├─ charts‑*.js
│   └─ owlcarousel/
│
├─ images/                  # UI images, favicons, flags, payment icons
│
├─ js/                      # Client‑side scripts (Bootstrap, custom logic)
│
├─ sql/                     # Database schema (softchain.sql)
│
├─ src/                     # Front‑end entry points (index.html, style.scss)
│
├─ about.php                # “About us” page
├─ admin_login.php          # Admin login
├─ dbcon.php                # DB connection helper
├─ header.php / footer.php  # Shared layout fragments
├─ index.php                # Home page / entry point
├─ login.php                # User login
├─ register.php             # Registration form
├─ server.php               # Core request‑handling + blockchain logic
└─ LICENSE.txt              # MIT license (or your chosen license)
```

## Database Setup  
The `sql/softchain.sql` file contains:

* `users` – user credentials & profile data  
* `wallets` – simulated balances for each user  
* `transactions` – logs of coin transfers  
* `blockchain` – chain of request hashes with timestamps  

Run it once as shown in the **Installation** section.

## Contributing  
We welcome contributions! Follow these steps:

1. **Fork** the repo.  
2. **Create a branch** for your feature or bug‑fix:
   ```bash
   git checkout -b feature/awesome‑thing
   ```
3. **Write code** – keep the existing coding style (tabs, PHP short tags).  
4. **Add tests** (if you add new PHP functions, consider a simple PHPUnit test).  
5. **Commit** with a clear message.  
6. **Open a Pull Request** – describe what you changed and why.

### Code‑style notes
* Use **4‑space indentation** (the project currently uses tabs).  
* Keep HTML/PHP files UTF‑8 encoded.  
* Update **README** and any related documentation.

## License  
This project is licensed under the **MIT License** – see the full text in `LICENSE.txt`.  
If you prefer a different license, replace the file and badge accordingly.

## Acknowledgements  
* **Supervisor:** Prof. [Name] – guidance on blockchain concepts.  
* **Libraries:** Bootstrap 4, jQuery 3, Chart.js, Owl Carousel.  
* **Inspiration:** Various academic papers on blockchain‑based DDoS mitigation.

## Citation  
If you use this code in an academic work, please cite it as:

```
@misc{softchain2026,
  author       = {Opeye, {Your Name}},
  title        = {Prevention of Distributed Denial‑of‑Service Attack Using Blockchain Technology},
  year         = {2026},
  howpublished = {GitHub repository},
  url          = {https://github.com/<your‑username>/softchain}
}
```
