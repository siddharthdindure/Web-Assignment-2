<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = htmlspecialchars(trim($_POST['fullname'] ?? ''));
    $email    = htmlspecialchars(trim($_POST['email'] ?? ''));
    $phone    = htmlspecialchars(trim($_POST['phone'] ?? ''));
    $dob      = htmlspecialchars(trim($_POST['dob'] ?? ''));
    $course   = htmlspecialchars(trim($_POST['course'] ?? ''));
    $address  = nl2br(htmlspecialchars(trim($_POST['address'] ?? '')));
    $app_id   = "APP-" . rand(10000, 99999);
} else {
    header("Location: index.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Application Submitted</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card">
    <div class="success-badge">Registration Successful! Application ID: <?php echo $app_id; ?></div>
    <h2>Submitted Application Details</h2>
    <table>
      <tr><th>Full Name</th><td><?php echo $fullname; ?></td></tr>
      <tr><th>Email Address</th><td><?php echo $email; ?></td></tr>
      <tr><th>Phone Number</th><td><?php echo $phone; ?></td></tr>
      <tr><th>Date of Birth</th><td><?php echo $dob; ?></td></tr>
      <tr><th>Selected Program</th><td><?php echo $course; ?></td></tr>
      <tr><th>Address</th><td><?php echo $address; ?></td></tr>
    </table>
    <button onclick="window.print()">Print Confirmation</button>
    <a href="index.html" style="display:block; text-align:center; margin-top:1rem; color:#2563eb;">Back to Form</a>
  </div>
</body>
</html>