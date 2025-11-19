<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo Config::SITE_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <a href="<?php echo BASE_URL; ?>/home/index" class="logo"><?php echo Config::SITE_NAME; ?></a>

            <div class="search-box">
                <input type="text" id="searchInput" placeholder="Search products...">
                <button onclick="searchProducts()">Search</button>
            </div>

            <ul class="nav-menu">
                <li><a href="<?php echo BASE_URL; ?>/home/index">Home</a></li>
                <li><a href="<?php echo BASE_URL; ?>/product/index">Products</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="<?php echo BASE_URL; ?>/cart/index">Cart (<span id="cartCount">0</span>)</a></li>

                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <li><a href="<?php echo BASE_URL; ?>/admin/index">Admin</a></li>
                    <?php endif; ?>

                    <li class="dropdown">
                        <a href="#" class="dropbtn"><?php echo htmlspecialchars($_SESSION['username']); ?></a>
                        <div class="dropdown-content">
                            <a href="<?php echo BASE_URL; ?>/auth/logout">Logout</a>
                        </div>
                    </li>
                <?php else: ?>
                    <li><a href="<?php echo BASE_URL; ?>/auth/login">Login</a></li>
                    <li><a href="<?php echo BASE_URL; ?>/auth/register">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <main class="main-content">

