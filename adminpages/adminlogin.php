
<?php
session_start();

// Redirect if already logged in as admin
if (isset($_SESSION["isLoggedIn"]) && isset($_SESSION["isAdmin"]) && $_SESSION["isLoggedIn"] === true && $_SESSION["isAdmin"] === true) {
    header("Location: admin.php");
    exit();
}

include "../common/connection.php"; // This must define $conn

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['signIn'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (empty($email)) {
        header("Location: adminlogin.php?err=Email is required");
        exit();
    } elseif (empty($password)) {
        header("Location: adminlogin.php?err=Password is required");
        exit();
    } else {
        $query = "SELECT * FROM users WHERE email = ? AND userType = 'admin'";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if (!empty($row)) {
            if (md5($password) == $row["password"]) {
                $_SESSION['email'] = $row['email'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['isLoggedIn'] = true;
                $_SESSION['isAdmin'] = true;
                header("Location: admin.php?success=Login successful");
                exit();
            } else {
                header("Location: adminlogin.php?err=Invalid password");
                exit();
            }
        } else {
            header("Location: adminlogin.php?err=Invalid email");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="../styling/loginstyle.css">
</head>
<body>
    <div class="container" id="signIn">
        <h1 class="form-title">Admin Sign In</h1>
        <form method="post" action="adminlogin.php">
          <div class="input-group">
              <i class="fas fa-envelope"></i>
              <input type="email" name="email" id="admin-email" placeholder="Email" required>
              <label for="admin-email">Email</label>
          </div>
          <div class="input-group">
              <i class="fas fa-lock"></i>
              <input type="password" name="password" id="admin-password" placeholder="Password" required>
              <label for="admin-password">Password</label>
          </div>
          <p class="recover">
            <a href="#">Recover Password</a>
          </p>
         <input type="submit" class="btn" value="Sign In" name="signIn">
        </form>
        <p class="or">
          ----------or--------
        </p>
        <div class="icons">
          <i class="fab fa-google"></i>
          <i class="fab fa-facebook"></i>
        </div>
      </div>
      <script src="../pages/script.js"></script>
</body>
</html>