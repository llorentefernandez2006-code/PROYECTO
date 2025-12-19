# League Teams Manager (Mockaroo Integration) 🇬🇧

This project is a PHP web application designed to manage a database of football league teams.  
All team data is generated using **Mockaroo** and imported into the system through a **bulk CSV upload** feature.

The application includes:
- A dedicated database: **bbdd_naa_mockaroo**
- A table: **league_teams**
- CSV import functionality
- Secure login system
- Full CRUD operations (Create, Read, Update, Delete)
- Search tools and statistics
- Clean Bootstrap-based interface
- Local network availability for classroom presentation

This project is part of an individual assignment to be reviewed on **December 19th**.

---

## ✅ Features

### 🔐 Authentication
- Login system
- Session-based access control
- Logout confirmation

### 🗄️ Database Management
- Create database (`db_create_mockaroo.php`)
- Delete database (`db_drop_mockaroo.php`)

### 📋 Table Management
- Create table (`table_create_league_teams.php`)
- Delete table (`table_drop_league_teams.php`)

### 📥 Bulk CSV Upload
- Upload form (`mockaroo_upload_form.php`)
- CSV processing (`mockaroo_upload_process.php`)

### 📊 Data Management
- List all teams (`mockaroo_list_teams.php`)
- Update team (`form_update_team.php`, `data_update_team.php`)
- Delete team (`form_delete_team.php`, `data_delete_team.php`)
- Search by league (`form_search_league.php`, `search_by_league.php`)

### 📈 Statistics
- Teams per league (`stats_team_count.php`)
- Total budget per league (`stats_league_budget.php`)

---

## ✅ Database Structure

### **league_teams**
| Field         | Type              | Description                     |
|---------------|-------------------|---------------------------------|
| id            | INT (PK)          | Unique team identifier          |
| team_name     | VARCHAR(100)      | Name of the football team       |
| city          | VARCHAR(100)      | City where the team is based    |
| stadium       | VARCHAR(100)      | Stadium name                    |
| founded_year  | INT               | Year the team was founded       |
| league        | VARCHAR(100)      | League name                     |
| budget        | DECIMAL(15,2)     | Team budget in euros            |

---

## ✅ Project Structure


├── autenticacion.php 
├── cabecera.php 
├── config.php 
├── recoge.php 
├── index.php 
├── login.php 
├── logout.php 
├── db_create_mockaroo.php 
├── db_drop_mockaroo.php 
├── table_create_league_teams.php 
├── table_drop_league_teams.php 
├── mockaroo_upload_form.php 
├── mockaroo_upload_process.php 
├── mockaroo_list_teams.php 
├── form_update_team.php 
├── data_update_team.php 
├── form_delete_team.php 
├── data_delete_team.php 
├── form_search_league.php 
├── search_by_league.php 
├── stats_team_count.php 
└── stats_league_budget.php

---

## ✅ Local Network Availability

To access the application from another device:

http://<ip-address>/PROYECTO/

Ensure Apache is running and the firewall allows local connections.

---

## ✅ Author

**David Llorente Fernández**  
EX5 – Mockaroo League Teams Manager  
December 2025
