
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration Portal</title>

    <!-- CSS file in the same folder -->
    <link rel="stylesheet" href="style.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- JavaScript file in the same folder -->
    <script src="script.js" defer></script>
</head>

<body>

<div class="container">

    <h1>Student Registration</h1>

    <p class="subtitle">
        Fill in your details to complete registration
    </p>

    <form action="process.php" method="POST" id="registrationForm">

        <label>Full Name</label>
        <input type="text" name="name"
        placeholder="Enter your full name" maxlength="120" required>

        <label>USN</label>
        <input type="text" name="usn"
        placeholder="Enter your USN" maxlength="20" required>

        <label>Email Address</label>
        <input type="email" name="email"
        placeholder="Enter your email" maxlength="150" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
        placeholder="Enter your phone number"
        pattern="[0-9]{10}" maxlength="10" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Female">Female</option>
            <option value="Male">Male</option>
            <option value="Other">Other</option>
        </select>

        <label>Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option value="Computer Science and Engineering">
                Computer Science and Engineering
            </option>
            <option value="Information Science and Engineering">
                Information Science and Engineering
            </option>
            <option value="Electronics and Communication Engineering">
                Electronics and Communication Engineering
            </option>
            <option value="Mechanical Engineering">
                Mechanical Engineering
            </option>
        </select>

        <label>Address</label>
        <textarea name="address" rows="4"
        placeholder="Enter your address" required></textarea>

        <button type="submit">
            Submit Registration
        </button>

    </form>

</div>

</body>
</html>
