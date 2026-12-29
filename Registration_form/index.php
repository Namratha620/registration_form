
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration Form</title>

    <!-- Connect CSS -->
    <link rel="stylesheet" href="css/style.css">

    <!-- Load jQuery library -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

</head>

<body>

    <header>
        <h1>Student Registration Form</h1>
        <p>Online Application Portal</p>
    </header>

    <main class="container">

        <form id="registrationForm" action="process.php" method="POST">

            <h2>Personal Information</h2>
           <button type="button" id="tipsBtn">
    Show Form Tips
</button>

<p id="tips" style="display:none;">
    Please enter correct information in all the required
    fields before submitting the application.
</p>
            <label>Full Name</label>
            <input type="text" name="fullname"
                   placeholder="Enter your full name" required>

            <label>Date of Birth</label>
            <input type="date" name="dob" required>

            <label>Gender</label>

            <div class="options">
                <label>
                    <input type="radio" name="gender"
                           value="Male" required> Male
                </label>

                <label>
                    <input type="radio" name="gender"
                           value="Female"> Female
                </label>

                <label>
                    <input type="radio" name="gender"
                           value="Other"> Other
                </label>
            </div>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Mobile Number</label>
            <input type="tel" name="mobile"
                   placeholder="Enter 10 digit mobile number"
                   pattern="[0-9]{10}" maxlength="10" required>

            <label>Address</label>
            <textarea name="address"
                      placeholder="Enter your address"
                      rows="4" required></textarea>

            <h2>Educational Information</h2>

            <label>Select Course</label>
            <select name="course" required>
                <option value="">-- Select Course --</option>
                <option value="Computer Science Engineering">Computer Science Engineering</option>
                <option value="Information Science">Information Science</option>
                <option value="Electronics and Communication">Electronics and Communication</option>
                <option value="Mechanical Engineering">Mechanical Engineering</option>
            </select>

            <label>Highest Qualification</label>
            <input type="text" name="qualification"
                   placeholder="Example: PUC" required>

            <label>Hobbies</label>

            <div class="options">
                <label>
                    <input type="checkbox" name="hobbies[]"
                           value="Reading"> Reading
                </label>

                <label>
                    <input type="checkbox" name="hobbies[]"
                           value="Sports"> Sports
                </label>

                <label>
                    <input type="checkbox" name="hobbies[]"
                           value="Music"> Music
                </label>

                <label>
                    <input type="checkbox" name="hobbies[]"
                           value="Coding"> Coding
                </label>
            </div>

            <button type="submit">Submit Application</button>

            <p id="formMessage"></p>

        </form>

    </main>

    <footer>
        <p>Student Online Registration Portal</p>
    </footer>

    <!-- Connect JavaScript -->
    <script src="js/script.js"></script>

</body>
</html>