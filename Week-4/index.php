<!DOCTYPE html>
<html>
<body>
    <h1>My first PHP page</h1>

    <?php
    echo "Hello World!<br>";

    $name = $email = $password = $confirm_password = "";

    function test_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $name = test_input($_POST["name"]);
        $email = test_input($_POST["email"]);
        $password = test_input($_POST["password"]);
        $confirm_password = test_input($_POST["confirm_password"]);

        if ($password === $confirm_password) {
            $user = [
                "name" => $name,
                "email" => $email,
                "password" => sha1($password),
            ];
            $users = [];
            if (file_exists('users.json')) {
                $users = json_decode(file_get_contents('users.json'), true);
                
            }

            // Add new user
            $users[] = $user;

            // Save back to JSON file
            file_put_contents('users.json', json_encode($users, JSON_PRETTY_PRINT));

            echo "<p style='color:green;'>Registration successful! Welcome, $name.</p>";
        } else {
            echo "<p style='color:red;'>Passwords do not match.</p>";
        }
    }
    ?>

    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        Name: <input type="text" name="name" required><br>
        E-mail: <input type="email" name="email" required><br>
        Password: <input type="password" name="password" required><br>
        Confirm Password: <input type="password" name="confirm_password" required><br>
        <input type="submit">
    </form>
</body>
</html>
