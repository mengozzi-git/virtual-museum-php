# Kairoos Museum - Virtual Art Experience

This is a **mini web development project** created for a **Bachelor's degree exam** in Computer Science.

The goal was to build a dynamic website using **PHP** and **MySQL** without frameworks, simulating a virtual museum dedicated to **NFT** and **VR art**.

> **Note**: This project is intended as a **coding portfolio showcase**. It is not a production-ready application and features basic implementations for academic purposes.

## 🏛️ Project Overview

The website represents a futuristic museum in the metaverse where users can explore digital art collections.

### Key Features
*   **Authentication System**: User registration and login (Session based).
*   **User Area**: Users can view their profile and book tickets.
*   **Admin Dashboard**: A simple backend for administrators to manage museum services (CRUD operations: Create, Read, Delete tours and services).
*   **Catalog**: Dynamic display of available tours and prices fetched from the database.

## 📂 Project Structure

The project follows a simple flat PHP structure:

*   **`CSS/`**: Contains the custom stylesheet (`style.css`) with a focus on dark/neon aesthetics.
*   **`IMG/`**: Assets, improved images, and logos.
*   **`*.php`**: Core application logic.
    *   `Kairoos_Museum_*.php`: Public-facing pages (Home, Maps, Events, etc.).
    *   `login.php` / `redirect.php`: Authentication flow.
    *   `management.php`: Admin panel to insert new services.
    *   `services.php`: Public catalog of services.

## 💻 Tech Stack

*   **Frontend**: HTML5, CSS3 (Custom styling, no frameworks).
*   **Backend**: Native PHP.
*   **Database**: MySQL (via `mysqli`).
