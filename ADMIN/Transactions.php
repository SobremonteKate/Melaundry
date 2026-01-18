<?php
session_start();
include "../database/dbconnect.php";

if(!isset($_SESSION['username'])){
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

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submitDB'])) {
  // Get input data safely
  $fullname = $_POST['fullname'];
  $contact = $_POST['contact'];
  $address = $_POST['address'];
  $amount = $_POST['amount'];
  $mop = $_POST['mop'];
  $transactionDate = $_POST['transactionDate'];
  $soapVar = $_POST['soapVar'];
  $soapUsage = $_POST['soapUsage'];
  $load = $_POST['load'];
  $servicesAvail = $_POST['servicesAvail'];
  $laundryStat = $_POST['laundryStat'];

  // Step 1: Insert into customertbl
  $stmt1 = $conn->prepare("INSERT INTO customertbl (fullname, contact, address) VALUES (?, ?, ?)");
  $stmt1->bind_param("sss", $fullname, $contact, $address);
  if ($stmt1->execute()) {
      $customerID = $conn->insert_id;

      // Step 2: Insert into transactiontbl
      $stmt2 = $conn->prepare("INSERT INTO transactiontbl (customerID, transactionDate, soapVar, soapUsage, `load`, servicesAvail, amount, mop) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
      $stmt2->bind_param("isssisss", $customerID, $transactionDate, $soapVar, $soapUsage, $load, $servicesAvail, $amount, $mop);
      if ($stmt2->execute()) {
          $transactionID = $conn->insert_id;

          // Step 3: Insert into statustbl
          $paymentStat = "Pending Payment";
          $stmt3 = $conn->prepare("INSERT INTO statustbl (transactionID, laundryStat, paymentStat) VALUES (?, ?, ?)");
          $stmt3->bind_param("iss", $transactionID, $laundryStat, $paymentStat);
          if ($stmt3->execute()) {
              $message = "Transaction added successfully!";
          } else {
              echo "Error inserting into statustbl: " . $stmt3->error;
          }
          $stmt3->close();
      } else {
          echo "Error inserting into transactiontbl: " . $stmt2->error;
      }
      $stmt2->close();
  } else {
      echo "Error inserting into customertbl: " . $stmt1->error;
  }
  $stmt1->close();
  $conn->close();
}
?>


<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
  <title>Transactions</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <style>
       
    /* nav and search bar css */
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
       display: flex;
       flex-direction: column;
       align-items: center;
       justify-content: center;
       max-width: 100%;
       padding: 20px;
   }
    #myChart {
      max-width: 250px;
      max-height: 250px;
   }


    /*-----------------*/
    .box {
        background-color: #f8f9fa;
        border: 1px solid #ccc;
        height: 275px;
        /* display: flex; */
        /* justify-content: center;
        align-items: center; */
        font-weight: bold;
       
        }

        .box button {
        
        color: white; 
        border-radius: 5px;
        font-size: 15px;
        }
    
        .custom-btn:hover {
        background-color: #0056b3;
        }

		.transForm{
			margin: 10px;
		}


		.newCus, .newCus1{
			padding: 30px;
		}


    .newCus1 button{
      background-color: #007bff;
    }

		#input1,
		#input2,
		#input3{
				font-weight: 200;
				width: 465px;
				height: 35px;
				margin-left: 30px;
				
		}

		#input4,
		#input5,
		#input6,
		#input7
		{
				font-weight: 200;
				width: 175px;
				height: 35px;
				margin-left: -5px;
		}

		.newCus label{
				font-size: 15px;
				font-weight: 200;
				margin-left: 31px;
		}

		.newCus1 label{
				font-size: 15px;
				font-weight: 200;
				margin-left: 10px;
		}

    .newCus button:hover{
      color: #000;
    }

		.btn-custom {
            background-color: #007bff;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
  transition: color 0.3s ease;
    }

    .btn-custom:hover {
      color: #000; /* text turns black on hover */
    }

      

    .quantity-container {
      display: flex;
      align-items: center;
      gap: 8px;
      padding-left: 20px;
    }
    .quantity-input {
      width: 50px;
      text-align: center;
      /* margin-top: 5px; */
    }
    .quantity-btn {
      /* padding: 5px 10px; */
      font-size: 18px;
      cursor: pointer;
      /* margin-top: 18px; */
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
      <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#logoutModal" id="Logout">
        <i class="fa-solid fa-right-from-bracket ms-5"></i> Logout</button> 
      </div>
     </div>

   <!--content area  -->
   <main class="main-content p-1">
  <h3 class="mb-3">New Transaction</h3>
  <?php if ($message): ?>
    <div class="alert alert-success" role="alert">
        <?php echo $message; ?>
    </div>
  <?php endif; ?>

  <div class="transaction-card">
    <form class="newCus" action="Transactions.php" method="POST" enctype="multipart/form-data">
      <div class="container-fluid">
        <div class="row">
          <!-- Customer Information -->
          <div class="col-md-6 mb-3 transaction-card animate__animated animate__fadeInDown ">
            <div class="box h-100 p-3" style="border-top-left-radius: 10px;">
              <h5><b>Customer Information</b></h5>
              <div class="mb-3">
                <label for="fullname" class="form-label-sm">Customer Name</label>
                <input type="text" class="form-control" id="fullname" name="fullname" pattern="[A-Za-z\s]+" title="Please enter letters only" required>
              </div>
              <div class="mb-3">
                <label for="contact" class="form-label-sm">Contact Number</label>
                <input type="text" name="contact" id="contact" class="form-control" maxlength="11" pattern="^09\d{9}$" title="Must be an 11-digit number starting with 09" required>
              </div>
              <div>
                <label for="address" class="form-label-sm">Address</label>
                <input type="text" class="form-control" id="address" name="address" required>
              </div>
            </div>
          </div>

          <!-- Payment -->
          <div class="col-md-6 mb-3 transaction-card animate__animated animate__fadeInDown ">
            <div class="box h-100 p-3" style="border-top-right-radius: 10px;">
              <h5><b>Payment</b></h5>
              <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                <label for="amount" class="form-label mb-1">Payment Amount (₱)</label>
                <a href="#" class="text-primary text-decoration-none ms-auto" data-bs-toggle="modal" data-bs-target="#modalPricingGuide">
                  Pricing Guide
                </a>
              </div>
              <input type="text" class="form-control form-control-sm mb-2" id="amount" name="amount">

              <label for="mop" class="form-label mb-1">Mode of Payment</label>
              <select class="form-select form-select-sm mb-2" id="mop" name="mop" required>
                <option value="" disabled selected>Choose an option</option>
                <option value="Cash">Cash</option>
                <option value="Gcash">Gcash</option>
              </select>

              <div class="d-flex flex-column flex-md-row gap-2 mt-3 justify-content-center">
                <button type="submit" name="submitDB" class="btn btn-warning">Save to Database</button>
                <button onclick="window.location.href='receipt.php?action=print'" class="btn btn-primary">Print Receipt</button>
                <button onclick="window.location.href='receipt.php?action=pdf'" class="btn btn-success">Save as PDF</button>
              </div>
            </div>
          </div>

          <!-- Laundry Status -->
          <div class="col-md-6 mb-3 tansaction-card animate__animated animate__fadeInUp">
            <div class="box h-100 p-3" style="border-bottom-left-radius: 10px;">
              <h5><b>Laundry Status</b></h5>
              <div class="row g-2">
                <div class="col-md-4">
                  <label for="transactionDate" class="form-label">Date</label>
                  <input type="date" class="form-control form-control-sm mb-2" id="transactionDate" name="transactionDate" required>

                  <label for="soapUsage" class="form-label">Soap Usage</label>
                  <input class="form-control w-100" type="number" id="soapUsage" name="soapUsage" min="0" max="10" required>
                </div>

                <div class="col-md-4">
                  <label for="laundryStat" class="form-label">Laundry Status</label>
                  <select class="form-select form-select-sm mb-2" id="laundryStat" name="laundryStat" required>
                    <option selected disabled></option>
                    <option value="Completed">Completed</option>
                    <option value="Pending">Pending</option>
                  </select>

                  <label for="load" class="form-label">Load (8 kg per load)</label>
                  <input type="number" class="form-control" id="load" name="load" min="1" max="8" required>
                </div>

                <div class="col-md-4">
                  <label for="soapVar" class="form-label">Soap Variant</label>
                  <select class="form-select form-select-sm mb-2" id="soapVar" name="soapVar" required>
                    <option selected disabled></option>
                    <option value="Detergent Powder and fabcon">Detergent Powder and fabcon</option>
                    <option value="Detergent Powder only">Detergent Powder only</option>
                    <option value="Fabcon only">Fabcon only</option>
                    <option value="Self Provided">Self Provided</option>
                  </select>

                  <label for="servicesAvail" class="form-label">Service Availed</label>
                  <select class="form-select form-select-sm" id="servicesAvail" name="servicesAvail" required>
                    <option selected disabled></option>
                    <option value="Wash and Dry with Fold">Wash and Dry with Fold</option>
                    <option value="Wash and Dry">Wash and Dry</option>
                    <option value="Wash and Dry with Customer-provided Detergent">Wash and Dry with Customer-provided Detergent</option>
                    <option value="Dry Only">Dry Only</option>
                    <option value="Wash Only with Customer-provided Detergent">Wash Only with Customer-provided Detergent</option>
                  </select>
                </div>
              </div>
            </div>
          </div>

          <!-- Empty Box Placeholder -->
          <div class="col-md-6 mb-3 tansaction-card animate__animated animate__fadeInUp">
            <div class="box h-100" style="border-bottom-right-radius: 10px;"></div>
          </div>
        </div>
      </div>
    </form>
  </div>
</main>


<!-- pricing guide modal -->
 <div class="modal fade" id="modalPricingGuide" tabindex="-1" aria-labelledby="modalPricingGuideLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h5 class="modal-title fw-bold" id="modalPricingGuideLabel">Pricing Guide</h5>
                                  <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  <!-- Modal body content goes here -->
                                  <h5 class="text-primary fw-bold">8 kilos max per load</h5>
                                  <h5 class="text-primary fw-bold">1 comforter = 1 load</h5>
                                  <br>
                                  <h3 class="fw-bold">Service</h3>
                                  <ul>
                                    <li>&#8369;200: Wash and Dry + Detergent Powder and Fabcon + Fold</li>
                                    <li>&#8369;180: Wash & Dry + Detergent Powder and Fabcon</li>
                                    <li>&#8369;140: Wash & Dry + Laundry Detergent are Provided by the Customer</li>
                                    <li>&#8369;100: Dry Only</li>
                                    <li>&#8369;70: Wash Only + Detergent are Provided by the Customer</li>
                                    <!-- Add more details as needed -->
                                  </ul>
                                  <br>
                                  <h3 class="fw-bold">Soap</h3>
                                  <ul class="text-danger">
                                    <li>&#8369;16: Detergent Powder</li>
                                    <li>&#8369;8: Fabcon</li>
                                  </ul>
                                </div>
                                <div class="modal-footer">
                                  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                </div>
                              </div>
                            </div>
                          </div>

<!-- end of procing guide modal -->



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

      <script>
        function updateQuantity(change) {
          const input = document.getElementById('qtyInput');
          let current = parseInt(input.value, 10);
          const min = parseInt(input.min, 10) || 1;
          if (isNaN(current)) current = min;
          const newValue = Math.max(min, current + change);
          input.value = newValue;
        }
      </script>

      <script>
        function updateQuantity1(change) {
          const input = document.getElementById('qtyInput1');
          let current = parseInt(input.value, 10);
          const min = parseInt(input.min, 10) || 1;
          const max = parseInt(input.max, 10) || 8; // max limit is 8

          if (isNaN(current)) current = min;

          let newValue = current + change;
          newValue = Math.max(min, Math.min(max, newValue)); // clamps between min and max

          input.value = newValue;
        }
      </script>

<script>

  document.getElementById('confirmLogout').addEventListener('click', function () {
    window.location.href = 'logout.php';
  });
</script>




  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="../js/AdminDBscript.js"></script>
  <script src="../js/calculator.js"></script>



 </body>
</html>




