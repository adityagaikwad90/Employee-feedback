<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include "config.php";

$employee_id = $_SESSION['user'];
$email = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback | EmpowerHR</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <nav>
        <h1>EmpowerHR</h1>
        <div>
            <a href="dashboard.php">Admin Dashboard</a>
            <a href="logout.php" style="margin-left: 10px;">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="glass-card">
            <h2>Welcome, <?php echo htmlspecialchars($employee_id); ?></h2>
            <p class="subtitle">We value your honest feedback to improve our workplace.</p>

            <form id="feedbackForm">
                <div class="form-group">
                    <input type="text" name="name" placeholder="Your Name" required>
                </div>

                <div class="form-group">
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" readonly>
                </div>

                <div class="form-group" style="display: flex; gap: 10px; margin-bottom: 20px;">
                    <select name="department" required
                        style="flex: 1; padding: 15px; background: rgba(0, 0, 0, 0.2); border: 1px solid var(--card-border); border-radius: 12px; color: var(--text-primary); outline: none;">
                        <option value="">Select Department</option>
                        <option>IT</option>
                        <option>HR</option>
                        <option>Finance</option>
                        <option>Sales</option>
                    </select>

                    <select name="category" required
                        style="flex: 1; padding: 15px; background: rgba(0, 0, 0, 0.2); border: 1px solid var(--card-border); border-radius: 12px; color: var(--text-primary); outline: none;">
                        <option value="">Select Category</option>
                        <option>Work Environment</option>
                        <option>Management</option>
                        <option>Salary & Benefits</option>
                    </select>
                </div>

                <div class="form-group">
                    <textarea name="message" placeholder="Type your feedback here..." required></textarea>
                </div>

                <div class="form-group">
                    <p style="margin-bottom: 10px; color: var(--text-secondary); font-size: 0.9rem;">Rating:</p>
                    <div class="rating-container">
                        <input type="radio" name="rating" id="r1" value="1" required><label for="r1">1</label>
                        <input type="radio" name="rating" id="r2" value="2"><label for="r2">2</label>
                        <input type="radio" name="rating" id="r3" value="3"><label for="r3">3</label>
                        <input type="radio" name="rating" id="r4" value="4"><label for="r4">4</label>
                        <input type="radio" name="rating" id="r5" value="5"><label for="r5">5</label>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Submit Feedback</button>
            </form>
        </div>

        <!-- <div style="margin-top: 40px; margin-bottom: 20px;">
            <h3 style="margin: 0; font-size: 1.5rem;">Recent Community Feedback</h3>
            <p style="color: var(--text-secondary); font-size: 0.9rem;">See what others are saying anonymousely.</p>
        </div>

        <div id="feedbackList" class="feedback-grid">
            Loaded via AJAX
        </div>
    </div> -->

        <!-- 🔥 AJAX SCRIPT -->
        <script>
            // Submit form using AJAX
            document.getElementById("feedbackForm").addEventListener("submit", function (e) {
                e.preventDefault();

                let formData = new FormData(this);

                fetch("submit.php", {
                    method: "POST",
                    body: formData
                })
                    .then(res => res.text())
                    .then(data => {
                        if (data.trim() === "success") {
                            alert("Feedback submitted successfully!");
                            loadFeedback(); // refresh list
                            document.getElementById("feedbackForm").reset();
                        } else {
                            alert("Error submitting feedback");
                        }
                    });
            });

            // Load feedback
            function loadFeedback() {
                fetch("fetch.php")
                    .then(res => res.text())
                    .then(data => {
                        document.getElementById("feedbackList").innerHTML = data;
                    });
            }

            // Load on page start
            loadFeedback();

        </script>

</body>

</html>