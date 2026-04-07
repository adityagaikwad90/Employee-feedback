<?php
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    header("Location: admin_login.php");
    exit;
}
include "config.php"; 

$sql = "SELECT * FROM feedback ORDER BY created_at DESC";
$result = $conn->query($sql);

$totalFeedbacks = 0;
$sumRating = 0;
$ratingCounts = [1 => 0, 2 => 0, 3 => 0, 4 => 0, 5 => 0];
$feedbacks = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $feedbacks[] = $row;
        $totalFeedbacks++;
        $rating = (int)$row['rating'];
        $sumRating += $rating;
        if (isset($ratingCounts[$rating])) {
            $ratingCounts[$rating]++;
        }
    }
}

$avgRating = $totalFeedbacks > 0 ? round($sumRating / $totalFeedbacks, 1) : 0;
$positiveCount = $ratingCounts[4] + $ratingCounts[5];
$criticalCount = $ratingCounts[1] + $ratingCounts[2];
$positivePercent = $totalFeedbacks > 0 ? round(($positiveCount / $totalFeedbacks) * 100) : 0;
$criticalPercent = $totalFeedbacks > 0 ? round(($criticalCount / $totalFeedbacks) * 100) : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Feedback System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<nav>
    <h1>EmpowerHR Admin</h1>
    <div>
        <a href="index.php">Submit Feedback</a>
        <a href="logout.php" style="margin-left: 10px;">Logout</a>
    </div>
</nav>

<div class="container dashboard-container">
    <h2>Analytics Dashboard</h2>
    <p class="subtitle">Review and analyze the latest insights from your team.</p>

    <!-- Analytics Section -->
    <div class="analytics-wrapper">
        <div class="stats-grid">
            <div class="stat-card glass-card">
                <h3>Total Feedbacks</h3>
                <div class="stat-value"><?php echo $totalFeedbacks; ?></div>
            </div>
            <div class="stat-card glass-card">
                <h3>Average Rating</h3>
                <div class="stat-value" style="color: #fbbf24;"><?php echo $avgRating; ?> <span style="font-size: 1.5rem;">★</span></div>
            </div>
            <div class="stat-card glass-card">
                <h3>Positive (4-5 ★)</h3>
                <div class="stat-value" style="color: #34d399;"><?php echo $positivePercent; ?>%</div>
            </div>
            <div class="stat-card glass-card">
                <h3>Needs Attention (1-2 ★)</h3>
                <div class="stat-value" style="color: #ef4444;"><?php echo $criticalPercent; ?>%</div>
            </div>
        </div>

        <div class="chart-container glass-card">
            <h3>Rating Distribution</h3>
            <div class="canvas-wrapper">
                <canvas id="ratingChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Feedback List -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 40px; margin-bottom: 20px;">
        <h3 style="margin: 0;">Recent Submissions</h3>
        <div style="display: flex; gap: 10px;">
            <a href="export_json.php" class="btn-primary" style="padding: 8px 15px; font-size: 0.9rem; text-decoration: none; width: auto; display: inline-block;">Export JSON</a>
            <a href="export_xml.php" class="btn-primary" style="padding: 8px 15px; font-size: 0.9rem; text-decoration: none; width: auto; display: inline-block; background: linear-gradient(135deg, var(--accent-color), #d97706);">Export XML</a>
        </div>
    </div>
    <div class="feedback-grid">
        <?php
        if (count($feedbacks) > 0) {
            foreach ($feedbacks as $row) {
                $name = htmlspecialchars($row['name']);
                $rating = htmlspecialchars($row['rating']);
                $message = nl2br(htmlspecialchars($row['message']));
                
                $raw_date = $row['created_at'];
                $timestamp = strtotime($raw_date);
                if ($timestamp) {
                    $date = date("M j, Y, g:i a", $timestamp);
                } else {
                    $date = htmlspecialchars($raw_date);
                }

                $department = htmlspecialchars($row['department'] ?? 'Unknown');
                $category = htmlspecialchars($row['category'] ?? 'General');

                echo '
                <div class="feedback-card">
                    <div class="header">
                        <div>
                            <div class="name">' . $name . '</div>
                            <div style="display: flex; gap: 8px; margin-top: 5px;">
                                <div style="font-size: 0.75rem; color: var(--accent-color); background: rgba(245, 158, 11, 0.1); padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(245, 158, 11, 0.2);">' . $department . '</div>
                                <div style="font-size: 0.75rem; color: #a78bfa; background: rgba(167, 139, 250, 0.1); padding: 2px 8px; border-radius: 4px; border: 1px solid rgba(167, 139, 250, 0.2);">' . $category . '</div>
                            </div>
                        </div>
                        <span class="rating">★ ' . $rating . '/5</span>
                    </div>
                    <div class="message">' . $message . '</div>
                    <div class="date">' . $date . '</div>
                </div>';
            }
        } else {
            echo '<div style="color: white; grid-column: 1/-1; text-align: center; background: rgba(0,0,0,0.2); padding: 40px; border-radius: 12px; border: 1px solid var(--card-border);">No feedback submitted yet.</div>';
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('ratingChart').getContext('2d');
    const chartData = [
        <?php echo $ratingCounts[1]; ?>,
        <?php echo $ratingCounts[2]; ?>,
        <?php echo $ratingCounts[3]; ?>,
        <?php echo $ratingCounts[4]; ?>,
        <?php echo $ratingCounts[5]; ?>
    ];
    
    // Only render chart if there is data
    if (chartData.some(val => val > 0)) {
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['1 Star', '2 Stars', '3 Stars', '4 Stars', '5 Stars'],
                datasets: [{
                    data: chartData,
                    backgroundColor: [
                        '#ef4444', // Red
                        '#f97316', // Orange
                        '#eab308', // Yellow
                        '#3b82f6', // Blue
                        '#22c55e'  // Green
                    ],
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '70%',
                plugins: {
                    legend: {
                        position: 'right',
                        labels: { color: '#f8fafc', font: { family: 'Outfit, sans-serif' }, padding: 20 }
                    }
                }
            }
        });
    } else {
        const wrapper = document.querySelector('.canvas-wrapper');
        wrapper.innerHTML = '<div style="display:flex; height:100%; align-items:center; justify-content:center; color: var(--text-secondary);">No rating data available yet.</div>';
    }
</script>
</body>
</html>
