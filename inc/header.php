<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My PHP Test Site</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f9; }
        header { background: #007bff; color: white; padding: 15px; }
        footer { background: #333; color: white; text-align: center; padding: 10px; margin-top: 20px; }
        main { padding: 20px; min-height: 70vh; background: white; width: 80%; margin: 20px auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); border-radius: 8px; }
        nav a {
            color: white; text-decoration: none; margin-right: 20px;
            font-weight: bold; transition: opacity 0.3s;
        }
        nav a:hover { opacity: 0.7; }
        .active { text-decoration: underline; }
    </style>
</head>
<body>
<header>
    <h1>My PHP Site</h1>
    <nav>
        <a href="?page=home" class="<?= ($activePage === 'home') ? 'active' : '' ?>">Home</a>
        <a href="?page=about" class="<?= ($activePage === 'about') ? 'active' : '' ?>">About</a>
        <a href="?page=contact" class="<?= ($activePage === 'contact') ? 'active' : '' ?>">Contact</a>
    </nav>
</header>
<main>
