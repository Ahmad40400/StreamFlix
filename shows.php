<?php
session_start();
require 'db_connect.php';

// Fetch all TV shows
$stmt = $pdo->query("SELECT * FROM shows");
$shows = $stmt->fetchAll();

// Get all unique genres for filter
$genreStmt = $pdo->query("SELECT DISTINCT genre FROM shows");
$genres = $genreStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StreamFlix - TV Shows</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #e50914;
            --dark: #141414;
            --light: #f5f5f5;
            --gray: #808080;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--dark);
            color: var(--light);
            min-height: 100vh;
        }
        
        .navbar {
            background-color: var(--dark);
            padding: 15px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.8rem;
            color: var(--primary) !important;
        }
        
        .nav-link {
            color: var(--light) !important;
            font-weight: 500;
            margin: 0 10px;
        }
        
        .nav-link.active {
            color: var(--primary) !important;
            font-weight: 600;
        }
        
        .hero {
            height: 60vh;
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            position: relative;
            margin-bottom: 40px;
        }
        
        .hero-content {
            z-index: 2;
            max-width: 600px;
        }
        
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        
        .section-title {
            font-weight: 600;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--primary);
        }
        
        .filter-btn {
            background: none;
            border: none;
            color: var(--light);
            margin-right: 10px;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        
        .filter-btn.active, .filter-btn:hover {
            background-color: var(--primary);
            color: white;
        }
        
        .movies-grid .row {
            display: flex;
            flex-wrap: wrap;
            margin-right: -15px;
            margin-left: -15px;
        }
        
        .movie-item {
            padding: 0 15px;
            margin-bottom: 30px;
        }
        
        .movie-card {
            background-color: #1a1a1a;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
            position: relative;
            height: 100%;
        }
        
        .movie-card:hover {
            transform: scale(1.03);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        
        .poster-container {
            height: 0;
            padding-bottom: 150%;
            position: relative;
            overflow: hidden;
        }
        
        .poster-container img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .movie-card:hover img {
            transform: scale(1.05);
        }
        
        .card-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0) 50%);
            opacity: 0;
            transition: opacity 0.3s ease;
            z-index: 1;
        }
        
        .movie-card:hover .card-overlay {
            opacity: 1;
        }
        
        .card-body {
            position: relative;
            z-index: 2;
            padding: 15px;
        }
        
        .card-title {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .rating {
            color: var(--primary);
        }
        
        .season-info {
            font-size: 0.85rem;
            color: var(--gray);
            margin-bottom: 5px;
        }
        
        .btn-watch {
            background-color: var(--primary);
            color: white;
            border: none;
            padding: 5px 15px;
            font-size: 0.8rem;
        }
        
        .btn-watchlist {
            background-color: transparent;
            color: white;
            border: 1px solid white;
            padding: 5px 10px;
            font-size: 0.8rem;
        }
        
        .show-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background-color: var(--primary);
            color: white;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 5;
        }
        
        footer {
            background-color: #000;
            padding: 50px 0 20px;
            margin-top: 50px;
        }
        
        footer h5 {
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .footer-links ul {
            list-style: none;
            padding: 0;
        }
        
        .footer-links li {
            margin-bottom: 10px;
        }
        
        .footer-links a {
            color: var(--gray);
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer-links a:hover {
            color: var(--light);
        }
        
        .social-icons a {
            color: var(--light);
            margin-right: 15px;
            font-size: 1.2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="main.php">STREAMFLIX</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="main.php">Movies</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="shows.php">TV Shows</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="#">Movies</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link" href="new_movies_and_shows.php">New & Popular</a>
                    </li>
                </ul>
                <!-- <div class="d-flex">
                    <div class="input-group me-3" style="width: 250px;">
                        <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Search..." id="searchInput">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div> -->
                   <?php if (isset($_SESSION["user"])): ?>
    <a href="watchlist.php" class="btn btn-outline-light me-2" title="Watchlist">
        <i class="fas fa-bookmark"></i>
    </a>
    <a href="logout.php" class="btn btn-danger">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
<?php else: ?>
    <a href="login.php" class="btn btn-outline-light me-2">Login</a>
    <a href="signup.php" class="btn btn-primary">Sign Up</a>
<?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <div class="hero" style="background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://assets.nflxext.com/ffe/siteui/vlv3/9d3533b2-0e2b-40b2-95e0-ecd7979cc88b/2b5a349c-2b31-4e99-bc02-64b5a6b80d66/US-en-20240311-popsignuptwoweeks-perspective_alpha_website_large.jpg');">
        <div class="container hero-content">
            <h1>Unlimited TV Shows</h1>
            <p>Binge-watch your favorite series and discover new ones.</p>
            <?php if (!isset($_SESSION["user"])): ?>
                <a href="signup.php" class="btn btn-primary btn-lg">Get Started</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <div class="search-container">
            <h3 class="section-title">Browse TV Shows</h3>
            <div class="row mb-4">
                <div class="col-md-6">
                    <div class="input-group mb-3">
                        <input type="text" class="form-control bg-dark text-white border-secondary" placeholder="Search shows..." id="showSearch">
                        <button class="btn btn-outline-secondary" type="button">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="genre-filter">
                        <span class="me-2">Filter by:</span>
                        <button class="filter-btn active" data-genre="all">All</button>
                        <?php foreach ($genres as $genre): ?>
                            <button class="filter-btn" data-genre="<?= htmlspecialchars(strtolower($genre)) ?>"><?= htmlspecialchars($genre) ?></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="movies-grid" id="showGrid">
            <div class="row">
                <?php foreach ($shows as $show): ?>
                    <div class="col-lg-3 col-md-4 col-sm-6 mb-4 movie-item" data-genre="<?= htmlspecialchars(strtolower($show['genre'])) ?>">
                        <div class="movie-card h-100">
                            <?php if ($show['is_new']): ?>
                                <span class="show-badge">NEW</span>
                            <?php endif; ?>
                            <div class="poster-container">
                                <img src="<?= htmlspecialchars($show['poster']) ?>" class="card-img-top img-fluid" alt="<?= htmlspecialchars($show['title']) ?>">
                            </div>
                            <div class="card-overlay"></div>
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($show['title']) ?></h5>
                                <p class="card-text"><span class="rating">★ <?= htmlspecialchars($show['rating']) ?></span>/10</p>
                                <p class="card-text season-info"><?= htmlspecialchars($show['seasons']) ?> Seasons | <?= htmlspecialchars($show['episodes']) ?> Episodes</p>
                                <p class="card-text"><small><?= htmlspecialchars($show['genre']) ?></small></p>
                                <div class="d-flex justify-content-between mt-3">
                                    <a href="<?= htmlspecialchars($show['trailer_link']) ?>" target="_blank" class="btn btn-sm btn-watch">
                                        <i class="fas fa-play"></i> Trailer
                                    </a>
                                    <?php if (isset($_SESSION["user"])): ?>
<form method="post" action="add_to_watchlist.php">
    <input type="hidden" name="show_id" value="<?= $show['id'] ?>">
    <button type="submit" class="btn btn-sm btn-watchlist" title="Add to Watchlist">
        <i class="fas fa-plus"></i>
    </button>
</form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <h5>STREAMFLIX</h5>
                    <p>The best streaming platform for movies and TV shows. Watch anywhere, anytime.</p>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-facebook"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-md-3 footer-links">
                    <h5>Navigation</h5>
                    <ul>
                        <li><a href="main.php">Movies</a></li>
                        <li><a href="shows.php" class="active">TV Shows</a></li>
                        <!-- <li><a href="#">Movies</a></li> -->
                        <li><a href="#">New & Popular</a></li>
                    </ul>
                </div>
                <div class="col-md-3 footer-links">
                    <h5>Legal</h5>
                    <ul>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Cookie Preferences</a></li>
                    </ul>
                </div>
                <div class="col-md-3 footer-links">
                    <h5>Help</h5>
                    <ul>
                        <li><a href="faq.html">FAQ</a></li>
                        <li><a href="conatcat.html">Contact Us</a></li>
                        <!-- <li><a href="account.html">Account</a></li> -->
                    </ul>
                </div>
            </div>
            <div class="text-center mt-4">
                <p class="text-muted">© 2023 StreamFlix. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Search functionality for shows
        document.getElementById('showSearch').addEventListener('input', function() {
            const searchValue = this.value.toLowerCase();
            const showItems = document.querySelectorAll('#showGrid .movie-item');
            
            showItems.forEach(item => {
                const title = item.querySelector('.card-title').textContent.toLowerCase();
                if (title.includes(searchValue)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });
        
        // Genre filter functionality
        const filterButtons = document.querySelectorAll('.filter-btn');
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                const genre = this.getAttribute('data-genre');
                const showItems = document.querySelectorAll('#showGrid .movie-item');
                
                showItems.forEach(item => {
                    if (genre === 'all' || item.getAttribute('data-genre') === genre) {
                        item.style.display = 'block';
                    } else {
                        item.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>