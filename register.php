<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>University Registration Form</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>

<div class="container">

    <h2>University Registration Form</h2>

    <?php

    // Database connection details
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bbit 2023";

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $student_name = trim($_POST["student_name"] ?? "");
        $phone_number = trim($_POST["phone_number"] ?? "");
        $university   = trim($_POST["university"] ?? "");
        $email        = trim($_POST["email"] ?? "");
        $course_name  = trim($_POST["course_name"] ?? "");
        $kcse_grade   = trim($_POST["kcse_grade"] ?? "");
        $kcse_year    = trim($_POST["kcse_year"] ?? "");
        $intake       = trim($_POST["intake"] ?? "");

        try {
            if (
                $student_name == "" ||
                $phone_number == "" ||
                $university == "" ||
                $email == "" ||
                $course_name == "" ||
                $kcse_grade == "" ||
                $kcse_year == "" ||
                $intake == ""
            ) {
                throw new Exception("All fields are required.");
            }

            $conn = new mysqli($servername, $username, $password, $dbname);
            $conn->set_charset("utf8mb4");

            $sql = "INSERT INTO students
                    (student_name, phone_number, university, email, course_name, kcse_grade, kcse_year, intake)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param(
                "ssssssss",
                $student_name,
                $phone_number,
                $university,
                $email,
                $course_name,
                $kcse_grade,
                $kcse_year,
                $intake
            );

            $stmt->execute();

            echo "<script>alert('Student registration successful!');</script>";
            echo "<h3>Registration Successful!</h3>";
            echo "<p><b>Student Name:</b> " . htmlspecialchars($student_name, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><b>Phone Number:</b> " . htmlspecialchars($phone_number, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><b>University:</b> " . htmlspecialchars($university, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><b>Email:</b> " . htmlspecialchars($email, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><b>Course Name:</b> " . htmlspecialchars($course_name, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><b>KCSE Grade:</b> " . htmlspecialchars($kcse_grade, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><b>KCSE Year:</b> " . htmlspecialchars($kcse_year, ENT_QUOTES, "UTF-8") . "</p>";
            echo "<p><b>Intake:</b> " . htmlspecialchars($intake, ENT_QUOTES, "UTF-8") . "</p>";

            $stmt->close();
            $conn->close();

        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() == 1062) {
                echo "<script>alert('Error: Student already registered!');</script>";
                echo "<p>A registration with this email and intake already exists.</p>";
            } else {
                echo "<h3 style='color:red;'>Database Error (" . $e->getCode() . ")</h3>";
                echo "<p>" . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . "</p>";
            }
        } catch (Exception $e) {
           echo "<script>alert('Error: All fields are required!');</script>";
            echo "<p>" . htmlspecialchars($e->getMessage(), ENT_QUOTES, "UTF-8") . "</p>";
        }

    } else {
        echo "<p>No registration details submitted.</p>";
    }

    ?>

    <a href="index.html">Back to Registration Form</a>

</div>

</body>
</html>