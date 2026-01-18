<?php
session_start();
include "../database/dbconnect.php";

if(!isset($_SESSION['username'])){
  header("Location: 404.php");
}

// Handle logout
if (isset($_POST['confirmLogout'])) {
    session_unset();      // Clear session variables
    session_destroy();    // Destroy session
    header("Location: MelaundryLogin.php");
    exit();
}

?>

<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>User Manual Cards with Modals</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans&display=swap" rel="stylesheet">
  <style>
   
    /* nav and search bar css */
    body {
        font-family: 'Roboto', sans-serif;
        background-color: #f8f9fa;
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

    .input-group-text, .form-control{
        background-color: #e1e1e1;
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
    /* body {
      background-color: whitesmoke;
      font-family: Arial, sans-serif;
    } */

.user-manual-container {
  background-color: white;
  border-radius: 8px;
  padding: 32px 40px 48px;
  max-width: 1200px;
  margin: 32px auto;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

.user-manual-title {
  color: #3b7bff;
  font-family: "Montserrat", sans-serif;
  font-weight: 700;
  font-size: 64px;
  line-height: 1.1;
  text-align: center;
  user-select: none;
}

.user-manual-subtitle {
  color: black;
  text-align: center;
  margin-top: 4px;
  margin-bottom: 32px;
  user-select: none;
  font-weight: 500;
}

.card-custom {
  border: 1px solid black;
  border-radius: 6px;
  transition: transform 0.3s ease;
  position: relative;
  padding: 24px 24px 48px;
  text-align: center;
  background-color: white;
  user-select: none;
}

.card-custom:hover {
  transform: scale(1.03);
  transition-timing-function: ease-out;
  z-index: 10;
}

.card-icon {
  margin-bottom: 16px;
  font-size: 56px;
  color: black;
  user-select: none;
}

.card-title {
  color: #3b7bff;
  font-weight: 700;
  font-size: 20px;
  user-select: none;
  line-height: 1.2;
}

.card-desc {
  margin-top: 8px;
  color: #222222;
  font-weight: 400;
  font-size: 16px;
  user-select: none;
}

.btn-circle-blue {
  position: absolute;
  bottom: 16px;
  right: 16px;
  background-color: #3b7bff;
  border: none;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  color: white;
  font-size: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  user-select: none;
}

.btn-circle-blue:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(59, 123, 255, 0.5);
}

.troubleshooting-section {
  color: #3b7bff;
  font-weight: 700;
  font-size: 24px;
  user-select: none;
  margin-top: 16px;
  display: flex;
  align-items: center;
  gap: 8px;
  flex-wrap: wrap;
}

.troubleshooting-section .btn-circle-blue {
  position: static;
  width: 24px;
  height: 24px;
  margin-left: 4px;
  bottom: auto;
  right: auto;
}

#modalTroubleshooting .modal-content {
  background-color: white;
}

@media (max-width: 575.98px) {
  .user-manual-title {
    font-size: 40px;
  }
  .card-custom {
    padding: 16px 16px 40px;
  }
  .card-icon {
    font-size: 40px;
  }
  .card-title {
    font-size: 17.6px;
  }
  .card-desc {
    font-size: 14.4px;
  }
  .troubleshooting-section {
    font-size: 20px;
  }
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
           <img alt="Company Logo" class="me-2 img-fluid" src="../images/1.svg" width="250" />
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
            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#logoutModal" id="Logout" aria-label="Logout">
              <i class="fa-solid fa-right-from-bracket ms-5"></i> Logout</button>  
             </div>
           </div>

<!-- User Manual Content Area -->
  <main class="user-manual-container user-manual-card animate__animated animate__fadeInUp">
    <h1 class="user-manual-title">User Manual</h1>
    <p class="user-manual-subtitle">We’re here to guide!</p>
    <div class="row g-3 g-md-4">
      <div class="col-12 col-sm-6 col-md-4">
        <div class="card-custom animate__animated animate__fadeInUp">
          <i class="fas fa-map-marked-alt card-icon" aria-hidden="true"></i>
          <h2 class="card-title">Getting Started</h2>
          <p class="card-desc">Quick setup guide for seamless onboarding.</p>
          <button
            type="button"
            class="btn-circle-blue"
            data-bs-toggle="modal"
            data-bs-target="#modalGettingStarted"
            aria-label="Open Getting Started modal">
            <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-4">
        <div class="card-custom animate__animated animate__fadeInUp">
          <i class="fas fa-tools card-icon" aria-hidden="true"></i>
          <h2 class="card-title">
            Technical<br />
            Specifications
          </h2>
          <p class="card-desc">
            Essential details on system requirements for optimal performance.
          </p>
          <button
            type="button"
            class="btn-circle-blue"
            data-bs-toggle="modal"
            data-bs-target="#modalTechnical"
            aria-label="Open Technical Specifications modal">
          <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
      <div class="col-12 col-sm-6 col-md-4">
        <div class="card-custom animate__animated animate__fadeInUp">
          <i class="fas fa-hand-paper card-icon" aria-hidden="true"></i>
          <h2 class="card-title">
            Safety<br />
            Precautions
          </h2>
          <p class="card-desc">
            Follow best practices for data security, account protection, and safe system usage.
          </p>
          <button
            type="button"
            class="btn-circle-blue"
            data-bs-toggle="modal"
            data-bs-target="#modalSafety"
            aria-label="Open Safety Precautions modal">
          <i class="fa-solid fa-arrow-right"></i>
          </button>
        </div>
      </div>
    </div>
    <div class="troubleshooting-section mt-4">
      Troubleshooting and FAQs
      <button
        type="button"
        class="btn-circle-blue"
        data-bs-toggle="modal"
        data-bs-target="#modalTroubleshooting"
        aria-label="Open Troubleshooting and FAQs modal">
        <i class="fa-solid fa-arrow-right"></i>
      </button>
    </div>
  </main>

  <!-- Modals -->
  <div
    class="modal fade"
    id="modalGettingStarted"
    tabindex="-1"
    aria-labelledby="modalGettingStartedLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content p-4">
    <div class="modal-header border-0 p-0">
      <h5 class="modal-title fw-bold mb-0 text-primary">Getting Started</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body">
      <div class="row">
        <!-- Left Text -->
        <div class="col-md-12">
          <p>The Melaundry Customer Information &amp; Sales Management Website is a web-based platform designed to help laundry shop owners efficiently manage customer records and sales transactions. It is specifically developed for exclusive use by staff and admin within the Melaundry shop. The website streamlines daily operations such as customer information tracking, laundry order monitoring, sales recording, and report generation.</p>
        </div>
       </div>

        <div class="row mt-4">
         <div class="col-md-8">   
          <h6 class="text-primary fw-bold mt-4">Logging In</h6>
          <ul>
            <li>Visit the Melaundry website login page.</li>
            <li>Enter your registered email and password.</li>
            <li>Click the “Sign in” button.</li>
            <li>Forgot your password? Click “Forgot Password?” to reset it.</li>
          </ul>
          <img src="../images/loginpic.png" class="img-fluid border p-2" alt="login">
        </div>


          <div class="col-md-8">
          <h6 class="text-primary fw-bold mt-4">System Navigation</h6>
          <p>The navigation panel, located on the left side, allows users to move between the following modules:</p>
          <ul>
            <li>Dashboard</li>
            <li>Customers (Admin only)</li>
            <li>Transactions</li>
            <li>Status</li>
            <li>User Manual</li>
            <li>Settings (Admin only)</li>
          </ul>
        </div>
        <div class="col-md-4 text-center mt-4 mt-md-0">
          <img src="../images/GettingStarted.png" class="img-fluid border p-2" alt="Sidebar">
        </div>
        </div>
      </div>
    </div>
</div>
</div>

<!-- another modal technical -->
  <div
    class="modal fade"
    id="modalTechnical"
    tabindex="-1"
    aria-labelledby="modalTechnicalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content p-4">
        <div class="modal-header border-0 p-0">
      <h5 class="modal-title fw-bold mb-0 text-primary">Technical Specifications</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
        <div class="modal-body">
                <div class="row m-0">
                  <div class="col-md-12">   
                  <ul>
                  <h6 class="text-primary fw-bold mt-4">System Requirements</h6>
                  <ul>
                    <li>To access the Melaundry website efficiently, your device must meet the following minimum specifications:</li>
                  </ul>
        
                  <h6 class="text-primary fw-bold mt-4">Hardware Requirements:</h6>
                  <ul>
                    <li>Processor: Intel Core i3 2GHz or equivalent</li>
                    <li>RAM: 4GB</li>
                    <li>Graphics: Standard integrated graphics card</li>
                    <li>Storage: At least 1 GB available for browser cache</li>
                    <li>Monitor Resolution: Minimum 1280x800 (Recommended: 1920x720 or 19201080)</li>
                    <li>Input Devices: Mouse and Keyboard</li>
                  </ul>
        
        
                  <h6 class="text-primary fw-bold mt-4">Software Requirements:</h6>
                  <ul>
                    <li>Operating System: WIndows 10 or later (64-bit)</li>
                    <li>Browser: Updated version of Google Chrome, Mozilla Firefox, or Microsoft Edge</li>
                    <li>Internet Connection: Minimum 10-20 Mbps (required for access and updates)</li>
                  </ul>
                  </ul>
                </div>
              </div>
            </div>
      </div>
    </div>
        
              </div>
            </div>
          </div>

          
              </div>
            </div>
          </div>

      </div>
    </div>
  </div>
<!-- end o ftechnical modal -->
  
<!-- start of safety modal -->
    <div class="modal fade"
      id="modalSafety"
      tabindex="-1"
      aria-labelledby="modalSafetyLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content p-4">
        <div class="modal-header border-0 p-0">
      <h5 class="modal-title fw-bold mb-0 text-primary">Safety Precautions</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
        <div class="modal-body">
        <div class="row mt-0">
          <!-- First Column -->
          <div class="col-md-12">
            <h6 class="text-primary fw-bold mt-4">Authentication and Authorization</h6>
            <p>Users must enter a valid username and password to access the website</p>
        
            <h6 class="text-primary fw-bold mt-4">Role-Based Access Control</h6>
            <ul>
              <li>Admin can manage all records, transactions, settings, and employees</li>
              <li>Employee can manage customer transactions but cannot modify system settings.</li>
            </ul>
        
            <h6 class="text-primary fw-bold mt-4">Data Privacy and Encryption</h6>
            <ul>
              <li>Only essential customer information is collected</li>
              <li>Passwords are <span style="color: rgb(84, 168, 128);">securely hashed</span> to protect user accounts in case of breach</li>
            </ul>
          </div>
          </div>
        
          <!-- Second row -->
         <div class="row mt-2">  
          <div class="col-md-12">
            <h6 class="text-primary fw-bold mt-4">Data Backup & Recovery</h6>
            <p>Admins must manually back up the database using <span style="font-weight: 800;">phpMyAdmin</span></p>
            <b>Backup Steps:</b>
            <ol>
              <li>open phpMyAdmin</li>
              <img src="../images/phpmyAdmin.png" class="img-fluid border p-2" alt="backUpStep1" width="500" height="500">  
              <li>Select the Melaundry database</li>
              <img src="../images/backUpStep2.png" class="img-fluid border p-2" alt="backUpStep2" width="500" height="500">
              <li>Click "Export" > Choose SQL format > Click Go.</li>
              <img src="../images/backUpStep3.png" class="img-fluid border p-2" alt="backUpStep3" width="500" height="500">
            </ol>

            <b>Recovery Steps:</b>
            <ol>
              <li>open phpMyAdmin</li>
              <img src="../images/phpmyAdmin.png" class="img-fluid border p-2" alt="RecoveryStep1" width="500" height="500">
              <li>Select or create database</li>
              <img src="../images/RecoveryStep2.png" class="img-fluid border p-2" alt="RecoveryStep2" width="500" height="500">
              <li>Click "Import" > Upload the sql backup file > Click Go.</li>
              <img src="../images/RecoveryStep3.png" class="img-fluid border p-2" alt="RecoveryStep3" width="500" height="500">
            </ol>
            <p class="text-danger m-4">Warning: Importing a backup will overwrite existing data</p>
          
        </div>
      </div>
      </div>
      </div>
    </div>
    </div>

        <!-- end of safety modal -->

        <!-- start of troubleshooting modal -->
        <div
          class="modal fade"
          id="modalTroubleshooting"
          tabindex="-1"
          aria-labelledby="modalTroubleshootingLabel"
          aria-hidden="true">
          <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content p-4">
              <div class="modal-header border-0 p-0">
      <h5 class="modal-title fw-bold mb-0 text-primary">Troubleshooting and FAQs</h5>
      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>
             <div class="modal-body">
              <div class="row m-0">
                <div class="col-md-12">   
                  <h6 class="text-primary fw-bold mt-4">Common Issues</h6>
                  <ul>
                    <li>Fogotten Password: Click the "Forgot Password?" link on the login page</li>
                    <img src="../images/loginpic.png" class="img-fluid border p-2" alt="login">
                    <!-- <li>Enter your registered email and password.</li>
                    <li>Click the “Sign in” button.</li>
                    <li>Forgot your password? Click “Forgot Password?” to reset it.</li> -->
                  </ul>
                  <h6 class="text-primary fw-bold mt-4">Contacting Support</h6>
                  <h6 class="text-dark fw-bold mt-4">For Technical Support</h6>
                  <ul>
                    <li>Email:melaundrysupport@gmail.com</li>
                    <li>Phone: 0912-345-6789</li>
                    <li>Support Hours: Monday to Saturday, 9:00 AM - 6:00 PM</li>
                  </ul>


                  <h6 class="text-dark fw-bold mt-4">When contacting support, please provide:</h6>
                  <ul>
                    <li>A brief description of the issue</li>
                    <li>Steps taken before encountering the issue</li>
                    <li>Screenshots</li>
                    <li>Your user role (Admin or Employee)</li>
                  </ul>
                  
                </div>
              </div>
            </div>
          </div>
          </div>

      </div>
    </div>
  </div>
  <!-- end of troubleshooting modal -->

  <!-- modal logout -->
  <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content text-center p-3">
        <div class="modal-body">
          <p style="font-size: 18px;">
            Are you sure you want to <strong>Logout</strong>?
          </p>
          <div class="d-flex justify-content-center gap-2 mt-3">
            <button type="button" class="btn btn-primary" id="confirmLogout">Yes</button>
            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
          </div>
        </div>
      </div>
    </div>
  </div>
<!-- end modal logout -->
 </div>
</div>
</div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
document.getElementById('confirmLogout').addEventListener('click', function () {
  window.location.href = 'logout.php';
});
</script>
</body>
</html>


