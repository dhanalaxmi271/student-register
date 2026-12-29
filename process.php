
<?php

require_once __DIR__ . '/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method not allowed.');
}

$fields = [
    'name' => 'Full Name',
    'usn' => 'USN',
    'email' => 'Email',
    'phone' => 'Phone',
    'gender' => 'Gender',
    'course' => 'Course',
    'address' => 'Address'
];

$data = [];

foreach ($fields as $key => $label) {

    $value = trim($_POST[$key] ?? '');

    if ($value === '') {
        exit('Please fill in all required fields.');
    }

    $data[$key] = $value;
}

$full_name = $data['name'];
$usn = strtoupper($data['usn']);
$email = $data['email'];
$phone = $data['phone'];
$gender = $data['gender'];
$course = $data['course'];
$address = $data['address'];

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit('Please enter a valid email address.');
}

// Validate phone
if (!preg_match('/^[0-9]{10}$/', $phone)) {
    exit('Please enter a valid 10-digit phone number.');
}

// Validate gender
if (!in_array($gender, ['Female', 'Male', 'Other'], true)) {
    exit('Invalid gender selection.');
}

// Validate course
$allowed_courses = [
    'Computer Science and Engineering',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Mechanical Engineering'
];

if (!in_array($course, $allowed_courses, true)) {
    exit('Invalid course selection.');
}

try {

    $stmt = $conn->prepare(
        "INSERT INTO students
        (full_name, usn, email, phone, gender, course, address)
        VALUES (?, ?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssss",
        $full_name,
        $usn,
        $email,
        $phone,
        $gender,
        $course,
        $address
    );

    $stmt->execute();

} catch (mysqli_sql_exception $e) {

    if ($e->getCode() == 1062) {
        exit('USN or Email already registered.');
    }

    error_log('Insert failed: ' . $e->getMessage());

    http_response_code(500);
    exit('Registration failed. Please try again.');
}

// Secure output
function safe($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <!-- CSS file in the same folder -->
    <link rel="stylesheet" href="style.css">

    <style>
        .result-container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .success {
            color: #218838;
            text-align: center;
            margin-bottom: 25px;
        }

        .details p {
            padding: 12px;
            border-bottom: 1px solid #eee;
            overflow-wrap: anywhere;
        }

        .details strong {
            color: #246b45;
        }

        .back-btn {
            display: block;
            text-align: center;
            margin-top: 25px;
            padding: 12px;
            background: #246b45;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="result-container">

    <h1 class="success">
        Registration Successful!
    </h1>

    <p style="text-align:center;">
        Your information has been saved successfully.
    </p>

    <h2>Submitted Student Details</h2>

    <div class="details">

        <p><strong>Full Name:</strong>
            <?= safe($full_name) ?></p>

        <p><strong>USN:</strong>
            <?= safe($usn) ?></p>

        <p><strong>Email:</strong>
            <?= safe($email) ?></p>

        <p><strong>Phone:</strong>
            <?= safe($phone) ?></p>

        <p><strong>Gender:</strong>
            <?= safe($gender) ?></p>

        <p><strong>Course:</strong>
            <?= safe($course) ?></p>

        <p><strong>Address:</strong>
            <?= nl2br(safe($address)) ?></p>

    </div>

    <a href="index.php" class="back-btn">
        Register Another Student
    </a>

</div>

</body>
</html>
