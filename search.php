<?php
// Search Page
require_once 'config.php';

$query = isset($_GET['q']) ? sanitize($conn, $_GET['q']) : '';
$results = [];
$result_count = 0;

if (!empty($query)) {
    $search_result = mysqli_query($conn, "
        SELECT g.*, c.name as cat_name 
        FROM guides g 
        JOIN categories c ON c.id = g.category_id 
        WHERE g.title LIKE '%$query%' 
           OR g.description LIKE '%$query%' 
           OR g.steps LIKE '%$query%'
           OR c.name LIKE '%$query%'
        ORDER BY g.created_at DESC
    ");
    $result_count = mysqli_num_rows($search_result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Search Header -->
<section class="search-header">
    <div class="container">
        <div class="section-badge" style="background:rgba(255,255,255,0.15);color:white;">Search</div>
        <h1 style="color:white;font-weight:800;font-size:2.2rem;margin:10px 0;">Find a Guide</h1>
        <p style="color:rgba(255,255,255,0.8);margin-bottom:24px;">
            Search through our collection of earning guides
        </p>
        <form action="search.php" method="GET">
            <div class="hero-search-box" style="max-width:600px;">
                <input type="text" name="q" value="<?php echo htmlspecialchars($query); ?>"
                    placeholder="Try: Fiverr, Binance, YouTube, freelancing...">
                <button type="submit">Search</button>
            </div>
        </form>
    </div>
</section>

<section class="section-pad">
    <div class="container">

        <?php if (!empty($query)): ?>
        <!-- Search Results Header -->
        <div style="margin-bottom:30px;">
            <h4 style="font-weight:700;color:#111827;">
                <?php if ($result_count > 0): ?>
                    Found <?php echo $result_count; ?> result<?php echo $result_count!=1?'s':''; ?> for 
                    "<span style="color:#2563eb;"><?php echo htmlspecialchars($query); ?></span>"
                <?php else: ?>
                    No results for "<span style="color:#2563eb;"><?php echo htmlspecialchars($query); ?></span>"
                <?php endif; ?>
            </h4>
        </div>

        <?php if ($result_count === 0): ?>
        <!-- No Results -->
        <div style="text-align:center;padding:60px 20px;">
            <div style="font-size:3.5rem;margin-bottom:16px;">🔍</div>
            <h4 style="color:#6b7280;margin-bottom:10px;">No guides found</h4>
            <p style="color:#9ca3af;margin-bottom:24px;">
                Try different keywords like "Fiverr", "Bitcoin", "YouTube monetization"
            </p>
            <a href="category.php" class="btn-primary-custom">Browse All Categories</a>
        </div>

        <?php else: ?>
        <!-- Results Grid -->
        <div class="row g-4">
            <?php while ($guide = mysqli_fetch_assoc($search_result)): ?>
            <div class="col-lg-4 col-md-6">
                <div class="guide-card card">
                    <div class="card-body">
                        <span class="category-tag"><?php echo htmlspecialchars($guide['cat_name']); ?></span>
                        <h5><?php echo htmlspecialchars($guide['title']); ?></h5>
                        <p>
                            <?php
                            // Highlight search keyword in description
                            $desc = htmlspecialchars(substr($guide['description'], 0, 130));
                            $highlighted = str_ireplace(
                                htmlspecialchars($query),
                                '<mark style="background:#fef9c3;padding:0 2px;border-radius:3px;">'.htmlspecialchars($query).'</mark>',
                                $desc
                            );
                            echo $highlighted;
                            ?>...
                        </p>
                        <a href="guide.php?id=<?php echo $guide['id']; ?>" class="btn-read">Read Guide &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>

        <?php else: ?>
        <!-- No query - show popular searches -->
        <div class="text-center" style="padding:30px 0 20px;">
            <h4 style="font-weight:700;margin-bottom:20px;">Popular Search Terms</h4>
            <div style="display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-bottom:50px;">
                <?php
                $popular = ['Fiverr','Upwork','Bitcoin','Binance','YouTube','Freelancing','Crypto Trading','Passive Income'];
                foreach ($popular as $term):
                ?>
                <a href="search.php?q=<?php echo urlencode($term); ?>" class="platform-badge" style="text-decoration:none;font-size:0.9rem;padding:8px 18px;">
                    <?php echo $term; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Show all guides -->
        <h4 style="font-weight:700;margin-bottom:24px;">All Guides</h4>
        <div class="row g-4">
            <?php
            $all_guides = mysqli_query($conn, "SELECT g.*, c.name as cat_name FROM guides g JOIN categories c ON c.id = g.category_id ORDER BY g.created_at DESC");
            while ($guide = mysqli_fetch_assoc($all_guides)):
            ?>
            <div class="col-lg-4 col-md-6">
                <div class="guide-card card">
                    <div class="card-body">
                        <span class="category-tag"><?php echo htmlspecialchars($guide['cat_name']); ?></span>
                        <h5><?php echo htmlspecialchars($guide['title']); ?></h5>
                        <p><?php echo htmlspecialchars(substr($guide['description'], 0, 120)); ?>...</p>
                        <a href="guide.php?id=<?php echo $guide['id']; ?>" class="btn-read">Read Guide &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
