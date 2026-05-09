<?php
// Home Page - Online Earning Guide Platform
require_once 'config.php';

// Get all categories with guide count
$categories = mysqli_query($conn, "
    SELECT c.*, COUNT(g.id) as guide_count 
    FROM categories c 
    LEFT JOIN guides g ON g.category_id = c.id 
    GROUP BY c.id
");

// Get featured/latest guides
$featured_guides = mysqli_query($conn, "
    SELECT g.*, c.name as cat_name 
    FROM guides g 
    JOIN categories c ON c.id = g.category_id 
    ORDER BY g.created_at DESC 
    LIMIT 6
");

// Category icons and color classes
$cat_icons = [
    'Freelancing' => '💼',
    'Crypto'      => '₿',
    'YouTube'     => '▶',
];
$cat_classes = [
    'Freelancing' => 'freelancing',
    'Crypto'      => 'crypto',
    'YouTube'     => 'youtube',
];

// Stats for hero
$total_guides = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM guides"))['c'];
$total_users  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM users"))['c'];
$total_cats   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM categories"))['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Learn to Earn Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="section-badge">🚀 Start Earning Today</div>
                <h1>Learn to Earn <span>Money Online</span> the Right Way</h1>
                <p>Discover proven methods to earn through Freelancing, Crypto, and YouTube. Step-by-step guides for beginners and professionals.</p>

                <!-- Search Box -->
                <form action="search.php" method="GET">
                    <div class="hero-search-box">
                        <input type="text" name="q" placeholder="Search guides... e.g. Fiverr, Binance, YouTube">
                        <button type="submit">Search</button>
                    </div>
                </form>

                <div class="hero-stats">
                    <div class="stat">
                        <h3><?php echo $total_guides; ?>+</h3>
                        <p>Earning Guides</p>
                    </div>
                    <div class="stat">
                        <h3><?php echo $total_cats; ?></h3>
                        <p>Categories</p>
                    </div>
                    <div class="stat">
                        <h3><?php echo $total_users; ?>+</h3>
                        <p>Learners</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="section-pad bg-light-custom">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge">Categories</div>
            <h2 class="section-title">Choose Your Earning Path</h2>
            <p class="section-subtitle">Pick a category and start exploring step-by-step guides</p>
        </div>
        <div class="row g-4">
            <?php
            mysqli_data_seek($categories, 0);
            while ($cat = mysqli_fetch_assoc($categories)):
                $icon  = $cat_icons[$cat['name']] ?? '📚';
                $class = $cat_classes[$cat['name']] ?? 'default';
            ?>
            <div class="col-lg-4 col-md-6">
                <a href="category.php?id=<?php echo $cat['id']; ?>" class="category-card cat-<?php echo $class; ?>">
                    <div class="card-body">
                        <div class="card-icon icon-<?php echo $class; ?>"><?php echo $icon; ?></div>
                        <h5><?php echo htmlspecialchars($cat['name']); ?></h5>
                        <p><?php echo htmlspecialchars($cat['description']); ?></p>
                        <span class="guide-count"><?php echo $cat['guide_count']; ?> Guides</span>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Featured Guides -->
<section class="section-pad">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <div class="section-badge">Latest</div>
                <h2 class="section-title mb-0">Featured Guides</h2>
            </div>
            <a href="category.php" class="btn-primary-custom" style="font-size:0.88rem;">View All</a>
        </div>
        <div class="row g-4">
            <?php while ($guide = mysqli_fetch_assoc($featured_guides)): ?>
            <div class="col-lg-4 col-md-6">
                <div class="guide-card card">
                    <div class="card-body">
                        <span class="category-tag"><?php echo htmlspecialchars($guide['cat_name']); ?></span>
                        <h5><?php echo htmlspecialchars($guide['title']); ?></h5>
                        <p><?php echo htmlspecialchars(substr($guide['description'], 0, 110)); ?>...</p>
                        <a href="guide.php?id=<?php echo $guide['id']; ?>" class="btn-read">Read Guide &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Why Section -->
<section class="section-pad bg-light-custom">
    <div class="container">
        <div class="text-center mb-5">
            <div class="section-badge">Why Us</div>
            <h2 class="section-title">Why Learn with EarningGuide?</h2>
            <p class="section-subtitle">Everything you need to start your online earning journey</p>
        </div>
        <div class="row g-4 text-center">
            <?php
            $features = [
                ['💡','Beginner Friendly','All guides are written in plain, simple language with step-by-step instructions.'],
                ['🔒','Safe & Trusted','We only recommend legitimate, trusted platforms like Fiverr, Upwork, and Binance.'],
                ['💬','Community','Join thousands of learners. Comment and share your experience on every guide.'],
                ['🆓','100% Free','All guides are completely free. No subscriptions or hidden fees.'],
            ];
            foreach ($features as $f):
            ?>
            <div class="col-lg-3 col-md-6">
                <div style="background:white;border-radius:16px;padding:32px 24px;box-shadow:var(--card-shadow);">
                    <div style="font-size:2.5rem;margin-bottom:16px;"><?php echo $f[0]; ?></div>
                    <h5 style="font-weight:700;margin-bottom:10px;"><?php echo $f[1]; ?></h5>
                    <p style="font-size:0.88rem;color:#6b7280;margin:0;"><?php echo $f[2]; ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<?php if (!isLoggedIn()): ?>
<section class="section-pad" style="background:linear-gradient(135deg,#1e3a8a,#2563eb);">
    <div class="container text-center">
        <h2 style="color:white;font-weight:800;font-size:2rem;margin-bottom:12px;">
            Ready to Start Earning Online?
        </h2>
        <p style="color:rgba(255,255,255,0.8);margin-bottom:30px;font-size:1rem;">
            Create a free account to comment, save guides, and track your progress.
        </p>
        <a href="signup.php" class="btn-primary-custom" style="background:white;color:#1e3a8a;font-weight:800;">
            Create Free Account
        </a>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
