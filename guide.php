<?php
// Guide Detail Page
require_once 'config.php';

$guide_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$guide_id) redirect('index.php');

// Get guide details
$result = mysqli_query($conn, "
    SELECT g.*, c.name as cat_name, c.id as cat_id 
    FROM guides g 
    JOIN categories c ON c.id = g.category_id 
    WHERE g.id = $guide_id
");
$guide = mysqli_fetch_assoc($result);

if (!$guide) redirect('index.php');

// Handle comment submission
$comment_error = '';
$comment_success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_comment'])) {
    if (!isLoggedIn()) {
        $comment_error = 'You must be logged in to post a comment.';
    } else {
        $comment_text = sanitize($conn, $_POST['comment']);
        if (strlen($comment_text) < 3) {
            $comment_error = 'Comment must be at least 3 characters long.';
        } else {
            $user_id = (int)$_SESSION['user_id'];
            mysqli_query($conn, "INSERT INTO comments (user_id, guide_id, comment) VALUES ($user_id, $guide_id, '$comment_text')");
            $comment_success = 'Your comment was posted successfully!';
        }
    }
}

// Get comments for this guide
$comments = mysqli_query($conn, "
    SELECT c.*, u.name as user_name 
    FROM comments c 
    JOIN users u ON u.id = c.user_id 
    WHERE c.guide_id = $guide_id 
    ORDER BY c.created_at DESC
");
$comment_count = mysqli_num_rows($comments);

// Get related guides (same category, exclude current)
$related = mysqli_query($conn, "
    SELECT g.*, c.name as cat_name 
    FROM guides g 
    JOIN categories c ON c.id = g.category_id 
    WHERE g.category_id = {$guide['cat_id']} AND g.id != $guide_id 
    LIMIT 3
");

// Parse platforms (comma separated)
$platforms = array_map('trim', explode(',', $guide['top_platforms']));

// Parse steps (newline separated)
$steps = array_filter(array_map('trim', explode("\n", $guide['steps'])));
// Remove "1." style prefixes if present
$steps_clean = [];
foreach ($steps as $step) {
    $steps_clean[] = preg_replace('/^\d+\.\s*/', '', $step);
}

// Parse tips
$tips = array_filter(array_map('trim', explode("\n", $guide['tips'])));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($guide['title']); ?> - <?php echo SITE_NAME; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include 'includes/navbar.php'; ?>

<!-- Guide Header -->
<section class="guide-detail-header">
    <div class="container">
        <nav aria-label="breadcrumb" style="margin-bottom:16px;">
            <ol class="breadcrumb" style="background:none;padding:0;margin:0;">
                <li class="breadcrumb-item"><a href="index.php" style="color:rgba(255,255,255,0.7);">Home</a></li>
                <li class="breadcrumb-item">
                    <a href="category.php?id=<?php echo $guide['cat_id']; ?>" style="color:rgba(255,255,255,0.7);">
                        <?php echo htmlspecialchars($guide['cat_name']); ?>
                    </a>
                </li>
                <li class="breadcrumb-item active" style="color:white;"><?php echo htmlspecialchars(substr($guide['title'],0,40)); ?>...</li>
            </ol>
        </nav>
        <span style="background:rgba(255,255,255,0.15);padding:5px 14px;border-radius:50px;font-size:0.8rem;font-weight:600;margin-bottom:14px;display:inline-block;">
            <?php echo htmlspecialchars($guide['cat_name']); ?>
        </span>
        <h1><?php echo htmlspecialchars($guide['title']); ?></h1>
        <p style="opacity:0.8;margin-top:14px;max-width:700px;font-size:1rem;line-height:1.7;">
            <?php echo htmlspecialchars($guide['description']); ?>
        </p>
        <small style="opacity:0.6;">
            Posted on <?php echo date('F j, Y', strtotime($guide['created_at'])); ?> &bull; 
            <?php echo $comment_count; ?> Comment<?php echo $comment_count!=1?'s':''; ?>
        </small>
    </div>
</section>

<section class="section-pad">
    <div class="container">
        <div class="row g-4">
            <!-- Main Content -->
            <div class="col-lg-8">

                <!-- Steps -->
                <div class="guide-content-box">
                    <h4>📋 Step-by-Step Guide</h4>
                    <?php if (!empty($steps_clean)): ?>
                    <ol class="steps-list">
                        <?php foreach ($steps_clean as $step): ?>
                        <li><?php echo htmlspecialchars($step); ?></li>
                        <?php endforeach; ?>
                    </ol>
                    <?php else: ?>
                    <p style="color:#6b7280;">No steps listed for this guide.</p>
                    <?php endif; ?>
                </div>

                <!-- Top Platforms -->
                <?php if (!empty($guide['top_platforms'])): ?>
                <div class="guide-content-box">
                    <h4>🏆 Top Platforms & Websites</h4>
                    <p style="color:#6b7280;font-size:0.9rem;margin-bottom:16px;">
                        These are the most recommended platforms to get started:
                    </p>
                    <div>
                        <?php foreach ($platforms as $platform): ?>
                        <span class="platform-badge"><?php echo htmlspecialchars($platform); ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Tips -->
                <?php if (!empty($guide['tips'])): ?>
                <div class="guide-content-box">
                    <h4>💡 Profit Tips</h4>
                    <?php
                    $tips_arr = array_filter(array_map('trim', explode("\n", $guide['tips'])));
                    foreach ($tips_arr as $tip):
                        if (!$tip) continue;
                    ?>
                    <div class="tip-box">✅ <?php echo htmlspecialchars($tip); ?></div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <!-- Comments Section -->
                <div class="comment-box">
                    <h4 style="font-weight:700;margin-bottom:24px;padding-bottom:12px;border-bottom:2px solid #f3f4f6;">
                        💬 Comments (<?php echo $comment_count; ?>)
                    </h4>

                    <!-- Comment Form -->
                    <?php if ($comment_error): ?>
                    <div class="alert-custom alert-error"><?php echo $comment_error; ?></div>
                    <?php endif; ?>
                    <?php if ($comment_success): ?>
                    <div class="alert-custom alert-success"><?php echo $comment_success; ?></div>
                    <?php endif; ?>

                    <?php if (isLoggedIn()): ?>
                    <form method="POST" style="margin-bottom:28px;">
                        <div style="display:flex;gap:12px;align-items:flex-start;">
                            <div class="comment-avatar" style="flex-shrink:0;">
                                <?php echo strtoupper(substr($_SESSION['user_name'],0,1)); ?>
                            </div>
                            <div style="flex:1;">
                                <textarea name="comment" class="form-control" rows="3"
                                    placeholder="Share your experience or ask a question..."
                                    style="border-radius:10px;border:1.5px solid #e5e7eb;resize:none;padding:12px;"
                                    required></textarea>
                                <button type="submit" name="submit_comment" class="btn-primary-custom" style="margin-top:10px;font-size:0.88rem;padding:8px 22px;">
                                    Post Comment
                                </button>
                            </div>
                        </div>
                    </form>
                    <?php else: ?>
                    <div style="background:#f3f4f6;border-radius:10px;padding:16px;text-align:center;margin-bottom:24px;">
                        <p style="margin:0;color:#6b7280;font-size:0.92rem;">
                            <a href="login.php" style="color:#2563eb;font-weight:600;">Login</a> or 
                            <a href="signup.php" style="color:#2563eb;font-weight:600;">Sign Up</a> 
                            to post a comment.
                        </p>
                    </div>
                    <?php endif; ?>

                    <!-- Comments List -->
                    <?php if ($comment_count === 0): ?>
                    <div style="text-align:center;padding:30px 0;color:#9ca3af;">
                        <div style="font-size:2rem;margin-bottom:10px;">💬</div>
                        <p>No comments yet. Be the first to share your thoughts!</p>
                    </div>
                    <?php else: ?>
                    <?php while ($comment = mysqli_fetch_assoc($comments)): ?>
                    <div class="comment-item">
                        <div class="comment-avatar">
                            <?php echo strtoupper(substr($comment['user_name'],0,1)); ?>
                        </div>
                        <div>
                            <div class="comment-meta">
                                <strong style="color:#111827;"><?php echo htmlspecialchars($comment['user_name']); ?></strong>
                                &bull; <?php echo date('M j, Y', strtotime($comment['created_at'])); ?>
                            </div>
                            <div class="comment-text"><?php echo nl2br(htmlspecialchars($comment['comment'])); ?></div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- About This Category -->
                <div class="guide-content-box" style="margin-bottom:20px;">
                    <h5 style="font-weight:700;margin-bottom:12px;">About This Category</h5>
                    <p style="font-size:0.88rem;color:#6b7280;margin-bottom:16px;">
                        Explore more guides in the 
                        <strong><?php echo htmlspecialchars($guide['cat_name']); ?></strong> category.
                    </p>
                    <a href="category.php?id=<?php echo $guide['cat_id']; ?>" class="btn-primary-custom" style="width:100%;text-align:center;font-size:0.88rem;">
                        View All <?php echo htmlspecialchars($guide['cat_name']); ?> Guides
                    </a>
                </div>

                <!-- Related Guides -->
                <?php if (mysqli_num_rows($related) > 0): ?>
                <div class="guide-content-box">
                    <h5 style="font-weight:700;margin-bottom:16px;">Related Guides</h5>
                    <?php while ($rel = mysqli_fetch_assoc($related)): ?>
                    <a href="guide.php?id=<?php echo $rel['id']; ?>" style="display:block;padding:12px;border-radius:10px;background:#f9fafb;margin-bottom:10px;text-decoration:none;transition:background 0.2s;" onmouseover="this.style.background='#eff6ff'" onmouseout="this.style.background='#f9fafb'">
                        <div style="font-size:0.82rem;color:#2563eb;font-weight:600;margin-bottom:4px;">
                            <?php echo htmlspecialchars($rel['cat_name']); ?>
                        </div>
                        <div style="font-size:0.92rem;font-weight:600;color:#111827;line-height:1.4;">
                            <?php echo htmlspecialchars($rel['title']); ?>
                        </div>
                    </a>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>

                <!-- Search Box -->
                <div class="guide-content-box" style="margin-top:20px;">
                    <h5 style="font-weight:700;margin-bottom:12px;">Search Guides</h5>
                    <form action="search.php" method="GET">
                        <div style="display:flex;gap:8px;">
                            <input type="text" name="q" class="form-control" placeholder="Type keyword..." style="border-radius:8px;font-size:0.9rem;">
                            <button type="submit" class="btn-primary-custom" style="padding:8px 14px;font-size:0.88rem;white-space:nowrap;">Go</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
