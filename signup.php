<?php
require_once 'config/db.php';
$pageTitle = "Sign Up";

if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if ($full_name && $email && $phone && $password && $confirm_password) {
        if ($password !== $confirm_password) {
            $error = "Passwords do not match.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } else {
            $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $check->bind_param("s", $email);
            $check->execute();

            if ($check->get_result()->num_rows > 0) {
                $error = "An account with this email already exists.";
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("INSERT INTO users (full_name, email, phone, password) VALUES (?,?,?,?)");
                $stmt->bind_param("ssss", $full_name, $email, $phone, $hashedPassword);

                if ($stmt->execute()) {
                    $_SESSION['user_id'] = $stmt->insert_id;
                    $_SESSION['user_name'] = $full_name;
                    $_SESSION['user_email'] = $email;
                    header("Location: dashboard.php");
                    exit;
                } else {
                    $error = "Something went wrong. Please try again.";
                }
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

include 'includes/header.php';
?>

<div class="auth-wrap">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="form-card">
          <div class="text-center mb-4">
            <div class="icon-box mx-auto"><i class="fa-solid fa-user-plus"></i></div>
            <h3 class="mt-3">Create Your Account</h3>
            <p class="text-muted">Sign up to register for college events</p>
          </div>

          <?php if ($error): ?>
            <div class="alert-college-danger mb-3"><?php echo htmlspecialchars($error); ?></div>
          <?php endif; ?>

          <form method="POST" class="needs-validation" novalidate>
            <div class="row g-3">
              <div class="col-12">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
                <div class="invalid-feedback">Please enter your full name.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" required>
                <div class="invalid-feedback">Please enter a valid email.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="tel" name="phone" class="form-control" pattern="[0-9]{10}" required>
                <div class="invalid-feedback">Please enter a valid 10-digit number.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" minlength="6" required>
                <div class="invalid-feedback">Minimum 6 characters required.</div>
              </div>
              <div class="col-md-6">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" class="form-control" minlength="6" required>
                <div class="invalid-feedback">Please confirm your password.</div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-gold w-100 mt-2">Sign Up</button>
              </div>
            </div>
          </form>

          <p class="text-center text-muted mt-4 mb-0">
            <a href="login.php" class="fw-semibold" style="color:var(--gold-dark)"></a>
          </p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'includes/footer.php'; ?>
