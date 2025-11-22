<?php
$page_title = "Login";
include 'config.php';

// Check if user is already logged in
if (isLoggedIn()) {
    if ($_SESSION['role'] == 'admin') {
        redirect('admin/dashboard.php');
    } elseif ($_SESSION['role'] == 'faculty') {
        redirect('faculty/dashboard.php');
    } elseif ($_SESSION['role'] == 'student') {
        redirect('student/dashboard.php');
    }
}

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please fill in all fields";
    } else {
        // Check user credentials
        $stmt = $conn->prepare("SELECT id, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Login successful
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                // Redirect based on role
                if ($user['role'] == 'admin') {
                    redirect('admin/dashboard.php');
                } elseif ($user['role'] == 'faculty') {
                    redirect('faculty/dashboard.php');
                } elseif ($user['role'] == 'student') {
                    redirect('student/dashboard.php');
                }
            } else {
                $error = "Invalid password";
            }
        } else {
            $error = "User not found";
        }
        $stmt->close();
    }
}

include 'header.php';
?>

<body class="login-page">
    <div class="login-container">
        <div class="login-header">
            <a href="index.php" class="brand-link">
                <img src="image/logo.jpeg" alt="College Logo" class="login-college-logo">
               <span>Rajarshi Shahu Mahavidyala </span>
            </a>
        </div>

        <div class="login-card">
            <div class="card-header">
                <h2>Login</h2>
            </div>
            <div class="card-content">
                <?php if (isset($error)): ?>
                    <div class="alert alert-error">
                        <?php echo $error; ?>
                    </div>
                <?php endif; ?>

                <form id="loginForm" action="login.php" method="POST">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Enter your username" required value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" placeholder="Enter your password" required>
                            <button type="button" class="password-toggle" onclick="togglePassword()">
                                <i class="fas fa-eye" id="passwordIcon"></i>
                            </button>
                        </div>
                    </div>


                    <button type="submit" class="btn btn-primary btn-full" id="loginBtn">
                        <span class="btn-text">Login</span>
                        <span class="btn-loading" style="display: none;">
                            <i class="fas fa-spinner fa-spin"></i> Logging in...
                        </span>
                    </button>
                </form>

            </div>
        </div>

        <div class="back-link">
            <a href="index.php">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </div>

    <script src="assets/js/login.js"></script>
    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const icon = document.getElementById('passwordIcon');

            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

    <style>
        .alert {
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 5px;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .login-links {
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            color: #666;
        }


    </style>

</body>
</html>
