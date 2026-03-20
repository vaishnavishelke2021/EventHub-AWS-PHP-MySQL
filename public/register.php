<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Cloud Event Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

<div class="form-wrapper">

    <!-- blurry hero.png background -->
    <div class="form-bg"></div>
    <div class="form-bg-overlay"></div>

    <div class="form-box">

        <div class="form-box-header">
            <!-- <span class="form-label">&#9679; Cloud Event Hub 2026</span> -->
            <h2>Event Registration</h2>
        </div>

        <form action="submit_registration.php" method="POST">

            <div class="field-group">
                <label>Full Name</label>
                <div class="input-group">
                    <i class="ri-user-line"></i>
                    <input type="text" name="full_name" placeholder="Jane Doe" required>
                </div>
            </div>

            <div class="field-group">
                <label>Email Address</label>
                <div class="input-group">
                    <i class="ri-mail-line"></i>
                    <input type="email" name="email" placeholder="jane@company.com" required>
                </div>
            </div>

            <div class="field-group">
                <label>Phone Number</label>
                <div class="input-group">
                    <i class="ri-phone-line"></i>
                    <input type="text" name="phone" placeholder="+91 98765 43210" required>
                </div>
            </div>

            <div class="field-group">
                <label>Select Event</label>
                <div class="select-group">
                    <select name="event_name" required>
                        <option value="">Choose a track</option>
                        <option>AWS Workshop</option>
                        <option>DevOps Bootcamp</option>
                        <option>AI Summit</option>
                    </select>
                </div>
            </div>

            <div class="field-group">
                <label>Ticket Type</label>
                <div class="select-group">
                    <select name="ticket_type" required>
                        <option value="">Choose ticket</option>
                        <option>Standard</option>
                        <option>VIP</option>
                        <option>Student</option>
                    </select>
                </div>
            </div>

            <div class="form-submit">
                <button type="submit" class="primary-btn large-btn">
                    Complete Registration &rarr;
                </button>
            </div>

        </form>
    </div>

</div>
<?php if (isset($_GET['status'])): ?>
<div id="popup" class="popup <?php echo $_GET['status']; ?>">
    <div class="popup-content">
        <?php if ($_GET['status'] == 'success'): ?>
            <h3>🎉 Registration Successful!</h3>
            <p>Your seat has been reserved. Check your email for confirmation.</p>
        <?php else: ?>
            <h3>⚠️ Registration Failed</h3>
            <p>Something went wrong. Please try again.</p>
        <?php endif; ?>
        <button onclick="closePopup()">Close</button>
    </div>
</div>
<script>
function closePopup() {
    document.getElementById('popup').style.display = 'none';
}
</script>
<?php endif; ?>
</body>
</html>