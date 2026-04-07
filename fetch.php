<?php
include "config.php";

$sql = "SELECT * FROM feedback ORDER BY id DESC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $name = htmlspecialchars($row['name']);
        $rating = (int)$row['rating'];
        $department = htmlspecialchars($row['department'] ?? 'General');
        $category = htmlspecialchars($row['category'] ?? 'General');
        $message = nl2br(htmlspecialchars($row['message']));
        
        $raw_date = $row['created_at'] ?? 'now';
        $timestamp = strtotime($raw_date);
        $date = $timestamp ? date("M j, Y", $timestamp) : "Recently";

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

$conn->close();
?>