<?php
require_once 'src/config/database.php';


$sql = "SELECT * FROM categories";
$stmt = $pdo->query($sql);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);


$search = '';
if(isset($_GET['search'])){
    $search = trim($_GET['search']);
}

$sql = "SELECT courses.*, categories.name AS category_name
        FROM courses
        INNER JOIN categories
        ON courses.catgorie_id = categories.id
        WHERE courses.etat = 'publie'
        AND courses.titre LIKE :search
        ORDER BY courses.prix asc";

$stmt = $pdo->prepare($sql);
$stmt->execute(['search' => '%'. $search . '%']);

$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<meta charset="UTF-8">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillNest | Online Learning Platform</title>

    <script src="https://unpkg.com/lucide@latest"></script>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: Arial, sans-serif;
            background: #081225;
            color: #f8fafc;
        }

        a {
            text-decoration: none;
        }

        /* NAVBAR */

        nav {
            width: 100%;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #0b1930;
            border-bottom: 1px solid #1e3150;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 25px;
            font-weight: bold;
            color: white;
        }

        .logo-icon {
            width: 42px;
            height: 42px;
            background: #2563eb;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-icon i {
            width: 24px;
            height: 24px;
        }

        .logo span {
            color: #60a5fa;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 32px;
            list-style: none;
        }

        .nav-links a {
            color: #a9b8cc;
            font-size: 14px;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: #60a5fa;
        }

        .nav-buttons {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .login {
            color: white;
            padding: 11px 18px;
            border: 1px solid #334968;
            border-radius: 8px;
            transition: 0.3s;
        }

        .login:hover {
            border-color: #60a5fa;
        }

        .register {
            color: white;
            background: #2563eb;
            padding: 12px 20px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .register:hover {
            background: #1d4ed8;
        }

        /* HERO */

        .hero {
            min-height: 570px;
            padding: 100px 8%;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 80% 40%, #173c78 0%, transparent 35%),
                linear-gradient(120deg, #081225, #10284b);
        }

        .hero-content {
            max-width: 680px;
            position: relative;
            z-index: 2;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 16px;
            background: #162f56;
            color: #93c5fd;
            border: 1px solid #284b7b;
            border-radius: 30px;
            font-size: 13px;
            margin-bottom: 28px;
        }

        .hero-label i {
            width: 17px;
            height: 17px;
        }

        .hero h1 {
            font-size: 58px;
            line-height: 1.15;
            letter-spacing: -2px;
            margin-bottom: 24px;
        }

        .hero h1 span {
            color: #60a5fa;
        }

        .hero p {
            color: #a9b8cc;
            font-size: 17px;
            line-height: 1.8;
            max-width: 550px;
            margin-bottom: 32px;
        }

        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 16px 25px;
            background: #2563eb;
            color: white;
            border-radius: 9px;
            font-weight: bold;
            transition: 0.3s;
        }

        .hero-btn:hover {
            background: #1d4ed8;
            transform: translateY(-3px);
        }

        .hero-btn i {
            width: 19px;
            height: 19px;
        }

        .hero-decoration {
            position: absolute;
            right: 12%;
            width: 320px;
            height: 320px;
            border: 1px solid #31558d;
            border-radius: 50%;
            opacity: 0.4;
        }

        .hero-decoration::before {
            content: "";
            position: absolute;
            inset: 35px;
            border: 1px solid #31558d;
            border-radius: 50%;
        }

        .hero-decoration::after {
            content: "";
            position: absolute;
            inset: 75px;
            border: 1px solid #31558d;
            border-radius: 50%;
        }

        /* STATS */

        .stats {
            display: flex;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 25px;
            padding: 38px 8%;
            background: #0d1c34;
            border-top: 1px solid #203553;
            border-bottom: 1px solid #203553;
        }

        .stat-item {
            text-align: center;
        }

        .stat-item h2 {
            color: #60a5fa;
            font-size: 30px;
            margin-bottom: 8px;
        }

        .stat-item p {
            color: #94a3b8;
            font-size: 14px;
        }

        /* GENERAL SECTION */

        .section {
            padding: 85px 8%;
        }

        .section-header {
            margin-bottom: 38px;
        }

        .section-label {
            color: #60a5fa;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: 32px;
            margin-bottom: 12px;
        }

        .section-description {
            color: #94a3b8;
            line-height: 1.7;
            font-size: 15px;
        }

        /* CARDS CONTAINER */

        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 22px;
        }

        /* CATEGORY CARDS */

        .category-card {
            flex: 1 1 210px;
            background: #101f38;
            border: 1px solid #233956;
            border-radius: 15px;
            padding: 28px;
            transition: 0.3s;
        }

        .category-card:hover {
            transform: translateY(-6px);
            border-color: #3b82f6;
            background: #142847;
        }

        .category-icon {
            width: 52px;
            height: 52px;
            background: #1b3761;
            color: #60a5fa;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 13px;
            margin-bottom: 22px;
        }

        .category-icon i {
            width: 25px;
            height: 25px;
        }

        .category-card h3 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .category-card p {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.7;
        }

        /* COURSES */

        .courses-section {
            background: #0b172b;
        }

        /* COURSE SEARCH INPUT */

        .course-search {
            width: 100%;
            max-width: 520px;
            margin: 0 0 30px;
            position: relative;
        }

 

        .course-search input {
            width: 100%;
            padding: 16px 20px 16px 52px;
            background: #101f38;
            color: #f8fafc;
            border: 1px solid #263b59;
            border-radius: 12px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .course-search input::placeholder {
            color: #94a3b8;
        }

        .course-search input:focus {
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        .course-card {
            flex: 1 1 270px;
            max-width: 360px;
            background: #111f36;
            border: 1px solid #263b59;
            border-radius: 16px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            transition: 0.3s;
        }

        .course-card:hover {
            transform: translateY(-7px);
            border-color: #3b82f6;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
        }

        .course-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
        }

        .course-icon {
            width: 48px;
            height: 48px;
            background: #1b3761;
            color: #60a5fa;
            padding: 12px;
            border-radius: 12px;
        }

        .course-tag {
            color: #93c5fd;
            background: #1b3761;
            padding: 7px 11px;
            border-radius: 7px;
            font-size: 12px;
        }

.course-search {
    display: flex;
    gap: 10px;
}

.course-search input {
    padding: 16px 20px;
}

.course-search button {
    padding: 0 22px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s;
}

.course-search button:hover {
    background: #1d4ed8;
}

        .course-card h3 {
            font-size: 20px;
            margin-bottom: 13px;
            line-height: 1.4;
        }

        .course-description {
            color: #94a3b8;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 22px;
        }

        .course-info {
            display: flex;
            flex-wrap: wrap;
            gap: 9px;
            margin-bottom: 22px;
        }

        .course-info span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #cbd5e1;
            background: #1a2b45;
            padding: 8px 10px;
            border-radius: 7px;
            font-size: 12px;
        }

        .course-info i {
            width: 14px;
            height: 14px;
            color: #60a5fa;
        }

        .course-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
            padding-top: 18px;
            border-top: 1px solid #263b59;
        }

        .course-price {
            color: #60a5fa;
            font-size: 19px;
            font-weight: bold;
        }

        .course-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            color: #93c5fd;
            font-size: 13px;
            font-weight: bold;
            transition: 0.3s;
        }

        .course-link:hover {
            color: white;
        }

        .course-link i {
            width: 16px;
            height: 16px;
        }

        .empty-message {
            width: 100%;
            padding: 35px;
            text-align: center;
            color: #94a3b8;
            background: #101f38;
            border: 1px solid #263b59;
            border-radius: 12px;
        }

        /* CTA */

        .cta {
            margin: 0 8% 85px;
            padding: 55px 35px;
            text-align: center;
            background: linear-gradient(120deg, #153b78, #1d4ed8);
            border-radius: 20px;
        }

        .cta h2 {
            font-size: 30px;
            margin-bottom: 15px;
        }

        .cta p {
            color: #dbeafe;
            line-height: 1.7;
            margin-bottom: 25px;
        }

        .cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 13px 23px;
            color: #1d4ed8;
            background: white;
            border-radius: 8px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-tous {
    padding: 14px 22px;
    background: #374151;
    color: white;
    border-radius: 12px;
    font-size: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.3s;
    white-space: nowrap;
}

.btn-tous:hover {
    background: #4b5563;
}

        .cta-btn:hover {
            transform: translateY(-3px);
        }

        /* FOOTER */

        footer {
            padding: 35px 8%;
            background: #0b1930;
            border-top: 1px solid #203553;
        }

        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .footer-logo {
            font-size: 20px;
            font-weight: bold;
            color: white;
        }

        .footer-logo span {
            color: #60a5fa;
        }

        footer p {
            color: #94a3b8;
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 850px) {

            nav {
                padding: 18px 5%;
            }

            .nav-links {
                gap: 15px;
            }

            .hero h1 {
                font-size: 45px;
            }

            .hero-decoration {
                right: -100px;
            }

        }

        @media (max-width: 650px) {

            nav {
                flex-wrap: wrap;
                gap: 18px;
            }

            .nav-links {
                display: none;
            }

            .nav-buttons {
                margin-left: auto;
            }

            .hero {
                padding: 75px 6%;
                min-height: 480px;
            }

            .hero h1 {
                font-size: 38px;
            }

            .hero p {
                font-size: 15px;
            }

            .hero-decoration {
                display: none;
            }

            .section {
                padding: 60px 6%;
            }

            .section-title {
                font-size: 27px;
            }

            .course-card {
                max-width: none;
            }

            .stats {
                padding: 30px 5%;
            }

            .stat-item {
                flex: 1 1 120px;
            }

            .cta {
                margin: 0 6% 60px;
                padding: 40px 20px;
            }

            .cta h2 {
                font-size: 24px;
            }

            .footer-content {
                flex-direction: column;
                text-align: center;
            }

        }

    </style>

</head>

<body>

    <!-- NAVBAR -->

    <nav>

        <a href="index.php" class="logo">

            <div class="logo-icon">
                <i data-lucide="graduation-cap"></i>
            </div>

            Skill<span>Nest</span>

        </a>

        <ul class="nav-links">

            <li><a href="index.php">Home</a></li>
            <li><a href="#categories">Categories</a></li>
            <li><a href="#courses">Courses</a></li>

        </ul>

        <div class="nav-buttons">

            <a href="conecter.php" class="login">Login</a>
            <a href="register.php" class="register">Register</a>

        </div>

    </nav>


    <!-- HERO -->

    <section class="hero">

        <div class="hero-decoration"></div>

        <div class="hero-content">

            <div class="hero-label">
                <i data-lucide="sparkles"></i>
                Learn Something New Every Day
            </div>

            <h1>
                Learn New Skills.
                <br>
                <span>Build Your Future.</span>
            </h1>

            <p>
                Discover high-quality online courses, improve your knowledge
                and develop the skills you need to achieve your professional goals.
            </p>

            <a href="#courses" class="hero-btn">
                Explore Courses
                <i data-lucide="arrow-right"></i>
            </a>

        </div>

    </section>


    <!-- STATISTICS -->

    <section class="stats">

        <div class="stat-item">
            <h2>25+</h2>
            <p>Available Courses</p>
        </div>

        <div class="stat-item">
            <h2>6+</h2>
            <p>Learning Categories</p>
        </div>

        <div class="stat-item">
            <h2>8+</h2>
            <p>Expert Instructors</p>
        </div>

        <div class="stat-item">
            <h2>3</h2>
            <p>Learning Levels</p>
        </div>

    </section>


    <!-- CATEGORIES -->

    <section class="section" id="categories">

        <div class="section-header">

            <p class="section-label">Explore & Discover</p>

            <h2 class="section-title">
                Browse Categories
            </h2>

            <p class="section-description">
                Explore different topics and find what inspires you.
            </p>

        </div>

        <div class="cards">

            <?php foreach ($categories as $category): ?>

                <div class="category-card">

                    <div class="category-icon">
                        <i data-lucide="layers"></i>
                    </div>

                    <h3>
                        <?= htmlspecialchars($category['name']) ?>
                    </h3>

                    <p>
                        <?= htmlspecialchars($category['description'] ?? '') ?>
                    </p>

                </div>

            <?php endforeach; ?>

        </div>

    </section>


    <!-- FEATURED COURSES -->

    <section class="section courses-section" id="courses">

        <div class="section-header">

            <p class="section-label">Start Learning</p>

            <h2 class="section-title">
                Featured Courses
            </h2>

            <p class="section-description">
                Discover our latest published courses and start learning today.
            </p>

        </div>

        <form method='GET' action="index.php#courses" class="course-search">



            <input
                type="text"
                name="search"
                id="courseSearch"
                placeholder="Search for a course..."
                value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                autocomplete="off"
            >
                <button type="submit">Search</button>
                <a href="index.php#courses" class="btn-tous">Tous</a>
            </form>

        <div class="cards">

            <?php if (count($courses) > 0): ?>

                <?php foreach ($courses as $course): ?>

                    <div class="course-card">

                        <div class="course-top">

                            <i data-lucide="book-open" class="course-icon"></i>

                            <span class="course-tag">
                                <?= htmlspecialchars($course['category_name']) ?>
                            </span>

                        </div>

                        <h3>
                            <?= htmlspecialchars($course['titre']) ?>
                        </h3>

                        <p class="course-description">
                            <?= htmlspecialchars($course['cours_description'] ?? '') ?>
                        </p>

                        <div class="course-info">

                            <span>
                                <i data-lucide="user"></i>
                                <?= htmlspecialchars($course['formateur']) ?>
                            </span>

                            <span>
                                <i data-lucide="signal"></i>
                                <?= htmlspecialchars($course['niveau'],ENT_QUOTES , 'UTF-8') ?>
                            </span>

                        </div>

                        <div class="course-bottom">

                            <p class="course-price">
                                <?= number_format($course['prix'], 2) ?> DH
                            </p>

                            <a href="conecter.php" class="course-link">
                                Learn More
                                <i data-lucide="arrow-right"></i>
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <p class="empty-message">
                    No published courses available yet.
                </p>

            <?php endif; ?>

        </div>

    </section>


    <!-- CALL TO ACTION -->

    <section class="cta">

        <h2>Ready to Start Learning?</h2>

        <p>
            Create your account and discover a world of knowledge with SkillNest.
        </p>

        <a href="register.php" class="cta-btn">
            Create Your Account
            <i data-lucide="arrow-right"></i>
        </a>

    </section>


    <!-- FOOTER -->

    <footer>

        <div class="footer-content">

            <div class="footer-logo">
                Skill<span>Nest</span>
            </div>

            <p>
                © 2026 SkillNest. All Rights Reserved.
            </p>

            <p>
                Learn Without Limits.
            </p>

        </div>

    </footer>


    <!-- LUCIDE ICONS -->

    <script>

        // JavaScript filtering will be added together

    </script>

    <script>
        lucide.createIcons();
    </script>

</body>

</html>
