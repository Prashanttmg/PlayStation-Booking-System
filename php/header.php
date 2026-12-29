
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = !empty($_SESSION['UserID']);
$userName = $_SESSION['Name'] ?? 'User';
?>
?>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="google-site-verification" content="7BOQ4xSt18HrjviE1atMpOQkRfJ4ihU7cw3o91jVLLs" />
<title>Namuz PlayStation | Gaming Center in Imadol, Lalitpur</title>
    <meta name="description"
    content="Visit Namuz PlayStation in Imadol, Lalitpur. Enjoy PS5, PS4 gaming, online bookings, tournaments and a premium gaming experience.">
    <meta name="robots" content="index, follow">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    text-decoration: none;
    font-family: 'Poppins', sans-serif;
}

header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: rgba(0, 0, 0, 0.78);
    backdrop-filter: blur(5px);
    padding: 12px 30px;
    z-index: 1000;
    font-weight: 550;
    transition: all 0.3s ease;
}

header.scrolled {
    padding: 4px 35px;
}

header.scrolled .logo img {
    height: 44px;
    width: 44px;
}

.navbar {
    display: flex;
    align-items: center;
    justify-content: flex-start;
}

.nav-left {
    margin-left: 200px;
}

.nav-left,
.nav-right {
    display: flex;
    align-items: center;
    gap: 30px;
}

.navbar a {
    color: #b8b1a0;
    font-size: 15px;
    transition: 0.3s;
}

.navbar a:hover {
    color: #c9a84c;
}

.logo {
    margin: 0 40px;
}

.logo img {
    height: 60px;
    width: 60px;
    border-radius: 50%;
    transition: 0.3s;
}

.logo img:hover {
    transform: scale(1.1);
}

.login {
    margin-left: auto;
}

.login-btn {
    background: #222;
    border: 2px solid #c9a84c;
    color: white !important;
    padding: 10px 25px;
    border-radius: 15px;
    font-weight: 600;
}

.login-btn:hover {
    background: #c9a84c;
}

.user-menu {
    position: relative;
    display: inline-block;
}

.user-btn {
    background: none;
    border: 2px solid #c9a84c;
    color: white;
    padding: 10px 20px;
    border-radius: 25px;
    cursor: pointer;
    font-size: 16px;
}

.dropdown {
    display: none;
    position: absolute;
    right: 0;
    top: 50px;
    background: #1b1b1b;
    min-width: 180px;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0,0,0,0.5);
}

.dropdown a {
    display: block;
    padding: 12px 15px;
    color: white;
}

.dropdown a:hover {
    background: #c9a84c;
    color: black;
}

.user-menu.active .dropdown {
    display: block;
}

/* Hamburger hidden on desktop */
.menu-toggle {
    display: none;
}

/* MOBILE NAVIGATION ONLY */
@media (max-width: 768px) {

    header,
    header.scrolled {
        padding: 10px 16px;
    }

    .navbar {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    .logo {
        margin: 0;
        order: 1;
    }

    .logo img,
    header.scrolled .logo img {
        width: 48px;
        height: 48px;
    }

    .menu-toggle {
        display: block;
        order: 2;
        background: transparent;
        color: #c9a84c;
        border: 2px solid #c9a84c;
        border-radius: 6px;
        font-size: 25px;
        width: 45px;
        height: 42px;
        cursor: pointer;
    }

    .nav-left,
    .nav-right,
    .login {
        display: none;
        width: 100%;
        margin: 0;
        order: 3;
    }

    .navbar.mobile-open .nav-left,
    .navbar.mobile-open .nav-right,
    .navbar.mobile-open .login {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 0;
    }

    .nav-left {
        border-top: 1px solid #444;
        margin-top: 12px;
    }

    .nav-left a,
    .nav-right a {
        padding: 14px 10px;
        border-bottom: 1px solid #292929;
        font-size: 15px;
        text-align: center;
    }

    .navbar.mobile-open .login {
        align-items: center;
        padding: 15px 0;
    }

    .login-btn {
        display: inline-block;
        text-align: center;
    }

    .user-menu {
        width: 100%;
        text-align: center;
    }

    .dropdown {
        position: static;
        width: 100%;
        margin-top: 10px;
    }

    .user-btn {
        max-width: 100%;
    }
}
</style>
</head>

<body>

<header class="header">

    <nav class="navbar" id="navbar">

        <div class="nav-left">
            <a href="index.php">Home</a>
            <a href="index.php#about">About</a>
            <a href="index.php#games">Games</a>
            <a href="index.php#Console">Console</a>
        </div>

        <div class="logo">
            <a href="index.php">
                <img src="images/logo.png" alt="Namuz PlayStation">
            </a>
        </div>

        <div class="nav-right">

            <?php if(isset($_SESSION['UserID'])) { ?>
                <a href="booking.php">Booking</a>
            <?php } else { ?>
                <a href="login.php">Booking</a>
            <?php } ?>

            <a href="tournament.php">Tournament</a>
            <a href="index.php#contact">Contact</a>

        </div>

        <div class="login">

    <?php if ($isLoggedIn) { ?>

        <div class="user-menu">

            <button type="button" class="user-btn">
                👤 <?php echo htmlspecialchars($userName); ?>
            </button>

            <div class="dropdown">
                <a href="booking.php">Book Now</a>
                <a href="my_booking.php">My Bookings</a>
                <a href="logout.php">Logout</a>
            </div>

        </div>

    <?php } else { ?>

        <a href="login.php" class="login-btn">Login</a>

    <?php } ?>

</div>

        <!-- MOBILE MENU BUTTON -->
        <button
            type="button"
            class="menu-toggle"
            id="menuToggle"
            aria-label="Toggle navigation"
            aria-expanded="false"
            aria-controls="navbar"
        >
            ☰
        </button>

    </nav>

</header>

<script>
const header = document.querySelector('.header');
const userBtn = document.querySelector('.user-btn');
const userMenu = document.querySelector('.user-menu');

const navbar = document.querySelector('.navbar');
const menuToggle = document.querySelector('#menuToggle');

window.addEventListener('scroll', () => {
    header.classList.toggle('scrolled', window.scrollY > 50);
});

// Hamburger menu
menuToggle.addEventListener('click', () => {
    const opened = navbar.classList.toggle('mobile-open');

    menuToggle.innerHTML = opened ? '✕' : '☰';
});

// Close menu after clicking navigation links
navbar.querySelectorAll('.nav-left a, .nav-right a')
.forEach(link => {
    link.addEventListener('click', () => {
        navbar.classList.remove('mobile-open');
        menuToggle.innerHTML = '☰';
    });
});

// User dropdown
if (userBtn && userMenu) {
    userBtn.addEventListener('click', e => {
        e.stopPropagation();
        userMenu.classList.toggle('active');
    });

    document.addEventListener('click', e => {
        if (!userMenu.contains(e.target)) {
            userMenu.classList.remove('active');
        }
    });
}

/* Close mobile menu when clicking outside */
document.addEventListener('click', function(e) {

    if(!navbar.contains(e.target)) {
        navbar.classList.remove('mobile-open');
        menuToggle.innerHTML = '☰';
        menuToggle.setAttribute('aria-expanded', 'false');
    }

});
</script>

</body>
