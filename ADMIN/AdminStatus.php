<?php
session_start();
include "../database/dbconnect.php";

if (!isset($_SESSION['username'])) {
    header("Location: 404.php");
    exit();
}

// Handle logout
if (isset($_POST['confirmLogout'])) {
    session_unset();      // Clear session variables
    session_destroy();    // Destroy session
    header("Location: MelaundryLogin.php");
    exit();
}



// ---------- Handle Payment Update/Delete POST ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
  // Make sure all required fields are present
  if (isset($_POST['original_fullname'])) {
      $original_fullname = $_POST['original_fullname'];
      $action = $_POST['action']; // should be 'update' or 'delete'
      
      // For update action, check if new name, amount and paymentStat are set
      if ($action === 'update') {
          if (!isset($_POST['fullname']) || !isset($_POST['amount']) || !isset($_POST['paymentStat'])) {
              // Log the error and redirect
              error_log("Update missing required fields: fullname, amount or paymentStat");
              header("Location: AdminStatus.php?error=missing_fields");
              exit;
          }
          $new_fullname = $_POST['fullname'];
          $amount = $_POST['amount'];
          $paymentStat = $_POST['paymentStat'];
      }

      // Log the POST data for debugging
      error_log("POST data received: " . print_r($_POST, true));

      // Fetch customerID based on original fullname
      $stmt = $conn->prepare("SELECT customerID FROM customertbl WHERE fullname = ?");
      $stmt->bind_param("s", $original_fullname);
      $stmt->execute();
      $result = $stmt->get_result();

      if ($result->num_rows > 0) {
          $row = $result->fetch_assoc();
          $customerID = $row['customerID'];
          error_log("Found customerID: $customerID for fullname: $original_fullname");

          // For update, update the customer name if it changed
          if ($action === 'update' && $original_fullname !== $new_fullname) {
              $stmt_name = $conn->prepare("UPDATE customertbl SET fullname = ? WHERE customerID = ?");
              $stmt_name->bind_param("si", $new_fullname, $customerID);
              if ($stmt_name->execute()) {
                  error_log("Updated customer name from '$original_fullname' to '$new_fullname'");
              } else {
                  error_log("Failed to update customer name: " . $stmt_name->error);
              }
              $stmt_name->close();
          }

          // Get the corresponding transactionID
          $stmt2 = $conn->prepare("SELECT transactionID FROM transactiontbl WHERE customerID = ?");
          $stmt2->bind_param("i", $customerID);
          $stmt2->execute();
          $result2 = $stmt2->get_result();

          if ($result2->num_rows > 0) {
              $row2 = $result2->fetch_assoc();
              $transactionID = $row2['transactionID'];
              error_log("Found transactionID: $transactionID");

              if ($action === 'update') {
                  // Add error logging
                  error_log("Updating payment for: $original_fullname, Amount: $amount, Status: $paymentStat, TransID: $transactionID");
                  
                  $stmt3 = $conn->prepare("UPDATE transactiontbl SET amount = ? WHERE transactionID = ?");
                  $stmt3->bind_param("di", $amount, $transactionID);
                  if ($stmt3->execute()) {
                      error_log("Updated amount successfully");
                      
                      $stmt4 = $conn->prepare("UPDATE statustbl SET paymentStat = ? WHERE transactionID = ?");
                      $stmt4->bind_param("si", $paymentStat, $transactionID);
                      if ($stmt4->execute()) {
                          error_log("Updated payment status successfully");
                      } else {
                          error_log("Failed to update payment status: " . $stmt4->error);
                      }
                      $stmt4->close();
                  } else {
                      error_log("Failed to update amount: " . $stmt3->error);
                  }
                  $stmt3->close();

                } elseif ($action === 'delete') {
                  error_log("Deleting laundry record for: $original_fullname, TransID: $transactionID");
              
                  // First delete from statustbl
                  $stmt = $conn->prepare("DELETE FROM statustbl WHERE transactionID = ?");
                  $stmt->bind_param("i", $transactionID);
                  $success = $stmt->execute();
                  error_log($success ? "Deleted from statustbl successfully" : "Delete from statustbl failed: " . $stmt->error);
                  $stmt->close();
              
                  if ($success) {
                      // Then delete from transactiontbl
                      $stmt = $conn->prepare("DELETE FROM transactiontbl WHERE transactionID = ?");
                      $stmt->bind_param("i", $transactionID);
                      $success = $stmt->execute();
                      error_log($success ? "Deleted from transactiontbl successfully" : "Delete from transactiontbl failed: " . $stmt->error);
                      $stmt->close();
              
                      if ($success) {
                          // Now check if the customer has any remaining transactions
                          $checkStmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM transactiontbl WHERE customerID = ?");
                          $checkStmt->bind_param("i", $customerID);
                          $checkStmt->execute();
                          $checkResult = $checkStmt->get_result();
                          $count = $checkResult->fetch_assoc()['cnt'];
                          $checkStmt->close();
              
                          if ($count == 0) {
                              // Safe to delete customer
                              $deleteCustomerStmt = $conn->prepare("DELETE FROM customertbl WHERE customerID = ?");
                              $deleteCustomerStmt->bind_param("i", $customerID);
                              if ($deleteCustomerStmt->execute()) {
                                  error_log("Deleted customer from customertbl successfully");
                              } else {
                                  error_log("Failed to delete customer from customertbl: " . $deleteCustomerStmt->error);
                              }
                              $deleteCustomerStmt->close();
                          } else {
                              error_log("Customer still has remaining transactions. Skipping delete from customertbl.");
                          }
                      }
                  }
              }
              }

  // Redirect to avoid resubmission
  header("Location: AdminStatus.php");
  exit;
}
      }
    }

// ---------- Handle Laundry Update/Delete POST ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['laundry_action'])) {
  $laundry_action = $_POST['laundry_action'];
  $original_fullname = $_POST['laundry_original_fullname'];
  
  error_log("Laundry action received: $laundry_action for customer: $original_fullname");

  // Get customerID
  $stmt = $conn->prepare("SELECT customerID FROM customertbl WHERE fullname = ?");
  $stmt->bind_param("s", $original_fullname);
  $stmt->execute();
  $result = $stmt->get_result();
  
  if ($result->num_rows === 0) {
      error_log("Customer not found: $original_fullname");
      header("Location: AdminStatus.php?error=customer_not_found");
      exit;
  }
  
  $customerID = $result->fetch_assoc()['customerID'];
  $stmt->close();
  
  // Get service
  $servicesAvail = $_POST['servicesAvail'] ?? '';
  
  error_log("Found customerID: $customerID for customer: $original_fullname, service: $servicesAvail");
  
  // Get transactionID
  $stmt = $conn->prepare("SELECT transactionID FROM transactiontbl WHERE customerID = ?");
  $stmt->bind_param("i", $customerID);
  $stmt->execute();
  $result = $stmt->get_result();
  
  if ($result->num_rows === 0) {
      error_log("No transaction found for customer: $original_fullname");
      header("Location: AdminStatus.php?error=no_transaction");
      exit;
  }
  
  $transactionID = $result->fetch_assoc()['transactionID'];
  $stmt->close();
  
  error_log("Found transactionID: $transactionID for customer: $original_fullname");

  if ($laundry_action === 'update') {
      $new_fullname = $_POST['fullname'] ?? '';
      $new_service = $_POST['servicesAvail'] ?? '';
      $laundryStat = $_POST['laundryStat'] ?? '';

      error_log("Updating laundry: Original name: $original_fullname, New name: $new_fullname, Service: $new_service, Status: $laundryStat");

      // Update customer name if changed
      if ($original_fullname !== $new_fullname && !empty($new_fullname)) {
          $stmt = $conn->prepare("UPDATE customertbl SET fullname = ? WHERE customerID = ?");
          $stmt->bind_param("si", $new_fullname, $customerID);
          $success = $stmt->execute();
          error_log($success ? "Name updated successfully" : "Name update failed: " . $stmt->error);
          $stmt->close();
      }

      // Update service if provided
      if (!empty($new_service)) {
          $stmt = $conn->prepare("UPDATE transactiontbl SET servicesAvail = ? WHERE transactionID = ?");
          $stmt->bind_param("si", $new_service, $transactionID);
          $success = $stmt->execute();
          error_log($success ? "Service updated successfully" : "Service update failed: " . $stmt->error);
          $stmt->close();
      }

      // Update laundry status if provided
      if (!empty($laundryStat)) {
          $stmt = $conn->prepare("UPDATE statustbl SET laundryStat = ? WHERE transactionID = ?");
          $stmt->bind_param("si", $laundryStat, $transactionID);
          $success = $stmt->execute();
          error_log($success ? "Laundry status updated successfully" : "Laundry status update failed: " . $stmt->error);
          $stmt->close();
      }
    } elseif ($laundry_action === 'delete') {
      error_log("Deleting laundry record for: $original_fullname, TransID: $transactionID");
      
      // First delete from statustbl due to foreign key constraints
      $stmt = $conn->prepare("DELETE FROM statustbl WHERE transactionID = ?");
      $stmt->bind_param("i", $transactionID);
      $success = $stmt->execute();
      error_log($success ? "Deleted from statustbl successfully" : "Delete from statustbl failed: " . $stmt->error);
      $stmt->close();
      
      if ($success) {
          // Then delete from transactiontbl
          $stmt = $conn->prepare("DELETE FROM transactiontbl WHERE transactionID = ?");
          $stmt->bind_param("i", $transactionID);
          $success = $stmt->execute();
          error_log($success ? "Deleted from transactiontbl successfully" : "Delete from transactiontbl failed: " . $stmt->error);
          $stmt->close();
  
          if ($success) {
              // Now check if the customer has any remaining transactions
              $checkStmt = $conn->prepare("SELECT COUNT(*) AS cnt FROM transactiontbl WHERE customerID = ?");
              $checkStmt->bind_param("i", $customerID);
              $checkStmt->execute();
              $checkResult = $checkStmt->get_result();
              $count = $checkResult->fetch_assoc()['cnt'];
              $checkStmt->close();
  
              if ($count == 0) {
                  // Safe to delete customer
                  $deleteCustomerStmt = $conn->prepare("DELETE FROM customertbl WHERE customerID = ?");
                  $deleteCustomerStmt->bind_param("i", $customerID);
                  if ($deleteCustomerStmt->execute()) {
                      error_log("Deleted customer from customertbl successfully");
                  } else {
                      error_log("Failed to delete customer from customertbl: " . $deleteCustomerStmt->error);
                  }
                  $deleteCustomerStmt->close();
              } else {
                  error_log("Customer still has remaining transactions. Skipping delete from customertbl.");
              }
          }
      }
  }

  // Redirect back to AdminStatus.php
  header("Location: AdminStatus.php");
  exit;
}

// ---------- Laundry Status ----------
$laundrySql = "
SELECT 
    c.fullname, 
    t.servicesAvail, 
    s.laundryStat
FROM 
    customertbl c
JOIN 
    transactiontbl t ON c.customerID = t.customerID
JOIN 
    statustbl s ON t.transactionID = s.transactionID
ORDER BY 
    s.laundryStat DESC, t.servicesAvail ASC
";

$laundryResult = $conn->query($laundrySql);
$rows = ""; // For laundry table

if ($laundryResult === false) {
    die("Laundry query failed: " . $conn->error);
}

if ($laundryResult->num_rows > 0) {
    while ($row = $laundryResult->fetch_assoc()) {
        $name = htmlspecialchars($row["fullname"]);
        $service = htmlspecialchars($row["servicesAvail"]);
        $status = htmlspecialchars($row["laundryStat"]);
        
        $statusClass = strtolower($status) === 'completed' ? 'badge-completed' : 'badge-pending';

        $rows .= "<tr>
                    <td class='laundry-row' data-fullname='{$name}' data-service='{$service}' data-status='{$status}'>
                      <div class='service-name'>{$name}</div>
                      <div class='service-subtext'>{$service}</div>
                    </td>
                    <td>
                      <span class='badge-status {$statusClass}'>" . ucfirst($status) . "</span>
                    </td>
                  </tr>";
    }
} else {
    $rows = "<tr><td colspan='2'>No laundry records found</td></tr>";
}

// ---------- Payment Status ----------
$paymentSql = "
SELECT 
    c.fullname, 
    t.amount, 
    s.paymentStat 
FROM 
    customertbl c
JOIN 
    transactiontbl t ON c.customerID = t.customerID
JOIN 
    statustbl s ON t.transactionID = s.transactionID
ORDER BY 
    s.paymentStat DESC, t.amount ASC
";

$paymentResult = $conn->query($paymentSql);
$paymentRows = ""; // For payment table

if ($paymentResult === false) {
    die("Payment query failed: " . $conn->error);
}

if ($paymentResult->num_rows > 0) {
    while ($row = $paymentResult->fetch_assoc()) {
        $name = htmlspecialchars($row["fullname"]);
        $amount = htmlspecialchars($row["amount"]);
        $status = htmlspecialchars($row["paymentStat"]);

        $statusClass = strtolower($status) === 'paid' ? 'badge-paid' : 'badge-payment-pending';
        $statusText = strtolower($status) === 'paid' ? 'Paid' : 'Pending Payment';

        $paymentRows .= "<tr data-fullname='" . htmlspecialchars($name, ENT_QUOTES) . "'>
        <td>
          <div class='service-name'>{$name}</div>
          <div class='service-subtext'>₱ {$amount}</div>
        </td>
        <td>
          <span class='badge-status {$statusClass}'>{$statusText}</span>
        </td>
        </tr>";
        
    }
} else {
    $paymentRows = "<tr><td colspan='2'>No payment records found</td></tr>";
}

$conn->close();
?>


<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Status - Melaundry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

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
        /* end of log out btn css */

        .input-group-text, .form-control{
            background-color: #e1e1e1;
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

        
    /* Container background */
 .content-area {
  background-color: #f0f0f0;
  padding: 32px;              
  border-radius: 12px;       
}

/* Section title */
.status-title {
  font-weight: 700;
  font-size: 28px;           
  color: #1e1e1e;
  margin-bottom: 24px;        
}

/* Cards container */
.status-cards {
  gap: 24px;                 
}

.status-card{
  transition: all 0.3s ease-out;         
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
}

.status-card:hover{
  transform: translateY(-5px) scale(1.02);
  box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
}

/* Individual card */
.status-card {
  background-color: #fff;
  border: 1px solid #c1c1c1;
  border-radius: 6px;         
  display: flex;
  flex-direction: column;
  height: 100%;
}

/* Card header */
.status-card-header {
  font-weight: 600;
  font-size: 18px;            
  padding: 16px 20px;        
  border-bottom: 1px solid #c1c1c1;
  color: #1e1e1e;
}

/* Status legend container */
.status-legend {
  padding: 16px 20px;         
  display: flex;
  flex-direction: column;
  gap: 16px;                 
}

/* Legend item */
.legend-item {
  display: flex;
  align-items: center;
  gap: 12px;                  
  color: #1e1e1e;
  font-size: 15.2px;          
}

/* Legend icons */
.legend-icon {
  width: 32px;               
  height: 32px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 17.6px;          
  flex-shrink: 0;
}

.legend-icon.pending {
  background-color: #f59e0b;
}

.legend-icon.completed {
  background-color: #1e40af;
}

.legend-icon.payment-pending {
  background-color: #111827;
  position: relative;
}

.legend-icon.payment-pending::after {
  content: "!";
  position: absolute;
  top: -4.8px;                
  right: -4.8px;
  background: #111827;
  color: white;
  font-size: 11.2px;          
  font-weight: 700;
  border-radius: 50%;
  width: 16px;                
  height: 16px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.legend-icon.paid {
  border: 2px solid #10b981;
  color: #10b981;
  position: relative;
}

.legend-icon.paid .fa-check-circle {
  position: absolute;
  bottom: -4.8px;             
  right: -4.8px;
  font-size: 12.8px;          
}

/* Table styles */
.status-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 14.4px;          
  color: #1e1e1e;
}

.status-table thead tr {
  border-bottom: 1px solid #c1c1c1;
}

.status-table th,
.status-table td {
  padding: 8px 16px;          
  border-bottom: 1px solid #c1c1c1;
  vertical-align: middle;
  
}

.status-table th {
  font-weight: 600;
  font-weight: bolder;
  background-color: lightgrey;
  font-weight: bolder;
}

/* laundry and payment card stat */
.status-table tbody tr:nth-child(even) {
  background-color: #f9f9f9;
}

.status-table tbody tr:nth-child(odd) {
  background-color: #ffffff;
}

.status-table tbody tr:hover {
  background-color: #e2e8f0;
  cursor: pointer;
}
/* end laundry and payment card hover css */

.service-name,
.amount-due {
  font-weight: 500;
}

.service-subtext,
.amount-subtext {
  font-size: 12px;            
  color: #6b7280;
}

/* Status badges */
.badge-status {
  font-size: 12px;            
  font-weight: 700;
  padding: 4px 12px;          
  border-radius: 6px;         
  white-space: nowrap;
  text-align: center;
  width: 150px;
  display: inline-block;
}

.badge-completed {
  background-color: #1e40af;
  color: white;
}

.badge-pending {
  background-color: #f59e0b;
  color: white;
}

.badge-paid {
  background-color: #10b981;
  color: white;
}

.badge-payment-pending {
  background-color: #111827;
  color: white;
}

/* Card bottom button container */
.card-footer {
  padding: 16px 20px;         
  border-top: 1px solid #c1c1c1;
}

/* View Table button */
.btn-view-table {
  background-color: #2563eb;
  color: white;
  font-size: 12.8px;         
  font-weight: 600;
  padding: 6px 16px;          
  border-radius: 6px;         
  border: none;
  cursor: pointer;
  transition: background-color 0.2s ease-in-out;
}

.btn-view-table:hover,
.btn-view-table:focus {
  background-color: #1d4ed8;
  outline: none;
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.5);
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
  .status-cards {
    flex-direction: column !important;
  }
}

/* Search and sort container */
.search-sort-container {
  display: flex;
  gap: 16px;                 
  align-items: center;
  padding: 12px 20px;         
  border-bottom: 1px solid #c1c1c1;
  flex-wrap: wrap;
}

/* Search input group */
.search-input-group {
  flex: 1 1 200px;
  max-width: 300px;
}

/* Sort select */
.sort-select {
  width: 150px;
  font-size: 14.4px;          
  padding: 6px 12px;          
  border-radius: 6px;         
  border: 1px solid #c1c1c1;
  background-color: white;
  color: #1e1e1e;
  cursor: pointer;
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
     <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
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
       </button>
       </div>
      </div>


<!-- start of status content area -->
  <main class="content-area container">
    <h1 class="status-title">Status</h1>
    <div class="d-flex status-cards flex-md-row flex-column">
      <!-- Laundry Status Card -->
      <section class="status-card flex-fill me-md-3 mb-3 mb-md-0 animate__animated  animate__fadeInDown">
        <div class="status-card-header">Laundry Status</div>
        <div class="status-legend">
          <div class="legend-item">
            <div class="legend-icon pending">
              <i class="far fa-clock"></i>
            </div>
            Pending
          </div>
          <div class="legend-item">
            <div class="legend-icon completed">
              <i class="fas fa-check"></i>
            </div>
            Completed
          </div>
        </div>
        <div>
          <h3 class="status-card-header" style="border-top:none;">Preview</h3>
          <table class="status-table" id="laundrytable">
            <thead>
              <tr>
                <th>Service</th>
                <th>Laundry Status</th>
              </tr>
            </thead>
            <tbody id="laundryTableBody">
            <?= $rows ?>
            </tbody>
          </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <button type="button" class="btn-view-table" data-bs-toggle="modal" data-bs-target="#laundryModal">
            View Table
          </button>
          <div class="search-sort-container">
            <div class="input-group search-input-group">
              <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-search"></i>
              </span>
              <input
                type="search"
                class="form-control border-start-0"
                placeholder="Search"
                aria-label="Search Laundry"
                oninput="filterLaundryTable(this.value)"
              />
            </div>
            <select class="sort-select" aria-label="Sort Laundry" onchange="sortLaundryTable(this.value)">
              <option value="default">Sort By</option>
              <option value="service-asc">Service A-Z</option>
              <option value="service-desc">Service Z-A</option>
              <option value="status-asc">Status Pending First</option>
              <option value="status-desc">Status Completed First</option>
            </select>
          </div>
        </div>
      </section>

      <!-- Payment Status Card -->
      <section class="status-card flex-fill ms-md-3 animate__animated  animate__fadeInDown">
        <div class="status-card-header">Payment Status</div>
        <div class="status-legend">
          <div class="legend-item">
            <div class="legend-icon payment-pending">
              <i class="fas fa-dollar-sign"></i>
            </div>
            Pending Payment
          </div>
          <div class="legend-item">
            <div class="legend-icon paid">
              <i class="fas fa-dollar-sign"></i>
              <i class="fas fa-check-circle"></i>
            </div>
            Paid
          </div>
        </div>
        <div>
          <h3 class="status-card-header" style="border-top:none;">Preview</h3>
          <table class="status-table" id="paymentTable">
            <thead>
              <tr>
                <th>Amount Due</th>
                <th>Payment Status</th>
              </tr>
            </thead>
            <tbody id="paymentTableBody">
            <?= $paymentRows ?>
            </tbody>
          </table>
        </div>
        <div class="card-footer d-flex justify-content-between align-items-center flex-wrap gap-2">
          <button type="button" class="btn-view-table" data-bs-toggle="modal" data-bs-target="#paymentModal">
            View Table
          </button>
          <div class="search-sort-container">
            <div class="input-group search-input-group">
              <span class="input-group-text bg-white border-end-0">
                <i class="fas fa-search"></i>
              </span>
              <input
                type="search"
                class="form-control border-start-0"
                placeholder="Search"
                aria-label="Search Payment"
                oninput="filterPaymentTable(this.value)"
              />
            </div>
            <select class="sort-select" aria-label="Sort Payment" onchange="sortPaymentTable(this.value)">
              <option value="default">Sort By</option>
              <option value="name-asc">Name A-Z</option>
              <option value="name-desc">Name Z-A</option>
              <option value="status-asc">Pending First</option>
              <option value="status-desc">Paid First</option>
            </select>
          </div>
        </div>
      </section>
    </div>

    <!-- Laundry Modal -->
    <div
      class="modal fade"
      id="laundryModal"
      tabindex="-1"
      aria-labelledby="laundryModalLabel"
      aria-hidden="true"
    >
      <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="laundryModalLabel">Laundry Status - Full Table</h5>

            <div class="search-sort-container">
                <div class="input-group search-input-group">
                  <span class="input-group-text bg-white border-end-0">
                    <i class="fas fa-search"></i>
                  </span>
                  <input
                    type="search"
                    class="form-control border-start-0"
                    placeholder="Search"
                    aria-label="Search Laundry"
                    oninput="filterLaundryTable(this.value)"
                  />
                </div>
                <select class="sort-select" aria-label="Sort Laundry" onchange="sortLaundryTable(this.value, true)">
                    <option value="default">Sort By</option>
                    <option value="service-asc">Service A-Z</option>
                    <option value="service-desc">Service Z-A</option>
                    <option value="status-asc">Status Pending First</option>
                    <option value="status-desc">Status Completed First</option>
                </select>
              </div>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body p-0">
            <table class="table mb-0 status-table" id="laundryModalTable">
              <thead class="table-light">
                <tr>
                  <th>Service</th>
                  <th>Laundry Status</th>
                </tr>
              </thead>
              <tbody>
              <?= $rows ?>
              </tbody>
            </table>
          </div>


          <form method="POST" action="AdminStatus.php" id="laundryForm">
  <div class="modal-footer">
    <div class="container">
      <div class="row">
        <!-- Left Column -->
        <div class="col-md-6">
          <input type="hidden" name="laundry_original_fullname" id="laundry_original_fullname" value="">
          
          <label for="laundry_fullname" class="form-label mb-1"><b>Full Name</b></label>
          <input type="text" class="form-control form-control-sm mb-2" id="laundry_fullname" name="fullname" pattern="[A-Za-z\s]+" title="Please enter letters only" required>

          <label for="servicesAvail" class="form-label mb-1">Service Availed</label>
                              
                              <select class="form-select form-select-sm mb-2" id="servicesAvail" name="servicesAvail" required>
                              <option selected disabled></option>
                              <option value="Wash and Dry with Fold">Wash and Dry with Fold</option>
                              <option value="Wash and Dry">Wash and Dry</option>
                              <option value="Wash and Dry with Customer-provided Detergent">Wash and Dry with Customer-provided Detergent</option>
                              <option value="Dry Only">Dry Only</option>
                              <option value="Wash Only with Customer-provided Detergent">Wash Only with Customer-provided Detergent</option>
                              </select>
        </div>

        <!-- Right Column -->
        <div class="col-md-6">
          <label for="laundryStat" class="form-label mb-1"><b>Laundry Status</b></label>
          <div class="d-flex align-items-center gap-2">
            <select class="form-select form-select-sm w-auto" id="laundryStat" name="laundryStat" required>
              <option selected disabled>Choose an option</option>
              <option value="Completed">Completed</option>
              <option value="Pending">Pending</option>
            </select>
          </div>
        </div>
      </div>
    </div>
    
    <div class="mt-4">
      <button type="submit" class="btn btn-primary btn-sm" name="laundry_action" value="update">Update</button>
      <button type="submit" class="btn btn-danger btn-sm" name="laundry_action" value="delete">Delete</button>
      <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
    </div>
  </div>
</form>
    </div>
  </div>
</div>
							



          </div>
        </div>
      </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="paymentModalLabel">Payment Status - Full Table</h5>
        <div class="search-sort-container">
          <div class="input-group search-input-group">
            <span class="input-group-text bg-white border-end-0">
              <i class="fas fa-search"></i>
            </span>
            <input
              type="search"
              class="form-control border-start-0"
              placeholder="Search"
              aria-label="Search Payment"
              oninput="filterPaymentTable(this.value)"
            />
          </div>
          <select class="sort-select" aria-label="Sort Payment" onchange="sortPaymentTable(this.value, true)">
            <option value="default">Sort By</option>
            <option value="name-asc">Name A-Z</option>
            <option value="name-desc">Name Z-A</option>
            <option value="status-asc">Pending First</option>
            <option value="status-desc">Paid First</option>
          </select>     
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body p-0">
        <table class="table mb-0 status-table" id="paymentModalTable">
          <thead class="table-light">
            <tr>
              <th>Amount Due</th>
              <th>Payment Status</th>
            </tr>
          </thead>
          <tbody id="paymentModalTableBody">
            <?= $paymentRows ?>
          </tbody>
        </table>
      </div>
      
      <form method="POST" action="AdminStatus.php" id="paymentForm">
        <div class="modal-footer">
          <div class="container">
            <div class="newCus1">
              <div class="row">
                <!-- Left Column -->
                <div class="col-md-6">
                  <!-- Hidden field to store the original name for identification -->
                  <input type="hidden" id="original_fullname" name="original_fullname">
                  
                  <label for="payment_fullname" class="form-label mb-1"><b>Full Name</b></label>
                  <input type="text" class="form-control form-control-sm mb-2" id="payment_fullname" name="fullname" pattern="[A-Za-z\s]+" title="Please enter letters only" required>

                  <label for="payment_amount" class="form-label mb-1"><b>Amount</b></label>
                  <input type="number" step="0.01" class="form-control form-control-sm mb-2" id="payment_amount" name="amount">
                </div>

                <!-- Right Column -->
                <div class="col-md-6">
                  <label for="payment_status" class="form-label mb-1"><b>Payment Status</b></label>
                  <div class="d-flex align-items-center gap-2">
                    <select class="form-select form-select-sm w-auto" id="payment_status" name="paymentStat">
                      <option selected disabled>Choose an option</option>
                      <option value="Paid">Paid</option>
                      <option value="Pending Payment">Pending Payment</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="pt-2 mt-4">
            <button type="submit" name="action" value="update" class="btn btn-primary btn-sm">Update</button>
            <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm">Delete</button>
            <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </form>
    </div>
  </div>
</div>
</div>

<!-- modal logout -->
<form class="login-form" id="frmLogout" method="POST" action="AdminStatus.php">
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

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../js/EmpStatusScript.js"></script>
  <script src="../js/adminStatus.js"></script>

  <script>
document.getElementById('confirmLogout').addEventListener('click', function () {
  window.location.href = 'logout.php';
});
</script>




</body>
</html>


