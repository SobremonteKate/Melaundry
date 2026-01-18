<?php
ini_set('session.cookie_lifetime', 3600); // 1 hour
ini_set('session.gc_maxlifetime', 3600); // 1 hour
session_start();


$message = "";
$toastClass = "";

if (isset($_POST["verify"])) {
    // Retrieve the user inputted code and the code in session
    $userCode = $_POST["code"];
    $sessionCode = $_SESSION["reset_code"];

    if ($userCode == $sessionCode) {
        // If the code matches, redirect to password reset page (forgotpass.php)
        header("Location: forgotpass.php");
        exit();
    } else {
        // If the code doesn't match, show an error message
        $message = "The code you entered is incorrect. Please try again.";
        $toastClass = "alert-danger";
    }
}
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

#code {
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

  </style>
</head>
<body>
    <div class="logo-container" aria-label="Melaundry logo">
    <img src="../images/logoLogin.png" alt="logo_avatar">
  </div>

   <form class="reset-form" action="verify.php" method="POST" autocomplete="off" novalidate>
    <h1>Verify Code</h1>

    <?php if (!empty($message)) { ?>
        <div class="alert <?php echo $toastClass; ?>" role="alert">
            <?php echo $message; ?>
        </div>
    <?php } ?>

    <label for="code" id="input-label">Code</label>
    <input id="code" type="text" name="code" placeholder="Enter Code" required />

    <button type="submit" name="verify" id="verify">Verify</button>

    <a href="MelaundryLogin.php" class="back-login">Back To Login</a>
  </form>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>


