<?php
include "header.php";
require "functions.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $name = formatName($_POST["name"]);
        $email = $_POST["email"];
        $skills = cleanSkills($_POST["skills"]);

        if (!validateEmail($email)) {
            throw new Exception("Invalid email format");
        }

        saveStudent($name, $email, $skills);
        echo "<p>Student saved successfully!</p>";

    } catch (Exception $e) {
        echo "<p>Error: " . $e->getMessage() . "</p>";
    }
}
?>

<form method="post">
    <input type="text" name="name" placeholder="Name" required><br><br>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="text" name="skills" placeholder="Skills (comma separated)" required><br><br>
    <button type="submit">Save Student</button>
</form>

<?php include "footer.php"; ?>
