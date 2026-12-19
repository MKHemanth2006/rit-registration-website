<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.html");
    exit;
}

date_default_timezone_set("Asia/Kolkata");

$labels = ["name" => "Name", "email" => "Email", "phone" => "Mobile", "dob" => "Date of Birth", "gender" => "Gender", "department" => "Department", "course" => "Course", "academic_year" => "Academic Year", "qualification" => "Previous Qualification", "address" => "Address"];
$allowed = ["gender" => ["Female", "Male", "Other"], "department" => ["Computer Science & Engineering", "Information Science & Engineering", "Electronics & Communication Engineering", "Electrical & Electronics Engineering", "Civil Engineering", "Mechanical Engineering", "Computer Science & Engineering (AI & ML)", "Artificial Intelligence & Machine Learning", "Artificial Intelligence & Data Science", "Computer Science & Engineering (Cybersecurity)", "Electronics Engineering (VLSI Design & Technology)", "Master of Business Administration (MBA)"], "course" => ["B.E.", "M.Tech", "MBA"], "academic_year" => ["2026-27", "2027-28"], "qualification" => ["SSLC (10th)", "PUC / 12th", "Diploma", "B.E. / B.Tech", "Other"]];
$data = [];
$errors = [];
$regId = 0;

foreach ($labels as $key => $label) {
    $value = $_POST[$key] ?? "";
    $data[$key] = is_string($value) ? trim($value) : "";
    if ($data[$key] === "") $errors[] = "$label is required.";
    elseif (isset($allowed[$key]) && !in_array($data[$key], $allowed[$key], true)) $errors[] = "Invalid $label.";
}
if ($data["email"] !== "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email.";
if ($data["phone"] !== "" && !preg_match('/^[6-9][0-9]{9}$/', $data["phone"])) $errors[] = "Invalid mobile number.";
if ($data["dob"] !== "" && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data["dob"])) $errors[] = "Invalid date of birth.";

// Photograph: JPG/PNG only, max 2 MB
$photoName = "";
$ext = "";
$file = $_FILES["photo"] ?? null;
if (!$file || $file["error"] === UPLOAD_ERR_NO_FILE) {
    $errors[] = "Photograph is required.";
} elseif ($file["error"] !== UPLOAD_ERR_OK) {
    $errors[] = "Photograph upload failed.";
} elseif ($file["size"] > 2 * 1024 * 1024) {
    $errors[] = "Photograph must be under 2 MB.";
} else {
    $info = @getimagesize($file["tmp_name"]);
    $types = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png"];
    if (!$info || !isset($types[$info[2]])) $errors[] = "Photograph must be a JPG or PNG image.";
    else $ext = $types[$info[2]];
}

if (!$errors) {
    $photoName = bin2hex(random_bytes(8)) . "." . $ext;
    $path = __DIR__ . "/uploads/" . $photoName;
    if (!move_uploaded_file($file["tmp_name"], $path)) {
        $errors[] = "Could not save the photograph.";
    } else {
        try {
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            require "db.php";
            $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
            $conn->set_charset("utf8mb4");
            $stmt = $conn->prepare("INSERT INTO students (name, email, phone, dob, gender, department, course, academic_year, qualification, address, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssssss", $data["name"], $data["email"], $data["phone"], $data["dob"], $data["gender"], $data["department"], $data["course"], $data["academic_year"], $data["qualification"], $data["address"], $photoName);
            $stmt->execute();
            $regId = $stmt->insert_id;
            $conn->close();
        } catch (mysqli_sql_exception $ex) {
            @unlink($path);
            $errors[] = $ex->getCode() === 1062 ? "This email is already registered." : "Could not save your details. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Registration Status | Rajeev Institute of Technology</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
  <a class="brand" href="index.html"><img src="images/logo.jpg" alt="RIT logo"><span>Rajeev Institute of Technology<small>Hassan, Karnataka</small></span></a>
  <button id="menuBtn" aria-label="Menu">&#9776;</button>
  <nav><ul><li><a href="index.html">Home</a></li><li><a href="about.html">About</a></li><li><a href="departments.html">Departments</a></li><li><a href="courses.html">Courses</a></li><li><a href="principal.html">Principal</a></li><li><a href="faculty.html">Faculty</a></li><li><a href="register.html">Register</a></li><li><a href="contact.html">Contact</a></li></ul></nav>
</header>
<main>
<?php if (!$errors): ?>
<div class="card success slip">
<div class="slip-head"><img src="images/logo.jpg" alt="RIT logo"><div><strong>Rajeev Institute of Technology, Hassan</strong><br><span>Registration Acknowledgement</span></div></div>
<h1>Registration Successful!</h1>
<p>Your details have been submitted successfully.</p>
<p class="regno">Registration No: <b><?= sprintf("RIT-%s-%04d", date("Y"), $regId) ?></b><br>Date: <?= date("d M Y, h:i A") ?></p>
<img class="photo" src="uploads/<?= htmlspecialchars($photoName) ?>" alt="Student photograph">
<table>
<?php foreach ($labels as $key => $label): ?>
<tr><th><?= $label ?></th><td><?= htmlspecialchars($data[$key]) ?></td></tr>
<?php endforeach; ?>
</table>
<button type="button" class="btn gold noprint" onclick="window.print()">Download Acknowledgement</button>
<a class="btn noprint" href="index.html">Back to Home</a>
<p class="note noprint">Tip: in the window that opens, choose "Save as PDF" as the destination.</p>
</div>
<?php else: ?>
<div class="card">
<h1>Registration Failed</h1>
<ul><?php foreach ($errors as $err): ?><li class="error"><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul>
<a class="btn" href="register.html">Try Again</a>
</div>
<?php endif; ?>
</main>
<footer>
  <p>Rajeev Institute of Technology, Plot 1-D, Growth Center, Industrial Area, B-M Bypass Road, Hassan, Karnataka - 573201</p>
  <p>Admissions: 78926 91110 | info@rithassan.ac.in | <a href="https://www.instagram.com/rithsn_official/" target="_blank" rel="noopener">Instagram</a> &middot; <a href="https://www.linkedin.com/school/rajeev-institute-of-technology-hassan/" target="_blank" rel="noopener">LinkedIn</a> &middot; <a href="https://www.facebook.com/706825409397912/posts/803697766377342/" target="_blank" rel="noopener">Facebook</a></p>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>
