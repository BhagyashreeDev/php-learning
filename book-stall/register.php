<?php
require "db.php";

$error = "";
$username = "";

if($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    if(empty($username) || empty($password)) {
        $error = "Please enter both username and password.";
    } else if(strlen($password)<4) {
        $error = "Password must be at least 4 characters.";
    } else {
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if($stmt->num_rows > 0) {
            $error = "Username already taken.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT); // hashed password
            $insert = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $insert->bind_param("ss", $username, $hashed);
            $insert->execute();
            $insert->close();

            header("Location: login.php");
            exit;
        }
        $stmt->close();
    }
}

require "includes/header.php";
?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="mb-3">Register</h3>
                <?php if($error): ?>
                    <div class="alert alert-danger"></div><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" value="<?php echo htmlspecialchars($username); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <button typr="submit" class="btn btn-primary w-100">Create Account</button>
                </form>

                <p class="mt-3 mb-0 text-center">Already have an account? <a href="login.php">Login</a></p>
            </div>
        </div>
    </div>
</div>

<?php
$conn->close();
require "includes/footer.php";
?>