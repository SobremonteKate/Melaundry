<?php
session_start();
include "../database/dbconnect.php";

// Redirect if not logged in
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

// Check if this is an API request for dashboard data
if (isset($_GET['api']) && $_GET['api'] == 'dashboard_data') {
    // NEW CODE: Get daily sales for the current week
    $weeklyData = [];
    
    // Get the start and end date of the current week (Sunday to Saturday)
    $today = date('Y-m-d');
    $dayOfWeek = date('w', strtotime($today));
    $startDate = date('Y-m-d', strtotime('-' . $dayOfWeek . ' days', strtotime($today)));
    $endDate = date('Y-m-d', strtotime('+' . (6 - $dayOfWeek) . ' days', strtotime($today)));
    
    // Query to get daily totals for the week
    $weeklySalesQuery = $conn->query("
        SELECT 
            DATE(transactionDate) as date,
            SUM(amount) as dailyTotal
        FROM 
            transactiontbl
        WHERE 
            DATE(transactionDate) BETWEEN '$startDate' AND '$endDate'
        GROUP BY 
            DATE(transactionDate)
    ");
    
    // Initialize array with all days of week (with zero values)
    $daysOfWeek = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
    foreach ($daysOfWeek as $day) {
        $weeklyData[$day] = 0;
    }
    
    // Populate with actual data
    if ($weeklySalesQuery) {
        while ($row = $weeklySalesQuery->fetch_assoc()) {
            $dayName = date('l', strtotime($row['date'])); // Get day name (Monday, Tuesday, etc.)
            $weeklyData[$dayName] = (float)$row['dailyTotal'];
        }
    }
  

    
    // Return the data as JSON with weekly sales only
    header('Content-Type: application/json');
    echo json_encode([
        'WeeklySales' => $weeklyData
    ]);
    exit(); // Important: stop execution here for API requests
}



// Ensure DB connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Show data on tbl
$sql = "
    SELECT customertbl.fullname, transactiontbl.amount, transactiontbl.transactionDate
    FROM customertbl
    INNER JOIN transactiontbl ON customertbl.customerID = transactiontbl.customerID
";
$result = mysqli_query($conn, $sql);

// Fetch total number of customers
$totalCustomersQuery = $conn->query("SELECT COUNT(*) AS total FROM customertbl");
if ($totalCustomersQuery) {
    $totalCustomers = $totalCustomersQuery->fetch_assoc()["total"];
} else {
    $totalCustomers = 0;
}

// Fetch total pending laundries
$pendingLaundriesQuery = $conn->query("SELECT COUNT(*) AS total FROM statustbl WHERE laundryStat = 'Pending'");
if ($pendingLaundriesQuery) {
    $pendingLaundries = $pendingLaundriesQuery->fetch_assoc()["total"];
} else {
    $pendingLaundries = 0;
}
?>





<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <style>
       
    /* nav and search bar css */
    body {
        font-family: 'Roboto', sans-serif;
        background-color: whitesmoke;
    }
    /* .sidebar {
        background-color: white;
        height: 100vh;
        padding: 20px;
    } */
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
   

     .bold-text, .h1 {
        font-weight:bolder;
        color: #0d6efd; 

   }

    
    .card-custom {
       transition: all 0.3s ease-out;
       border: none; 
       box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
   }

   .card-custom:hover {
       transform: translateY(-5px) scale(1.02);
       box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
   
   }

    .card-header-custom {
        background-color: #007bff;
        color: #fff;
        border-radius: 10px 10px 0 0;
    }
    .btn-custom {
        background-color: #007bff;
        color: #fff;
        border-radius: 5px;
        display: flex;
    }

    .btn-custom:hover{
        background-color: #6ac5ef;
    }

    .table {
       border-radius: 10px;
       overflow: hidden; 
       box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
       background-color: #fff; 
    }


    .card-header-custom {
      background-color: #007bff;
      border-top-left-radius: 10px;
      border-top-right-radius: 10px;
      padding: 1rem;
      font-weight: bold;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }
    
    .card-metric {
     display: flex;
     flex-direction: column;
    }

    .card-title {
      display: flex;
      align-items: center;
      font-size: 24px;
      font-weight: 700;
      margin: 0;
      color: #333;
    }

    .card-title i {
       font-size: 22px;
       color: #0d6efd; 
       margin-right: 10px;
    }

    .card-value {
       font-size: 24px;
    }

    .card-text {
       margin-top: 4px;
       font-size: 14px;
       color: #666;
    }

   .chart-container {
      position: relative; 
      height: 300px;
      width: 100%;
      margin: 0 auto;
}

#myChart {
  width: 100% !important;
  height: 100% !important;
}

/* CSS for the card to ensure proper spacing */
.card-custom {
  margin-bottom: 20px;
  box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.card-body {
  padding: 1.25rem;
}
.card{
    border-radius: 10px; 
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
     border-color:none;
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
          <!-- <i class="fas fa-search"></i> -->
        </span>
        <!-- <input class="form-control" placeholder="Navigate Here" type="text" id="sidebarSearch"/> -->
      </div>     
      <div class="d-flex align-items-center">
      <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#logoutModal" id="Logout" name="Logout">
        <i class="fa-solid fa-right-from-bracket ms-5"></i> Logout</button> 
      </div>
     </div>

   <!--content area  -->
     <div class=" card animate__animated animate__fadeInRight bg-light p-4 rounded-3">
      </h1>
      <div class="row mt-4">
        <div class="col-md-4">
            <h1 class="welcome-text mb-0">
                Welcome Back, </h1>
                <span class=" h1 bold-text">
                 Admin!
                </span>
        </div>
       <div class="col-md-4">
  
        <div class="card card-custom animate__animated  animate__fadeInDown">
         <div class="card-body d-flex align-items-center">
          <div class="card-metric">
            <h2 class="card-title">
              <i class="fas fa-user"></i>
              <span class="card-value"><?php echo $totalCustomers; ?></span>
            </h2>
            <p class="card-text">Total Customers</p>
          </div>
         </div>
        </div>
       </div>
       <div class="col-md-4">
        <div class="card card-custom animate__animated  animate__fadeInDown">
         <div class="card-body d-flex align-items-center">
            <div class="card-metric">
                <h2 class="card-title">
                    <i class="fas fa-clock">
                    </i>
                  <span class="card-value"><?php echo $pendingLaundries; ?></span>
                </h2>
                <p class="card-text">Pending Laundries</p>
              </div>
              
         </div>
        </div>
       </div>
      </div>
      <div class="row mt-4">

       <div class="col-md-12">
        <div class="card card-custom animate__animated animate__fadeInRight">
         <div class="card-body">
            <h5 class="card-title">Daily Sales</h5>
            <div class="chart-container">
              <canvas id="myChart"></canvas>
            </div>
         </div>
        </div> 
       </div>

      </div>

      <div class="mt-4">
       <h5 class="card-header card-header-custom">
        Recent Transactions
       </h5>
       <table class="table table-striped table-hover">
        <thead>
         <tr>
          <th>Customer</th>
          <th>Date</th>
          <!-- <th>Status</th> -->
          <th>Amount</th>
         </tr>
        </thead>

        <tbody>
         <tr>
         <?php

            while($row = mysqli_fetch_assoc($result))
              {
            ?>
              <!-- <td class="customerID"><?php echo $row['customerID'] ?></td> -->
              <td><?php echo $row['fullname'] ?></td>
              <td><?php echo $row['transactionDate'] ?></td>
              <td><?php echo $row['amount'] ?></td>
            </tr>
            <?php
            } 
            ?>
        </tbody>
       </table>
      </div>
      <div class="d-flex mt-4">
       <!-- Code of Ethics -->
<button class="btn btn-custom me-2" data-bs-toggle="modal" data-bs-target="#modalEthics">
  Code of Ethics
</button>

<!-- Terms and Condition & Data Privacy -->
<button class="btn btn-custom me-2" data-bs-toggle="modal" data-bs-target="#modalTerms">
  Terms and Conditions
</button>

<!-- Terms and Condition & Data Privacy -->
<button class="btn btn-custom me-2" data-bs-toggle="modal" data-bs-target="#modalPrivacy">
  Data Privacy
</button>
<!-- Terms Of Service -->
<button class="btn btn-custom me-2" data-bs-toggle="modal" data-bs-target="#modalTermsService">
  Terms Of Service
</button>


      </div>
     </div>
    </div>
   </div>
  </div>

  <!-- Modal for Code of Ethics --> 
  <div class="modal fade" id="modalEthics" tabindex="-1" aria-labelledby="modalEthicsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-primary" id="modalEthicsLabel">Code of Ethics</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="container-fluid">

            <h6 class="fw-bold text-primary">1. Authorized Access and Usage</h6>
            <p>
              The system is strictly intended for use by authorized personnel of Melaundry Admins and Employees.
              Each user must operate strictly within their assigned role and responsibilities. Sharing login credentials
              or granting access to unauthorized individuals is prohibited.
            </p>
  <br>
            <h6 class="fw-bold text-primary">2. Defined Role Responsibilities</h6>
            <ul>
              <li><strong>Admins</strong> 
                <p>have full control over the system, including managing customer records, generating reports, viewing and handling sales, updating or deleting data, and managing user access.</p></li>
              <li><strong>Employees</strong> 
                <p>are limited to adding and viewing records only. They cannot update, delete, or view sales and financial data. Attempting to access restricted modules or bypass these limitations is a violation of this code.</p></li>
            </ul>
  <br>
            <h6 class="fw-bold text-primary ">3. Customer Information Confidentiality</h6>
            <p>
              All customer data—including names, contact details, and transaction history—is confidential and must be
              handled with care. No information may be disclosed, exported, or used outside the scope of daily operations.
              All users must comply with the Data Privacy Act of 2012 (Republic Act No. 10173).
            </p>
  <br>
            <h6 class="fw-bold text-primary">4. Data Integrity and Honesty</h6>
            <p>
              Every transaction, customer detail, and record must be entered accurately and truthfully. Falsifying data,
              manipulating records, or submitting incomplete or fake entries for convenience or personal benefit is not allowed.
            </p>
  <br>
            <h6 class="fw-bold text-primary">5. Restricted Financial Data Access</h6>
            <p>
              Only Admins may view sales transactions, income reports, or financial summaries. Employees must refrain
              from requesting, viewing, or attempting to access financial information unless expressly granted permission.
            </p>
  <br>
            <h6 class="fw-bold text-primary">6. Responsible Use of System Accounts</h6>
            <p>
              Each user must use their system account responsibly and within their assigned role. Employees and Admins must avoid
              carelessness, such as leaving the system open and unattended or allowing others to use their account. All actions
              taken using a specific account will be considered that user's responsibility. Any misuse or suspicious activity
              must be reported immediately to the Admin.
            </p>
  <br>
            <h6 class="fw-bold text-primary">7. System Scope and Limitations</h6>
            <p>
              The system is developed specifically for Melaundry’s single-location operations. Users must not attempt unauthorized
              installations, system transfers, or third-party modifications without proper approval from system administrators.
            </p>
  <br>
            <h6 class="fw-bold text-primary">8. Workplace Use and Proper System Conduct</h6>
            <p>
              The system must only be used for legitimate business operations during working hours. Users should refrain from
              any form of misuse, including unauthorized browsing, non-work-related usage, or actions that could disrupt
              workflow and system integrity.
            </p>
  <br>
            <h6 class="fw-bold text-primary">9. Legal and Policy Compliance</h6>
            <p>
              All users are expected to follow Philippine laws and all internal Melaundry policies while using the system.
              This includes regulations related to digital use, tax compliance, and business conduct.
            </p>
  <br>
            <h6 class="fw-bold text-primary">10. Commitment to Improvement and Reporting</h6>
            <p>
              Users are encouraged to report bugs, system issues, or suspicious behavior, and are welcome to suggest improvements.
              Constructive feedback must be shared respectfully and only with the Admin or the trusted system developer.
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>  
  <!-- end of modal for Code of Ethics -->

  <!-- modal for Terms and Conditions-->
  <div class="modal fade" id="modalTerms" tabindex="-1" aria-labelledby="modalTermsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-primary" id="modalTermsLabel">Terms and Condition</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="container-fluid">
            <strong class="text-primary">Conditions of Use:</strong>
               <p>By using this system, you certify that you have read and reviewed this Agreement and that you agree to comply with its terms. If you do not wish to be bound by this Agreement, you are advised to stop using the system immediately. The researchers grant use and access to this system only to those who have accepted its terms.</p>
    <br>
            <strong class="text-primary">Age Restriction:</strong>
               <p>By using this system, you warrant that you are at least 18 years of age and are legally able to adhere to this Agreement. The researchers assume no responsibility for any liabilities related to age misrepresentation.</p>
   <br>
            <strong class="text-primary">Site Preparation:</strong> 
               <p>The client shall prepare the site for installation and render all reasonable assistance during the implementation of the system. Site preparation includes providing a working device, such as a personal computer, and suitably placed furnishing for the efficient and effective installation. The researchers shall not be liable for any damages caused by deficiencies in site preparation, except when such deficiency is solely due to the researchers' negligence.</p>
   <br>
            <strong class="text-primary">Training:</strong>
               <p>The researchers shall provide basic training for the operation of the system. The client shall accept the training upon acceptance of the system.</p>
   <br>
            <strong class="text-primary">Use:</strong>
               <p>The client may use the system only for their own use, on a single computer system, at the designated installation address or at a future relocation, provided that the client promptly notifies the researchers of any address changes. Researchers will not be responsible for, nor provide support for, systems that have been modified by the client in any manner other than authorized tailoring to the designated computer system.</p>
   <br>
            <strong class="text-primary">Updates:</strong>
               <p>Researchers may advise the client of enhancements and updates to the system. The client may obtain such updates as they become available, under the terms then in effect as set by the researchers. Researchers may, at their sole discretion, provide enhancements and upgrades free of charge. All enhancements and updates are subject to the terms of this Agreement.</p>
   <br>
            <strong class="text-primary">Copies:</strong>
               <p>The client shall not reproduce or redistribute the system for any purpose, whether electronic, digital, or through any form of trademark registration.</p>
  <br>
            <strong class="text-primary mt-2">Transfer:</strong>
               <p>The client may not rent, lease, lend, or sublicense the system.</p>
  <br> 
            <strong class="text-primary">Proprietary Rights:</strong>
               <p>The client acknowledges and agrees that the system (including, but not limited to, the Melaundry Customer Information & Sales Management System and user manual, together with all copies, enhanced versions, or updates) are and shall remain the property of the researchers.</p>
    
            <p>The client also acknowledges that the ideas and expressions contained in the system, the user manuals, and any nonpublic information disclosed during service provision are confidential, proprietary information, and trade secrets of the researchers.</p>
            <br>
            <p>The client agrees to hold all confidential information in strict confidence and not to transfer, dispose of, publish, display, disclose, or otherwise make the confidential information available in any manner.</p>
            <br>
            <p>The client shall be responsible for any damages or losses due to unauthorized copying or disclosure. Unauthorized disclosure will cause irreparable harm to the researchers, who shall be entitled to seek injunctions and other appropriate remedies.</p>
            <br>
            <strong class="text-primary">Notices:</strong><p>All applicable rights, including patents, copyrights, trademarks, and trade secrets in the system, are and shall remain with the researchers. To protect these rights, the client agrees not to remove, alter, or tamper with any notices on any system product.</p>
  <br>   
            <strong class="text-primary">System Support:</strong>
               <p>Researchers will provide system support via telephone and internet remote connection. Researchers have no obligation to provide support for issues not directly related to the system itself, including problems caused by computer viruses, spyware, Windows updates, or adware.</p>
  <br>  
            <strong class="text-primary">Limitations on System:</strong>
               <p>Researchers do not warrant that the client's operation of the system will be uninterrupted or error-free. The client assumes responsibility for taking adequate precautions against damages resulting from interruptions or errors.</p>
            <br>
            <strong>In addition, the researchers are not liable for system issues where the system has:</strong>
            <ul>
              <li>Been serviced, modified, repaired, or altered by anyone other than the researchers;</li>
              <li>Not been installed or maintained according to the researchers' instructions;</li>
              <li>Been subjected to electrical stress, power fluctuations, improper or unauthorized use, negligence, or malware attacks.</li>
            </ul>
<br>    
            <strong class="text-primary">Notice of Commercial Product:</strong>
               <p>The goods and services provided under this Agreement are not consumer products and are therefore not governed by consumer product protection laws.</p>
 <br>   
            <strong class="text-primary">Limitation on Liability:</strong>
               <p>Researchers are not liable for any damages that may occur to the client as a result of misuse of the system.</p>
<br>    
            <strong class="text-primary">Modification of Terms:</strong>
               <p>Researchers reserve the right to edit, modify, and change this Agreement at any time. Researchers will inform the client of any changes via electronic mail. This Agreement constitutes the entire understanding between the researchers and the client, superseding all prior agreements regarding the use of this system.</p>
    
            <hr class="my-4">
    
    
     
    </div>
          </div>        
        </div>
      </div>
    </div>
  </div>  
  <!-- end of modal for Terms and Condition & Data Privacy  -->

    <!-- modal for Data Privacy -->
  <div class="modal fade" id="modalPrivacy" tabindex="-1" aria-labelledby="modalPrivacyLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-primary" id="modalPrivacyLabel">Data Privacy</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="container-fluid">

            <p>Melaundry values and upholds the privacy and protection of all personal data entered and stored within the Melaundry Customer Information and Sales Management System (MCISMS). In compliance with the Data Privacy Act of 2012 (RA 10173) of the Philippines, we commit to ensuring that all data is collected, processed, and maintained in a lawful, fair, and secure manner.</p>
    <br>
            <strong class="text-primary">1. Collection of Data</strong>
            <p>MCISMS collects and stores personal and transaction-related information including, but not limited to:</p>
            <ul>
              <li>Customer full name</li>
              <li>Contact number</li>
              <li>Address</li>
              <li>Laundry transaction records (dates, services availed, quantity, price)</li>
            </ul>
    
            <p>This data is gathered solely for the purpose of managing laundry transactions, ensuring service accuracy, and supporting business operations.</p>
    <br>
            <strong class="text-primary">2. Use and Processing of Data</strong>
            <p>All collected data shall only be used for:</p>
            <ul>
              <li>Processing and recording laundry services</li>
              <li>Generating internal reports</li>
              <li>Customer communication related to service status (e.g., pick-up, delivery)</li>
              <li>Monitoring business performance (Admin access only)</li>
            </ul>
    
            <p>Melaundry will never sell, rent, or distribute customer data to third parties without explicit consent, except when required by law.</p>
    <br>
            <strong class="text-primary">3. Access and Confidentiality</strong>
            <p>System access is strictly role-based:</p>
            <ul>
              <li>Admins may access full customer records, sales reports, and manage data.</li>
              <li>Employees may only add or view customer transactions and information. They are restricted from accessing, editing, or deleting sensitive data such as sales records.</li>
            </ul>
            <p>All users are expected to maintain confidentiality and are prohibited from disclosing or using customer data outside its intended purpose.</p>
    <br>
            <strong class="text-primary">4. Data Storage and Retention</strong>
            <p>Customer information is securely stored within the system’s protected database. Data will be retained only for as long as necessary to fulfill its intended business purpose, or as required by law.</p>   
      <br>      
            <strong class="text-primary">5. Data Security Measures</strong>
            <p>We implement administrative, technical, and physical safeguards to ensure the integrity and security of all stored data, including:</p>
            <ul>
              <li>Role-based access controls</li>
              <li>Secure login credentials</li>
              <li>Regular system monitoring and maintenance</li>
            </ul>
            <p>Users are responsible for protecting their own accounts and reporting any suspicious activities immediately.</p>   
     <br>      
            <strong class="text-primary">6. Data Subject Rights</strong>
            <p>Customers have the right to:</p>
            <ul>
              <li>Be informed about how their data is being used</li>
              <li>Request correction or update of inaccurate information</li>
              <li>Request deletion of their data, unless retention is required by law or business necessity</li>
              <li>File a complaint in case of data misuse</li>
            </ul>
            <p>Requests may be directed to Melaundry’s Admin team or designated data protection personnel.</p>  
     <br>       
            <strong class="text-primary">7. Updates to This Statement</strong>
            <p>Melaundry reserves the right to update this Data Privacy Statement to reflect changes in legal requirements or system operations. Users and customers will be notified of significant changes.</p>
    
    
     
    </div>
          </div>        
        </div>
      </div>
    </div>
  </div>  


  <!-- Terms of Service modal -->
  <div class="modal fade" id="modalTermsService" tabindex="-1" aria-labelledby="modalTermsServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-primary" id="modalTermsServiceLabel">Terms of Service</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="container-fluid">
              
                <p class="fw-bold">Melaundry Customer Information & Sales Management System (MCISMS) Effective: April 2025</p><br>
              
                <p>Welcome! This document outlines the rules and guidelines for using the Melaundry Customer Information & Sales Management System (MCISMS). By accessing or using the system, you agree to everything written here. If you don’t agree with these terms, we kindly ask that you don’t use the system</p><br>
              
              <h6 class="text-primary fw-bold">Who Can Use the System</h6>
                <p>The system is intended for Melaundry's team only — specifically, assigned Admins and Employees. Users must be at least 18 years old and capable of entering into a legal agreement to access and use the system.</p><br>
              
              <h6 class="text-primary fw-bold">Access & Roles</h6>
                <p>We designed the system with different types of users in mind:</p>
              <ul>
                <li>Admins have full access. They can manage customers, handle payments, generate reports, and make system-wide changes</li>
                <li>Employees have limited access. They can add or view customer records and update statuses, but can’t see or change financial data.</li>
              </ul>
                <p>Sharing accounts, attempting to access unauthorized parts of the system, or misusing login credentials is strictly not allowed.</p><br>
              
                <h6 class="text-primary fw-bold">Proper Use of the System</h6>
                <p>The MCISMS is intended solely for Melaundry’s internal operations and must be used for legitimate work-related purposes only. This means:</p>
              <ul>
                <li>No tampering, copying, or redistributing the system.</li>
                <li>No installing the system elsewhere or modifying it without permission.</li>
                <li>No non-work usage that could affect performance or security.</li>
              </ul><br>
                
                <h6 class="text-primary fw-bold">Privacy & Data Protection</h6>
                <p>Customer data is a priority. Melaundry complies with the Data Privacy Act of 2012 (Republic Act No. 10173) and expects all users to do the same.  This includes:</p>
              <ul>
              <li>Handle customer names, contact info, and laundry records with care.</li>
              <li>Don’t share or export data outside the business.</li>
              <li>Keep logins private and report anything suspicious right away.</li>
            </ul><br>

              <h6 class="text-primary fw-bold">System SupportOwnership of the System</h6>
              <p>The system,  including all code, design, manuals, and updates, remains the exclusive property of the developers who built it. Users are permitted to use the system but may not copy, sell, or distribute it without prior written consent.</p><br>

              <h6 class="text-primary fw-bold">System Requirements and Setup</h6> 
              <p>The system is designed to run on a single computer at Melaundry’s location. You just need:</p>
            <ul>
              <li>A working PC or laptop</li>
              <li>Stable internet</li>
              <li>A printer (optional but helpful)</li>
            </ul>
              <p>Basic training will be provided by the developers to ensure smooth usage.</p><br>

              <h6 class="text-primary fw-bold">Support & Troubleshooting</h6>
              <p>Support is available via phone or remote access. We’ll do our best to help out, but please note:</p>
            <ul>
              <li>We can’t fix problems caused by unrelated software (like viruses or Windows updates).</li>
              <li>We also don’t support issues that come from modifying the system without approval.</li>
            </ul><br>

              <h6 class="text-primary fw-bold">System Limitations</h6>
              <p>While the system is built to be reliable, occasional hiccups or downtime may occur.Additional notes</p>
            <ul>
                <li>The system is designed for local use only, not remote or online access.</li>
                <li>It operates best with a stable internet connection.</li>
                <li>It currently does not support multiple branches or franchises — although future updates may address this.</li>
           </ul><br>

              <h6 class="text-primary fw-bold">Changes to the Terms</h6>
              <p>We may release improvements or new features from time to time. Updates may be free or subject to new terms, and you will be notified of any significant changes.</p><br>

              <h6 class="text-primary fw-bold">Liability</h6>
              <p>The system is provided Melaundry and the developers are not liable for:</p>  
            <ul>
                <li>Business losses due to misuse.</li>
                <li>Downtime or data loss.</li>
                <li>User errors or accidental deletions.</li>
           </ul>
              <p>Users are responsible for maintaining regular backups and following proper usage guidelines to protect their data.</p><br>
              
              <h6 class="text-primary fw-bold">Ending the Agreement</h6>
              <p>Either party may terminate this agreement at any time. Upon termination, access to the system will be revoked. If a user violates any terms, Melaundry reserves the right to restrict or cancel access immediately.</p><br>
   
              <h6 class="text-primary fw-bold">Changes to This Document</h6>
              <p>Melaundry may update these Terms of Service as necessary, whether due to system changes or legal requirements. Users will be notified of any major changes.</p><br>

              <h6 class="text-primary fw-bold">Governing Law</h6>
              <p>This agreement is governed by the laws of the Republic of the Philippines. Any disputes will be handled under Philippine jurisdiction.</p><br>

             <h6 class="text-primary fw-bold">No undergarments Policy</h6>
              <ul>
                <li>For hygiene and safety reasons, undergarments are not allowed in any laundry load submitted to us.</li>
                <li>Items considered undergarments include but are not limited to: bras, panties, briefs, boxers, and undershirts.</li>
                <li>Any found undergarments may be separated and returned unwashed.</li>
           </ul>

          </div>
        </div>
      </div>
    </div>
  </div>
   <!-- end of modal for terms and service -->

    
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="../js/AdminDBscript.js"></script>
  
  <script>
document.getElementById('confirmLogout').addEventListener('click', function () {
  window.location.href = 'logout.php';
});
</script>


<script>
  document.getElementById('sidebarSearch').addEventListener('input', function () {
    const filter = this.value.toLowerCase();
    const links = document.querySelectorAll('.sidebar-link');

    links.forEach(link => {
      const text = link.textContent.toLowerCase();
      if (text.includes(filter)) {
        link.parentElement.style.display = ''; // Show
      } else {
        link.parentElement.style.display = 'none'; // Hide
      }
    });
  });
</script>
 </body>
</html>




