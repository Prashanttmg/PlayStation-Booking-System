
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            text-decoration: none;
            font-family: 'Poppins', sans-serif;
        }

        body {
            overflow-x: hidden;
        }

        /* HEADER */
        header {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.88);
            backdrop-filter: blur(8px);
            padding: 12px 30px;
            z-index: 1000;
            font-weight: 550;
            transition: all 0.3s ease;
        }

        header.scrolled {
            padding: 5px 30px;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .nav-left,
        .nav-right {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .navbar a {
            color: #b8b1a0;
            font-size: 14px;
            transition: 0.3s;
        }

        .navbar a:hover {
            color: #c9a84c;
        }

        /* LOGO */
        .logo {
            margin: 0 25px;
        }

        .logo img {
            height: 60px;
            width: 60px;
            border-radius: 50%;
            object-fit: cover;
            transition: 0.3s;
        }

        .logo img:hover {
            transform: scale(1.1);
        }

        header.scrolled .logo img {
            height: 44px;
            width: 44px;
        }

        /* LOGIN */
        .login {
            margin-left: 20px;
        }

        .login-btn {
            background: #222;
            border: 2px solid #c9a84c;
            color: white !important;
            padding: 9px 20px;
            border-radius: 15px;
            font-weight: 600;
        }

        .login-btn:hover {
            background: #c9a84c;
            color: black !important;
        }

        /* USER MENU */
        .user-menu {
            position: relative;
            display: inline-block;
        }

        .user-btn {
            background: none;
            border: 2px solid #c9a84c;
            color: white;
            padding: 9px 15px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            max-width: 180px;
        }

        .dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 48px;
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

        /* HAMBURGER BUTTON */
        .menu-toggle {
            display: none;
            background: none;
            border: 2px solid #c9a84c;
            color: #c9a84c;
            font-size: 25px;
            padding: 3px 12px;
            border-radius: 6px;
            cursor: pointer;
        }

        /* MOBILE RESPONSIVE */
        @media screen and (max-width: 900px) {

            header {
                padding: 10px 15px;
            }

            .navbar {
                flex-wrap: wrap;
                justify-content: space-between;
            }

            .logo {
                margin: 0;
                order: 1;
            }

            .logo img {
                height: 48px;
                width: 48px;
            }

            .menu-toggle {
                display: block;
                order: 2;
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
                align-items: center;
                justify-content: center;
                gap: 0;
            }

            .nav-left {
                border-top: 1px solid #333;
                margin-top: 12px;
            }

            .nav-left a,
            .nav-right a {
                width: 100%;
                text-align: center;
                padding: 12px;
                font-size: 15px;
            }

            .login {
                padding: 12px 0 8px;
            }

            .login-btn {
                display: inline-block;
                text-align: center;
            }

            .user-menu {
                width: 100%;
                text-align: center;
            }

            .user-btn {
                max-width: 90%;
            }

            .dropdown {
                position: static;
                width: 90%;
                margin: 8px auto;
            }

            .navbar.mobile-open .nav-right {
                border-top: 1px solid #333;
            }

            header.scrolled {
                padding: 7px 15px;
            }
        }

        /* SMALL PHONES */
        @media screen and (max-width: 380px) {
            .logo img {
                height: 42px;
                width: 42px;
            }

            .menu-toggle {
                font-size: 22px;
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

            <?php if(isset($_SESSION['UserID'])) { ?>

                <div class="user-menu">

                    <button type="button" class="user-btn">
                        👤 <?php echo htmlspecialchars($_SESSION['Name']); ?>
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
const navbar = document.querySelector('#navbar');
const menuToggle = document.querySelector('#menuToggle');

const userBtn = document.querySelector('.user-btn');
const userMenu = document.querySelector('.user-menu');

/* Scroll effect */
window.addEventListener('scroll', function() {
    header.classList.toggle('scrolled', window.scrollY > 50);
});

/* Mobile hamburger menu */
menuToggle.addEventListener('click', function() {

    const isOpen = navbar.classList.toggle('mobile-open');

    menuToggle.innerHTML = isOpen ? '✕' : '☰';
    menuToggle.setAttribute('aria-expanded', isOpen);

});

/* Close mobile menu after selecting a link */
navbar.querySelectorAll('.nav-left a, .nav-right a, .login-btn')
.forEach(function(link) {

    link.addEventListener('click', function() {
        navbar.classList.remove('mobile-open');
        menuToggle.innerHTML = '☰';
        menuToggle.setAttribute('aria-expanded', 'false');
    });

});

/* User dropdown */
if(userBtn && userMenu) {

    userBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        userMenu.classList.toggle('active');
    });

    document.addEventListener('click', function(e) {
        if(!userMenu.contains(e.target)) {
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
