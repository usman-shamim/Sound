# Sound A - Music & Video Streaming Platform

"Sound A" is a modern, dynamic web application for streaming music and videos, inspired by popular entertainment platforms. It allows users to discover new music and videos, explore popular artists and channels, and interact with content through reviews and ratings. The platform features a responsive design, admin management for content, and user authentication.

## Features

-   **Music Streaming:** Discover and play a wide range of music tracks.
-   **Video Playback:** Watch trending and featured video clips.
-   **User Authentication:** Secure login and registration for users.
-   **Admin Panel:** Manage music, videos, users, and categories.
-   **Reviews & Ratings:** Users can review and rate music and videos.
-   **Popular Artists/Channels:** Explore content from top contributors.
-   **Responsive Design:** Optimized for various devices using Bootstrap 5.

## Technologies Used

-   **Backend:** PHP
-   **Database:** MySQL
-   **Frontend:** HTML5, CSS3 (Custom & Bootstrap 5), JavaScript
-   **Web Server:** Apache (or any PHP-compatible server)

## Setup Instructions

Follow these steps to get the project up and running on your local machine.

### 1. Database Setup

This project uses a MySQL database.

a.  **Create Database:**
    Create a new MySQL database named `entertainment_db`.

b.  **Import Schema:**
    Import the provided SQL file `entertainment_db (1).sql` into your newly created database. This will set up the necessary tables and populate some initial data, including the default admin account.

    ```bash
    mysql -u root -p entertainment_db < "D:\Sound-main\entertainment_db (1).sql"
    ```
    (Enter your MySQL root password when prompted)

c.  **Database Configuration:**
    The database connection is configured in `includes/config.php` and `includes/db.php`. By default, it's set to:
    -   **Host:** `localhost`
    -   **Username:** `root`
    -   **Password:** `` (empty string)
    -   **Database:** `entertainment_db`

    If your MySQL setup has different credentials, update these files accordingly:
    ```php
    // includes/config.php & includes/db.php
    <?php
    $conn = mysqli_connect("your_db_host","your_db_user","your_db_password","entertainment_db");
    if(!$conn){
        echo"Failed to connect to MySQL: " . mysqli_connect_error();
    }
    ?>
    ```

### 2. Web Server Configuration

a.  **Place Project Files:**
    Place all project files into your web server's document root (e.g., `htdocs` for Apache, `www` for Nginx). For example, if you're using XAMPP/WAMP, copy the `Sound-main` folder to `C:\xampp\htdocs` or `C:\wamp64\www`.

b.  **Start Server:**
    Ensure your Apache/Nginx web server and MySQL server are running.

### 3. Access the Application

Open your web browser and navigate to the project's URL.
If you placed the project in `C:\xampp\htdocs\Sound-main`, the URL would typically be:
`http://localhost/Sound-main/index2.php`

## Admin Access

For demonstration purposes, an admin account is pre-configured in the database (via `entertainment_db (1).sql`). You can log in to the admin panel using the following credentials:

-   **Admin Login URL:** `http://localhost/Sound-main/admin-login.php` (adjust path as per your setup)
-   **Email:** `admin@gmail.com`
-   **Password:** `12345`

**<div style="color: red; font-weight: bold;">SECURITY WARNING:</div>**
<div style="color: red;">
    These default credentials (`admin@gmail.com` / `12345`) are for **DEMONSTRATION PURPOSES ONLY**.
    **NEVER use default or hardcoded credentials in a production environment.**
    For a real application, you should:
    1.  Change the default admin password immediately.
    2.  Store credentials securely using environment variables or a robust configuration management system.
    3.  Implement stronger password policies and hashing mechanisms.
</div>

## Project Structure

```
Sound-main/
├── add_review.php          # Handles adding user reviews
├── admin-dashboard.php     # Admin panel dashboard
├── admin-login.php         # Admin login page
├── contact.php             # Contact Us page
├── entertainment_db (1).sql# MySQL database schema and initial data
├── get_reviews.php         # Fetches reviews for display
├── index2.php              # Main homepage of the application
├── login.php               # User login page
├── logout.php              # Handles user/admin logout
├── music.php               # Displays music content
├── register.php            # User registration page
├── videos.php              # Displays video content
├── admin/                  # Admin specific functionalities
│   ├── add_music.php
│   ├── add_video.php
│   ├── categories.php
│   ├── edit_music.php
│   ├── edit_user.php
│   ├── edit_video.php
│   ├── manage_music.php
│   ├── manage_user.php
│   └── manage_video.php
├── includes/               # Common PHP includes
│   ├── auth.php            # Authentication helper functions
│   ├── config.php          # Database configuration
│   ├── db.php              # Database connection
│   ├── footer.php          # Page footer
│   └── helper.php          # General helper functions
└── uploads/                # Uploaded media files
    ├── covers/             # Music/video cover images and thumbnails
    └── music/              # Music audio files
```

