
<?php

// Check whether the form was submitted using POST

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $applicationNumber = "APP" . date("YmdHis");

    // Receive the submitted information

    $name = htmlspecialchars($_POST["fullname"] ?? "");
    $dob = htmlspecialchars($_POST["dob"] ?? "");
    $gender = htmlspecialchars($_POST["gender"] ?? "");
    $email = htmlspecialchars($_POST["email"] ?? "");
    $mobile = htmlspecialchars($_POST["mobile"] ?? "");
    $address = htmlspecialchars($_POST["address"] ?? "");
    $course = htmlspecialchars($_POST["course"] ?? "");
    $qualification = htmlspecialchars($_POST["qualification"] ?? "");

    // Receive selected hobbies

    $hobbies = $_POST["hobbies"] ?? [];

    $safeHobbies = [];

    if (is_array($hobbies)) {
        foreach ($hobbies as $hobby) {
            $safeHobbies[] = htmlspecialchars($hobby);
        }
    }

    $hobbyList = !empty($safeHobbies)
        ? implode(", ", $safeHobbies)
        : "Not specified";

} else {

    // If someone opens this page directly

    header("Location: index.php");
    exit();

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registration Successful</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <header>
        <h1>Registration Successful!</h1>
        <p>Your application details are displayed below.</p>
    </header>

    <main class="container">

        <section class="result-card">

            <h2>Submitted Application Details</h2>

            <!-- Application Number -->
            <p>
                <strong>Application Number:</strong>
                <?php echo htmlspecialchars($applicationNumber); ?>
            </p>

            <table>

                <tr>
                    <th>Field</th>
                    <th>Submitted Information</th>
                </tr>

                <tr>
                    <td>Full Name</td>
                    <td><?php echo $name; ?></td>
                </tr>

                <tr>
                    <td>Date of Birth</td>
                    <td><?php echo $dob; ?></td>
                </tr>

                <tr>
                    <td>Gender</td>
                    <td><?php echo $gender; ?></td>
                </tr>

                <tr>
                    <td>Email</td>
                    <td><?php echo $email; ?></td>
                </tr>

                <tr>
                    <td>Mobile Number</td>
                    <td><?php echo $mobile; ?></td>
                </tr>

                <tr>
                    <td>Address</td>
                    <td><?php echo nl2br($address); ?></td>
                </tr>

                <tr>
                    <td>Course</td>
                    <td><?php echo $course; ?></td>
                </tr>

                <tr>
                    <td>Qualification</td>
                    <td><?php echo $qualification; ?></td>
                </tr>

                <tr>
                    <td>Hobbies</td>
                    <td><?php echo $hobbyList; ?></td>
                </tr>

            </table>

            <a href="index.php" class="back-btn">
                Back to Registration Form
            </a>

            <!-- Print Button -->
            <button onclick="window.print()">
                Print Application
            </button>

        </section>

    </main>

    <footer>
        <p>Student Online Registration Portal</p>
    </footer>

</body>
</html>
