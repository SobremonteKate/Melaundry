<?php
ini_set('session.cookie_lifetime', 3600); // 1 hour
ini_set('session.gc_maxlifetime', 3600); // 1 hour
session_start();

include "../database/dbconnect.php";



$message = "";
$toastClass = "";

// Debug - let's see what's actually in the session
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Check if the reset_code exists in the session. If not, redirect to sendcode.php.
if (!isset($_SESSION['reset_code']) || $_SESSION['reset_code'] === '') {
    $message = "Invalid or expired reset code. Please request a new one.";
    $toastClass = "bg-danger";
    // Store the message in session to show after redirect
    $_SESSION['error_message'] = $message;
    $_SESSION['toast_class'] = $toastClass;
    // Redirect to the page where user can request a new reset code
    header("Location: sendcode.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['new_password']) && isset($_POST['re_new_password'])) {
        $new_password = $_POST['new_password'];
        $re_new_password = $_POST['re_new_password'];

        // Check if the passwords match
        if ($new_password !== $re_new_password) {
            $message = "Passwords do not match!";
            $toastClass = "bg-danger";
        } else {
            // Get the reset code from POST
            $posted_reset_code = $_POST['reset_code'] ?? '';
            
            // Verify the reset code - using loose comparison (==) to handle potential type issues
            if ($posted_reset_code == $_SESSION['reset_code']) {
                $email = $_SESSION['reset_email'];

                // Hash the new password
                $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

                // Update the password in the database
                $stmt = $conn->prepare("UPDATE admintbl SET password_hash = ? WHERE email = ?");
                $stmt->bind_param("ss", $hashed_password, $email);

                if ($stmt->execute()) {
                    $message = "Password reset successfully! Redirecting to login...";
                    $toastClass = "bg-success";
                    
                    // Clear reset session data
                    unset($_SESSION['reset_code']);
                    unset($_SESSION['reset_email']);
                    
                    // Redirect to login after 3 seconds
                    echo "<script>setTimeout(function(){ window.location.href = 'MelaundryLogin.php'; }, 3000);</script>";
                } else {
                    $message = "Error updating password. Please try again.";
                    $toastClass = "bg-danger";
                }

                $stmt->close();
            } else {
                $message = "Invalid reset code.";
                $toastClass = "bg-danger";
            }
        }
    }
}

$conn->close();
?>


<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Password Reset</title>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto+Mono&display=swap"
    rel="stylesheet"
  />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"
  />
  <style>

  html {
  height: 100%;
  margin: 0;
  padding: 0;
}

body {
  height: 100%;
  margin: 0;
  padding: 0;
  background: linear-gradient(135deg, #306bed, #aac8e6, #306bed);
  background-repeat: no-repeat;
  background-size: cover;
  background-position: center;
  font-family: 'Roboto Mono', monospace;
  display: flex;
  justify-content: center;
  align-items: center;
  flex-direction: column;
}


.reset-form {
  background: white;
  border-radius: 16px;
  padding: 32px 40px;
  width: 100%;
  max-width: 500px;
  box-sizing: border-box;
}

.reset-form h1 {
  font-weight: 800;
  font-size: 24px;
  margin-bottom: 8px;
  color: #1a1a1a;
}

.reset-form p {
  font-size: 13px;
  color: #333333;
  margin-bottom: 24px;
  line-height: 20.8px;
}

label {
  font-size: 14px;
  color: #1a1a1a;
  margin-bottom: 4px;
  display: block;
}

#username, #new_password, #re_new_password {
  width: 100%;
  border-radius: 8px;
  border: none;
  background-color: #d9d9d9;
  padding: 12px 16px;
  font-family: 'Roboto Mono', monospace;
  font-size: 16px;
  color: #1a1a1a;
  margin-bottom: 24px;
  outline: none;
  box-sizing: border-box;
}

input::placeholder {
  color: #4a4a4a;
}

button {
  width: 100%;
  background-color: #2563eb;
  color: white;
  font-weight: 600;
  font-size: 20px;
  border-radius: 8px;
  padding: 12px 0;
  border: none;
  cursor: pointer;
  transition: background-color 0.3s ease;
  font-family: 'Roboto Mono', monospace;
}

button:hover,
button:focus {
  background-color: #6ac5ef;
  outline: none;
}

.back-login {
  margin-top: 12px;
  font-size: 12px;
  color: #1e40af;
  text-align: center;
  display: block;
  text-decoration: none;
}

.back-login:hover,
.back-login:focus {
  text-decoration: underline;
  outline: none;
}

.password-wrapper {
  position: relative;
  width: fit-content;
}

.password-wrapper input {
  padding-right: 30px; /* space for the eye */
}

.toggle-eye {
  position: absolute;
  top: 50%;
  right: 10px;
  transform: translateY(-50%);
  cursor: pointer;
  font-size: 16px;
  user-select: none;
}

  </style>
</head>
<body>
  <div class="logo-container" aria-label="Melaundry logo">
    <img src="../images/logoLogin.png" alt="logo_avatar">
  </div>

  <!-- Display Error or Success Message -->
  <?php if ($message): ?>
    <div class="alert <?php echo $toastClass; ?>" role="alert">
        <?php echo $message; ?>
    </div>
  <?php endif; ?>

  <form class="reset-form" action="forgotpass.php" method="POST" autocomplete="off" novalidate>
    <h1>Password Reset</h1>

    <label for="new_password"> Set New Password</label>
    <input id="new_password" type="password" name="new_password" placeholder="New Password" required />

    <label for="re_new_password">Re-Enter New Password</label>
    <input id="re_new_password" type="password" name="re_new_password" placeholder="Re-Enter Password" required />

    <label style="margin-bottom: 20px; display: inline-block;">
    <input type="checkbox" onclick="togglePassword()"> Show Password
   </label>

    <!-- Hidden input to verify the reset code - ensure it gets the actual session value -->
    <input type="hidden" name="reset_code" value="<?php echo isset($_SESSION['reset_code']) ? htmlspecialchars($_SESSION['reset_code']) : ''; ?>" />

    <button type="submit">Reset Password</button>

    <a href="MelaundryLogin.php" class="back-login">Back To Login</a>
  </form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePassword() {
  const password1 = document.getElementById("new_password");
  const password2 = document.getElementById("re_new_password");

  const type = password1.type === "password" ? "text" : "password";
  password1.type = type;
  password2.type = type;
}
</script>
</body>
</html>


