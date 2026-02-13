<?php
include "db.php";

$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $location = mysqli_real_escape_string($conn, $_POST['location']);
    $requirement = mysqli_real_escape_string($conn, $_POST['requirement']);

    $sql = "INSERT INTO contacts2 (name, mobile, email, location, requirement)
            VALUES ('$name', '$mobile', '$email', '$location', '$requirement')";

    if (mysqli_query($conn, $sql)) {
        $success = "Thank you! Our team will contact you shortly 🚀";
    } else {
        $success = "Something went wrong. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Work With Me | Sakshi Shinde</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<section class="section">
    <h2>Let's Grow Your Brand</h2>

    <form method="POST" class="lead-form">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="text" name="mobile" placeholder="Mobile Number" required>
        <input type="email" name="email" placeholder="Email Address" required>
        <input type="text" name="location" placeholder="City / Location" required>
        <textarea name="requirement" placeholder="Tell us your requirement (Social Media / Website / Branding etc.)" required></textarea>
        <button type="submit">Submit</button>
    </form>

    <p><?php echo $success; ?></p>
</section>

</body>
</html>