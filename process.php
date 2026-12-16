<?php
// Server-side processing: never rely only on browser-side validation.
function clean(string $value): string {
    return trim($value);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$fields = [
    "full_name", "dob", "gender", "email", "phone", "address",
    "city", "state", "pincode", "qualification", "institution",
    "year", "course"
];

$data = [];
foreach ($fields as $field) {
    $data[$field] = clean($_POST[$field] ?? "");
}

$errors = [];

foreach (["full_name", "dob", "gender", "email", "phone", "address",
          "city", "state", "pincode", "qualification", "institution", "year"] as $required) {
    if ($data[$required] === "") {
        $errors[] = "Please provide " . str_replace("_", " ", $required) . ".";
    }
}

if ($data["email"] !== "" && !filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Please enter a valid email address.";
}
if ($data["phone"] !== "" && !preg_match('/^[0-9]{10}$/', $data["phone"])) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}
if ($data["pincode"] !== "" && !preg_match('/^[0-9]{6}$/', $data["pincode"])) {
    $errors[] = "PIN code must contain exactly 6 digits.";
}
if ($data["year"] !== "" && (!ctype_digit($data["year"]) || (int)$data["year"] < 1950 || (int)$data["year"] > 2100)) {
    $errors[] = "Please enter a valid year of completion.";
}
if (empty($_POST["declaration"])) {
    $errors[] = "Please accept the declaration before submitting.";
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, "UTF-8");
}

if ($errors) {
    http_response_code(422);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Submission</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="site-header">
    <div class="brand-mark">OA</div>
    <div><h1>Online Application Portal</h1><p>Application status</p></div>
</header>
<main class="container result-container">
<?php if ($errors): ?>
    <section class="status-card error-card">
        <div class="status-icon">!</div>
        <h2>Application not submitted</h2>
        <p>Please correct the following information:</p>
        <ul class="error-list">
            <?php foreach ($errors as $error): ?>
                <li><?= e($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <a class="secondary-btn" href="index.php">← Go back to form</a>
    </section>
<?php else: ?>
    <section class="status-card success-card">
        <div class="status-icon">✓</div>
        <span class="eyebrow">SUBMISSION SUCCESSFUL</span>
        <h2>Application received!</h2>
        <p>Your information has been submitted successfully. Please review the details below.</p>
    </section>

    <section class="application-sheet">
        <div class="sheet-heading">
            <div>
                <span class="eyebrow">ONLINE APPLICATION PORTAL</span>
                <h2>Applicant Details</h2>
            </div>
            <div class="application-tag">SUBMITTED</div>
        </div>

        <div class="detail-section">
            <h3>Personal information</h3>
            <div class="detail-grid">
                <div><small>Full name</small><strong><?= e($data["full_name"]) ?></strong></div>
                <div><small>Date of birth</small><strong><?= e($data["dob"]) ?></strong></div>
                <div><small>Gender</small><strong><?= e($data["gender"]) ?></strong></div>
                <div><small>Email address</small><strong><?= e($data["email"]) ?></strong></div>
                <div><small>Mobile number</small><strong><?= e($data["phone"]) ?></strong></div>
            </div>
        </div>

        <div class="detail-section">
            <h3>Address details</h3>
            <div class="detail-grid">
                <div class="wide"><small>Residential address</small><strong><?= nl2br(e($data["address"])) ?></strong></div>
                <div><small>City</small><strong><?= e($data["city"]) ?></strong></div>
                <div><small>State</small><strong><?= e($data["state"]) ?></strong></div>
                <div><small>PIN code</small><strong><?= e($data["pincode"]) ?></strong></div>
            </div>
        </div>

        <div class="detail-section">
            <h3>Education details</h3>
            <div class="detail-grid">
                <div><small>Highest qualification</small><strong><?= e($data["qualification"]) ?></strong></div>
                <div><small>School / College</small><strong><?= e($data["institution"]) ?></strong></div>
                <div><small>Year of completion</small><strong><?= e($data["year"]) ?></strong></div>
                <div><small>Course / Stream</small><strong><?= e($data["course"] ?: "Not provided") ?></strong></div>
            </div>
        </div>

        <div class="sheet-footer">
            <span>Declaration accepted by applicant</span>
            <strong>✓ Verified</strong>
        </div>
    </section>

    <div class="result-actions">
        <button class="submit-btn" type="button" onclick="window.print()">Print application</button>
        <a class="secondary-btn" href="index.php">New application</a>
    </div>
<?php endif; ?>
<footer>Online Application Portal · Demonstration project</footer>
</main>
</body>
</html>
