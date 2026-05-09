<?php
// Category Page - shows all categories or guides for a specific category
require_once 'config.php';

$cat_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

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

if ($cat_id > 0) {
    // Show guides for a specific category
    $cat_result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $cat_id");
    $category = mysqli_fetch_assoc($cat_result);

    if (!$category) {
        redirect('category.php');
    }

    $guides = mysqli_query($conn, "
        SELECT g.*, c.name as cat_name 
        FROM guides g 
        JOIN categories c ON c.id = g.category_id 
        WHERE g.category_id = $cat_id 
        ORDER BY g.created_at DESC
    ");
    $guide_count = mysqli_num_rows($guides);
    $icon  = $cat_icons[$category['name']] ?? '📚';
}

// Get all categories (for sidebar or overview)
$all_categories = mysqli_query($conn, "
    SELECT c.*, COUNT(g.id) as guide_count 
    FROM categories c 
    LEFT JOIN guides g ON g.category_id = c.id 
    GROUP BY c.id
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo $cat_id > 0 ? htmlspecialchars($category['name']).' Guides' : 'All Categories'; ?>
        - <?php echo SITE_NAME; ?>
    </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<?php if ($cat_id > 0): ?>
<!-- Specific Category Header -->
<section class="guide-detail-header">
    <div class="container">
        <nav aria-label="breadcrumb" style="margin-bottom:16px;">
            <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
                <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.7);">Home</a></li>
                <li class="breadcrumb-item"><a href="category.php" style="color:rgba(255,255,255,0.7);">Categories</a></li>
                <li class="breadcrumb-item active" style="color:white;"><?php echo htmlspecialchars($category['name']); ?></li>
            </ol>
        </nav>
        <div style="font-size:3rem;margin-bottom:12px;"><?php echo $icon; ?></div>
        <h1 style="font-size:2.2rem;"><?php echo htmlspecialchars($category['name']); ?> Guides</h1>
        <p style="opacity:0.8;margin-top:10px;"><?php echo htmlspecialchars($category['description']); ?></p>
        <span style="background:rgba(255,255,255,0.15);padding:6px 16px;border-radius:50px;font-size:0.85rem;">
            <?php echo $guide_count; ?> Guides Available
        </span>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <?php if ($guide_count === 0): ?>
            <div class="col-12 text-center py-5">
                <div style="font-size:3rem;margin-bottom:16px;">📭</div>
                <h4 style="color:#6b7280;">No guides in this category yet</h4>
                <p style="color:#9ca3af;">Check back soon or explore other categories.</p>
                <a href="category.php" class="btn-primary-custom" style="margin-top:10px;">Browse All Categories</a>
            </div>
            <?php else: ?>
            <?php while ($guide = mysqli_fetch_assoc($guides)): ?>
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
            <?php endwhile; endif; ?>
        </div>

        <!-- Other Categories -->
        <div class="mt-5 pt-4" style="border-top:2px solid #f3f4f6;">
            <h4 style="font-weight:700;margin-bottom:24px;">Explore Other Categories</h4>
            <div class="row g-3">
            <?php
            mysqli_data_seek($all_categories, 0);
            while ($cat = mysqli_fetch_assoc($all_categories)):
                if ($cat['id'] == $cat_id) continue;
                $ic = $cat_icons[$cat['name']] ?? '📚';
                $cl = $cat_classes[$cat['name']] ?? 'default';
            ?>
            <div class="col-lg-4 col-md-6">
                <a href="category.php?id=<?php echo $cat['id']; ?>" class="category-card cat-<?php echo $cl; ?>">
                    <div class="card-body" style="padding:20px 24px;">
                        <span style="font-size:1.6rem;margin-right:12px;"><?php echo $ic; ?></span>
                        <strong><?php echo htmlspecialchars($cat['name']); ?></strong>
                        <span class="guide-count" style="float:right;"><?php echo $cat['guide_count']; ?> guides</span>
                    </div>
                </a>
            </div>
            <?php endwhile; ?>
            </div>
        </div>
    </div>
</section>

<?php else: ?>
<!-- All Categories Overview -->
<section class="guide-detail-header">
    <div class="container">
        <div class="section-badge" style="background:rgba(255,255,255,0.15);color:white;">Browse</div>
        <h1 style="font-size:2.4rem;margin-top:10px;">All Categories</h1>
        <p style="opacity:0.8;margin-top:10px;">Explore our earning guides across different categories</p>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <?php
            mysqli_data_seek($all_categories, 0);
            while ($cat = mysqli_fetch_assoc($all_categories)):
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
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
