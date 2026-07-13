# Avika Pharmacy Management System

A beautiful, premium, and fully-functional Pharmacy Management System built with **PHP, MySQL, HTML5, CSS3**, and **JavaScript**. 

This system is designed with a modern **Glassmorphism** UI aesthetic and provides a complete suite of tools for managing inventory, tracking sales, maintaining employee records, and generating dynamic invoices.

---

## 🌟 Key Features

- **Premium UI/UX:** Built with a state-of-the-art Glassmorphism aesthetic, featuring vibrant gradients, seamless hover effects, and modern typography (Inter font).
- **Point of Sale (POS):** A smooth, fully integrated POS system that allows admins and pharmacists to select customers, add medicines to a cart, calculate totals automatically, and generate a printable invoice.
- **Dynamic Invoicing:** Real-time invoice generation with automatic change calculation based on the "Amount Paid" entered by the user.
- **Role-Based Access:** Distinct portals for **Admin** (Master Control) and **Pharmacists** (Sales & Operations).
- **Inventory Management:** Add, update, view, and delete stock. Automatic tracking of available quantities after sales.
- **Comprehensive Reporting:** Instantly generate reports for:
  - Low Stock Medicines
  - Medicines Expiring within 6 months
  - Sales Transactions
- **Employee & Customer Management:** Keep track of staff and a centralized database of returning customers.

---

## 🛠️ Technology Stack

- **Frontend:** HTML5, Vanilla CSS3 (Custom Glassmorphism Design System), JavaScript, jQuery (for dynamic invoice calculations).
- **Backend:** PHP 7/8 (Raw/Procedural).
- **Database:** MySQL.
- **Environment:** XAMPP / WAMP / LAMP.

---

## 🚀 Setup & Installation Guide

Follow these steps to deploy the application on your local machine:

### 1. Prerequisites
- Download and install [XAMPP](https://www.apachefriends.org/).

### 2. Clone the Repository
1. Open your terminal or command prompt.
2. Navigate to your XAMPP `htdocs` folder:
   - Windows: `C:\xampp\htdocs\`
   - Mac: `/Applications/XAMPP/xamppfiles/htdocs/`
3. Clone this repository:
   ```bash
   git clone https://github.com/yourusername/Pharmacy-Management-System.git pharmancy
   ```

### 3. Database Setup
1. Start **Apache** and **MySQL** modules from the XAMPP Control Panel.
2. Open your browser and go to `http://localhost/phpmyadmin`.
3. Create a new database named `pharmacy`.
4. Import the SQL file:
   - Click on the `pharmacy` database.
   - Go to the **Import** tab.
   - Choose the provided `.sql` file (e.g., `pharmacy.sql` or equivalent db dump if available).
   - Click **Go** to execute the import.

### 4. Configure Database Connection
If your local MySQL uses a custom password, edit the `config.php` file:
```php
<?php
    $conn = new mysqli("localhost", "root", "your_password", "pharmacy");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
?>
```
*(Note: By default in XAMPP, the username is `root` and the password is blank `""`).*

### 5. Run the Application
1. Open your web browser.
2. Navigate to: `http://localhost/pharmancy/PHARMACY/mainpage.php`

---

## 🔐 Default Credentials

For quick testing, you can log in using the following default accounts (if the sample database was imported):

**Master Admin Login:**
- **URL:** `mainpage.php`
- **Username:** `admin`
- **Password:** `password`

**Pharmacist Login:**
- **URL:** `mainpage1.php`
- **Username:** `john` (or equivalent employee username)
- **Password:** `john123`

*(Note: Passwords should be changed or hashed before deploying to a production environment).*

---

## 📸 Screenshots

*(Add screenshots of your Dashboard, POS flow, and Invoice generator here)*

---

## 📄 License
This project is open-source and available under the [MIT License](LICENSE).
