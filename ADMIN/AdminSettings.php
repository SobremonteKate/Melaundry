<!-- <?php
session_start();
include "../database/dbconnect.php";

// Check if user is logged in
if(!isset($_SESSION['username'])){
  header("Location: 404.php");
  exit(); // Important to prevent further execution
}

// Use the existing database connection from dbconnect.php
// Remove the redundant connection: $conn = mysqli_connect("localhost", "root", "", "melaundrydb");

// Handle logout
if (isset($_POST['confirmLogout'])) {
    session_unset();      // Clear session variables
    session_destroy();    // Destroy session
    header("Location: MelaundryLogin.php");
    exit();
}

$notif = '';
$message_pass = '';
$message_email = '';

// Get the current logged in username from the session
$username = $_SESSION["username"];

// Handle password change
if (isset($_POST['changepassbtn'])) {
    $sql = "SELECT * FROM admintbl WHERE username= ?";
    $statement = $conn->prepare($sql);
    $statement->bind_param('s', $username);
    $statement->execute();
    $result = $statement->get_result();
    $row = $result->fetch_assoc();

    if (!empty($row)) {
        $hashedPassword = $row["password_hash"];

        if ($_POST["newPassword"] !== $_POST["confirmPassword"]) {
            $message_pass = "New password and confirm password do not match.";
        } elseif (password_verify($_POST["currentPassword"], $hashedPassword)) {
            $newHashedPassword = password_hash($_POST["newPassword"], PASSWORD_DEFAULT);

            $sql = "UPDATE admintbl SET password_hash=? WHERE username=?";
            $statement = $conn->prepare($sql);
            $statement->bind_param('ss', $newHashedPassword, $username);
            $statement->execute();

            $message_pass = "Password changed successfully.";
        } else {
            $message_pass = "Current password is not correct.";
        }
    }
}

// Handle email update
if (isset($_POST['updatebtnemail'])) {
    $currentEmail = trim($_POST['currentemail']);
    $newEmail = trim($_POST['newemail']);

    // Fetch the current email from DB
    $stmt = $conn->prepare("SELECT email FROM admintbl WHERE username = ?");
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $stmt->bind_result($dbEmail);
    $stmt->fetch();
    $stmt->close();

    if ($currentEmail !== $dbEmail) {
        $message_email = "Current email does not match our records.";
    } else {
        // Update the email
        $stmt = $conn->prepare("UPDATE admintbl SET email = ? WHERE username = ?");
        $stmt->bind_param('ss', $newEmail, $username);
        if ($stmt->execute()) {
            $message_email = "Email updated successfully.";
        } else {
            $message_email = "Failed to update email.";
        }
        $stmt->close();
    }
}

?> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <title>Admin Settings</title>
    <style>
        body {
        font-family: 'Roboto', sans-serif;
        background-color: whitesmoke;
    }
    .sidebar {
       background-color: white;
       min-height: 100vh;
       height: auto;
       padding: 20px;
}

    /* .sidebar .nav-link {
        color: #007bff;
    }
    .sidebar .nav-link i {
        margin-right: 10px;
    } */

    #searchbar-row {
        background-color: white; 
        padding: 10px;  
        border-radius: 10px; 
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    /* logout btn css */
    #Logout{
        color: #000;
        background-color: transparent;
        border-color: transparent;
        width: fit-content;
    }

    #Logout:hover{
        color: lightgrey;
    }

  .nav-link.d-flex {
  padding: 10px;
  border-radius: 6px;
  color: #333;
  text-decoration: none;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.nav-link.d-flex:hover {
  background-color: #f1f1f1;
  color: #0d6efd;
}

.nav-link.active {
  background-color: #0d6efd !important;
  color: white !important;
  font-weight: bold;
  animation: fadeInActive 0.3s ease-in-out;
}

.nav-link.active i,
.nav-link.active p {
  color: white !important;
}

.nav-link i {
  margin-right: 8px;
}

.nav-link p {
  margin: 0;
  padding-left: 6px;
}

/* Animation */
@keyframes fadeInActive {
  from {
    background-color: #f1f1f1;
    transform: scale(0.98);
  }
  to {
    background-color: #0d6efd;
    transform: scale(1);
  }
}

    .main-content {
        padding: 20px;
    }
/* end of nav and search bar css */

/* CSS for the main content */
.settings-card {
      background: white;
      border-radius: 0.375rem; /* 6px */
      box-shadow: 0 2px 3px rgb(0 0 0 / 0.1);
      max-width: 400px;
      width: 100%;
      transition: all 0.3s ease-out;

    }

    .settings-card:hover {
      box-shadow: 0 4px 8px rgb(0 0 0 / 0.2);
      transform: scale(1.02);
    }

    .settings-header {
      color: #2563eb; /* Tailwind blue-600 */
      font-weight: 600;
      font-size: 1.25rem; /* 20px */
      padding: 0.75rem 1.25rem;
      border-bottom: 1px solid #d1d5db; /* Tailwind gray-300 */
      cursor: pointer;
      user-select: none;
    }
    .section {
      padding: 1rem 1.25rem;
      border-bottom: 1px solid #d1d5db;
    }
    .section:last-child {
      border-bottom: none;
    }
    .section h2 {
      font-weight: 800;
      font-size: 1.125rem; /* 18px */
      margin-bottom: 0.25rem;
      color: #1f2937; /* Tailwind gray-900 */
    }
    .section p {
      margin-bottom: 0.5rem;
      color: #1f2937;
    }
    .section p.italic {
      font-style: italic;
      font-size: 0.875rem; /* 14px */
      color: #374151; /* Tailwind gray-700 */
      margin-bottom: 1rem;
    }
    input.form-control {
      background-color: #e5e7eb; /* Tailwind gray-200 */
      border: none;
      border-radius: 0.5rem; /* 8px */
      color: #4b5563; /* Tailwind gray-600 */
      padding: 0.5rem 0.75rem;
    }
    input.form-control::placeholder {
      color: #9ca3af; /* Tailwind gray-400 */
    }
    input.form-control:focus {
      box-shadow: none;
      outline: none;
      background-color: #e5e7eb;
    }
    .input-group-text {
      background: transparent;
      border: none;
      color: #6b7280; /* Tailwind gray-500 */
      cursor: pointer;
      background-color: #e5e7eb;
    }
    button.btn-update {
      background-color: #2563eb; /* Tailwind blue-600 */
      color: white;
      font-weight: 700;
      border-radius: 0.375rem; /* 6px */
      padding: 0.375rem 1rem;
      border: none;
      transition: background-color 0.2s ease;
    }
    button.btn-update:hover {
      background-color: #1d4ed8; /* Tailwind blue-700 */
    }
    button.btn-backup {
      background-color: #10b981; /* Tailwind green-500 */
      color: white;
      border-radius: 0.375rem; /* 6px */
      padding: 0.375rem 1rem;
      border: none;
      transition: background-color 0.2s ease;
    }
    button.btn-backup:hover {
      background-color: #059669; /* Tailwind green-600 */
    }

    .content-area {
       background-color: #f0f0f0;
       padding: 32px;              
       border-radius: 12px;  
       display: flex;
       justify-content: center; /* horizontal */
       align-items: center;     
       min-height: 800px;
}
  
   
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
         <!-- Sidebar -->
         <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse" id="sidebarMenu">
          <div class="position-sticky pt-3">
           <div class="d-flex align-items-center mb-4">
            <span class="text-primary fs-4 fw-bold">
             <img alt="Company Logo" class="me-2 img-fluid" src="../images/1.svg" width="250"/>
             <!-- MELAUNDRY -->
            </span>
           </div>
          <ul class="nav flex-column">
  <li class="nav-item">
    <a class="nav-link d-flex align-items-center gap-2 <?php if(basename($_SERVER['PHP_SELF']) == 'AdminDB.php') echo 'active'; ?>" href="AdminDB.php">
      
    <i class="fas fa-th-large"></i>
      <p>Dashboard</p>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link d-flex align-items-center gap-2 <?php if(basename($_SERVER['PHP_SELF']) == 'Customers.php') echo 'active'; ?>" href="Customers.php">
      <i class="fas fa-person"></i>
      <p>Customers</p>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link d-flex align-items-center gap-2 <?php if(basename($_SERVER['PHP_SELF']) == 'Transactions.php') echo 'active'; ?>" href="Transactions.php">
      <i class="fas fa-dollar-sign"></i>
      <p>Transactions</p>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link d-flex align-items-center gap-2 <?php if(basename($_SERVER['PHP_SELF']) == 'AdminStatus.php') echo 'active'; ?>" href="AdminStatus.php">
      <i class="fas fa-tasks"></i>
      <p>Status</p>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link d-flex align-items-center gap-2 <?php if(basename($_SERVER['PHP_SELF']) == 'UserManual.php') echo 'active'; ?>" href="UserManual.php">
      <i class="fa-solid fa-book-open"></i>
      <p>User Manual</p>
    </a>
  </li>
  <li class="nav-item">
    <a class="nav-link d-flex align-items-center gap-2 <?php if(basename($_SERVER['PHP_SELF']) == 'AdminSettings.php') echo 'active'; ?>" href="AdminSettings.php">
      <i class="fa-solid fa-gear"></i>
      <p>Settings</p>
    </a>
  </li>
</ul>
          </div>
        </nav>
         <!-- Search bar area -->
         <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
          <div class="d-flex justify-content-between align-items-center mb-3 mt-0" id="searchbar-row">
           <button aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation" class="btn btn-primary d-md-none" data-bs-target="#sidebarMenu" data-bs-toggle="collapse" type="button">
            <i class="fas fa-bars">
            </i>
           </button>
           <div class="input-group w-50">
             <span class="input-group-text">
             </span>
           </div>     
           <div class="d-flex align-items-center">
           <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#logoutModal" id="Logout">
            <i class="fa-solid fa-right-from-bracket ms-5"></i> Logout</button>  
           </div>
          </div>
         
      
    


       <!-- main content settings -->
   <div class="content-area container ">
  <div class="row g-4 d-flex align-items-stretch">
    <!-- Account Change Password Card -->
    <div class="col-md-6 d-flex">
      <div class="settings-card w-100 p-4 border rounded shadow-sm h-100 animate__animated  animate__fadeInDown">
        <form method="POST" action="">
          <div class="settings-header">Settings</div>
          <section class="section">
            <h2>Account</h2>
            <p>Change Password</p>
            <h6 class="sub-header text-danger"><?php echo $notif ?></h6>
            <h6 class="sub-header" style="color: #306bed"><?php echo $message_pass ?></h6>

            <div class="input-group mb-3">
              <input type="password" class="form-control" placeholder="Current Password" name="currentPassword" id="currentPassword" required />
              <span class="input-group-text" onclick="togglePasswordVisibilityCP()">
                <i class="fas fa-eye" aria-hidden="true"></i>
              </span>
            </div>

            <div class="input-group mb-3">
              <input type="password" class="form-control" placeholder="New Password" name="newPassword" id="newPassword" required />
              <span class="input-group-text" onclick="togglePasswordVisibilityNP()">
                <i class="fas fa-eye" aria-hidden="true"></i>
              </span>
            </div>

            <div class="input-group mb-3">
              <input type="password" class="form-control" placeholder="Confirm New Password" name="confirmPassword" id="confirmPassword" required />
              <span class="input-group-text" onclick="togglePasswordVisibilityCNP()">
                <i class="fas fa-eye" aria-hidden="true"></i>
              </span>
            </div>

            <button type="submit" class="btn btn-update w-100" name="changepassbtn" id="changepassbtn">Update</button>
          </section>
        </form>
      </div>
    </div>

    <!-- Email Change + Backup Database Card -->
    <div class="col-md-6 d-flex">
      <div class="settings-card w-100 p-4 border rounded shadow-sm h-100 animate__animated  animate__fadeInDown">
        <form method="POST">
          <section class="section">
            <h2>Email</h2>
            <p>Change Email</p>
            <h6 class="sub-header" style="color: #306bed"><?php echo $message_email ?></h6>

            <div class="input-group mb-3">
              <input type="email" class="form-control" placeholder="Current Email" name="currentemail" id="currentemail" required />
            </div>

            <div class="input-group mb-3">
              <input type="email" class="form-control" placeholder="New Email" name="newemail" id="newemail" required />
            </div>

            <button type="submit" class="btn btn-update w-100 mb-4" name="updatebtnemail" id="updatebtnemail">Update</button>
          </section>
        </form>

        <section class="section mt-4">
          <h2>Database</h2>
          <p>Backup Data</p>
          <p class="italic">Create a full backup of your current customer records, orders, and sales.</p>
          <form method="POST" action="backupdb.php">
            <a href="backupdb.php" class="btn btn-success w-100">Backup Database</a>
          </form>
        </section>
      </div>
    </div>
  </div>
</div>

       </main>
      </div>
    </div>
  </div>
      


      
      
<!-- modal logout -->
<form class="login-form" id="frmLogin" method="POST">
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center p-3">
        <div class="modal-body">
          <p style="font-size: 18px;">
            Are you sure you want to <strong>Logout</strong>?
          </p>
          <div class="d-flex justify-content-center gap-2 mt-3">

            <input type='submit' name="confirmLogout" value='Yes' class="btn btn-primary" id="confirmLogout">

            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>
  </div>
  </form>
 <!-- end modal logout -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
      
      <script>
document.getElementById('confirmLogout').addEventListener('click', function () {
  window.location.href = 'logout.php';
});
</script>

<script>
  function togglePasswordVisibilityCP() {
    var passwordField = document.getElementById("currentPassword");
    if(passwordField.type === "password") {
      passwordField.type = "text";
    }else {
      passwordField.type = "password";
    }
  }
  function togglePasswordVisibilityNP() {
    var passwordField = document.getElementById("newPassword");
    if(passwordField.type === "password") {
      passwordField.type = "text";
    }else {
      passwordField.type = "password";
    }
  }
  function togglePasswordVisibilityCNP() {
    var passwordField = document.getElementById("confirmPassword");
    if(passwordField.type === "password") {
      passwordField.type = "text";
    }else {
      passwordField.type = "password";
    }
  }
</script>


</body>
</html>