<?php
require_once 'config/db.php';
$pageTitle = "Login";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    if ($email && $password) {
        $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $user['email'];

                $redirect = $_SESSION['redirect_after_login'] ?? 'dashboard.php';
                unset($_SESSION['redirect_after_login']);
                header("Location: $redirect");
                exit;
            } else {
                $error = "Incorrect password. Please try again.";
            }
        } else {
            $error = "No account found with this email.";
        }
    } else {
        $error = "Please enter both email and password.";
    }
}

include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="form-card">
          <div class="text-center mb-4">
            <div class="icon-box mx-auto"><i class="fa-solid fa-right-to-bracket"></i></div>
            <h3 class="mt-3">Welcome Back</h3>
            <p class="text-muted">Login to register for college events</p>
          </div>

          <?php if ($error): ?>
            <div class="alert-college-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>

          <form method="POST" class="needs-validation" novalidate>
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" required>
              <div class="invalid-feedback">Please enter your email.</div>
            </div>
            <div class="mb-4">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
              <div class="invalid-feedback">Please enter your password.</div>
            </div>
            <button type="submit" class="btn btn-gold w-100">Login</button>
          </form>

          <p class="text-center text-muted mt-4 mb-0">
            Don't have an account? <a href="signup.php" class="fw-semibold" style="color:var(--gold-dark)">Sign Up</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
