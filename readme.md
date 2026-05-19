# 🌻 Sunflora Social Media App

A complete Instagram-like social media web application with posts, stories, comments, likes, messages, and dark mode.

## ✨ Features

### Core Features
- **User Authentication** - Register/Login system
- **Posts** - Create, read, like, comment on posts, edit, delete
- **Stories** - Upload images/videos, add captions, 24-hour expiry
- **Comments** - Comment on posts and stories
- **Likes** - Like/unlike posts
- **Follow System** - Follow/unfollow users
- **Direct Messages** - Private messaging between users
- **Notifications** - Get notified for likes, comments, follows
- **Search** - Search for other users
- **Profile** - Custom profile with avatar and bio
- **Dark Mode** - Toggle between light and dark theme
- **Responsive Design** - Works on mobile, tablet, and desktop
- **PWA Support** - Install as app on mobile device

### Media Support
- **Images** - JPG, PNG, GIF, WEBP
- **Videos** - MP4, MOV, AVI, MKV (50MB max)
- **Story Previews** - Thumbnail display for stories

## 🛠️ Tech Stack

- **Backend:** PHP 8 (Procedural)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, JavaScript
- **Libraries:** Bootstrap 5, Remix Icons
- **PWA:** Manifest.json + Service Worker

## 📋 Requirements

- XAMPP or Laragon (or any PHP server)
- PHP 8.0 or higher
- MySQL 5.7 or higher
- Web browser (Chrome, Firefox, Safari)

## 🚀 Installation Guide

### Step 1: Setup Server

1. Install **XAMPP** or **Laragon**
2. Start **Apache** and **MySQL** services

### Step 2: Create Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Run the SQL query from `database.sql` file

### Step 3: Copy Files

1. Copy the entire `insta_clone` folder to:
   - **XAMPP:** `C:\xampp\htdocs\insta_clone\`
   - **Laragon:** `C:\laragon\www\insta_clone\`

### Step 4: Configure

1. Open `config.php`
2. Update database credentials if needed:
   ```php
   $host = "localhost";
   $user = "root";
   $pass = "";
   $db = "social_app";

### Step 6: Run the App

1. Open browser and go to: `http://localhost/insta_clone/register.php`

### 📁 Folder Structure

insta_clone/
├── index.php           # Main feed page
├── login.php           # Login page
├── register.php        # Registration page
├── profile.php         # User profile
├── edit_profile.php    # Edit profile
├── create_post.php     # Create new post
├── like_post.php       # Like post handler
├── post_comment.php    # Comment handler
├── create_story.php    # Upload story
├── edit_story.php      # Edit/delete story
├── get_story_comments.php  # Fetch story comments
├── add_story_comment.php   # Add story comment
├── follow.php          # Follow/unfollow handler
├── messages.php        # Messages inbox
├── send_message.php    # Send message
├── notifications.php   # Notifications page
├── search.php          # Search users
├── dark_mode_toggle.php # Dark mode toggle
├── logout.php          # Logout handler
├── config.php          # Database config
├── style.css           # Main stylesheet
├── manifest.json       # PWA manifest
├── sw.js              # Service worker
├── uploads/           # User uploaded files
└── icons/             # PWA icons

### 📱 Mobile Usage

Access from Phone:
1. Connect phone and computer to same WiFi
2. Find computer's IP address (ipconfig in CMD)
3. Open browser on phone: http://[IP-ADDRESS]/insta_clone/
4. Register/Login

### Install as App:

Android Chrome: Menu → Install App → Add to Home Screen
iPhone Safari: Share → Add to Home Screen

### 📝 License

This project is free to use for personal and educational purposes.

### 👨‍💻 Developer

Developed as a complete social media solution with all modern features.

### 🙏 Credits

1. Bootstrap 5 - CSS Framework
2. Remix Icons - Icon Library
3. Google Fonts - Poppins Font

