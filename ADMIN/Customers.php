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


$message = "";
$toastClass = "";



// Check if the form was submitted (for adding, updating, or deleting)
// 🔴 DELETE
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  if (isset($_POST["deleteCustomer"]) && $_POST["deleteCustomer"] == "true") {
      $customerID = $_POST["customerID"];

      // Start transaction
      $conn->begin_transaction();

      try {
          // 1. Delete from statustbl using subquery to find related transactionIDs
          $stmt1 = $conn->prepare("DELETE FROM statustbl WHERE transactionID IN (SELECT transactionID FROM transactiontbl WHERE customerID = ?)");
          $stmt1->bind_param("i", $customerID);
          $stmt1->execute();
          $stmt1->close();

          // 2. Delete from transactiontbl
          $stmt2 = $conn->prepare("DELETE FROM transactiontbl WHERE customerID = ?");
          $stmt2->bind_param("i", $customerID);
          $stmt2->execute();
          $stmt2->close();

          // 3. Delete from customertbl
          $stmt3 = $conn->prepare("DELETE FROM customertbl WHERE customerID = ?");
          $stmt3->bind_param("i", $customerID);
          $stmt3->execute();
          $stmt3->close();

          // Commit if all successful
          $conn->commit();
          echo "Customer and all related records deleted successfully!";
      } catch (Exception $e) {
          $conn->rollback(); // Rollback on error
          echo "Error deleting customer: " . $e->getMessage();
      }

      $conn->close();
      exit();
  }



    // 🟡 UPDATE customer
    if (isset($_POST["customerID"]) && !empty($_POST["customerID"])) {
        $id = $_POST["customerID"];
        $fullname = $_POST["fullname"];
        $contact = $_POST["contact"];
        $address = $_POST["address"];

        $stmt = $conn->prepare(
            "UPDATE customertbl SET fullname = ?, contact = ?, address = ? WHERE customerID = ?"
        );
        $stmt->bind_param("sssi", $fullname, $contact, $address, $id);

        if ($stmt->execute()) {
            header("Location: Customers.php?status=updated");
            exit();
        } else {
            echo "Error updating customer: " . $stmt->error;
        }

        $stmt->close();
    }
    // 🟢 INSERT new customer
    else {
      $fullname = $_POST["fullname"];
      $contact = $_POST["contact"];
      $address = $_POST["address"];
  
      $stmt = $conn->prepare(
          "INSERT INTO customertbl (fullname, contact, address) VALUES (?, ?, ?)"
      );
      $stmt->bind_param("sss", $fullname, $contact, $address);
  
      if ($stmt->execute()) {
          // ✅ Redirect to avoid duplicate insert on refresh
          header("Location: Customers.php?status=added");
          exit();
      } else {
          echo "Error: " . $stmt->error;
      }
  
      $stmt->close();
  }
}

// Fetch customers from the database
$sql = "SELECT * FROM customertbl";
$result = $conn->query($sql);

// Count total customers
$totalCustomersQuery = $conn->query("SELECT COUNT(*) AS total FROM customertbl");
$totalCustomers = $totalCustomersQuery->fetch_assoc()["total"];

// Count unique full names
$uniqueNamesQuery = $conn->query("SELECT COUNT(DISTINCT SUBSTRING_INDEX(fullname, ' ', 1)) AS unique_first_names FROM customertbl;");
$uniqueNames = $uniqueNamesQuery->fetch_assoc()["unique_first_names"];

// Count unique addresses
$uniqueAddressesQuery = $conn->query("SELECT COUNT(DISTINCT address) AS unique_addresses FROM customertbl");
$uniqueAddresses = $uniqueAddressesQuery->fetch_assoc()["unique_addresses"];


$conn->close();

// Close the database connection after fetching data
?> 



<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Customers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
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

      .input-group-text,
      .form-control {
        background-color: #e1e1e1;
      }

      /* logout btn css */
      #Logout {
        color: #000;
        background-color: transparent;
        border-color: transparent;
        width: fit-content;
      }

      #Logout:hover {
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
      .bold-text,
      .h1 {
        font-weight: bolder;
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

      .btn-custom:hover {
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

      .tblcus button {
        background: none;
        border-style: none;
      }

      .tblcus button:hover {
        color: #007bff;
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
              <i class="fas fa-bars"></i>
            </button>
            <div class="input-group w-50">
              <span class="input-group-text">
              </span>
            </div>
            <div class="d-flex align-items-center">
              <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#logoutModal" id="Logout">
                <i class="fa-solid fa-right-from-bracket ms-5"></i> Logout </button>
            </div>
          </div>


          <!--content area  -->
          <div class="bg-light p-1 rounded-3 d-flex justify-content-between flex-wrap row gx-2">
            <div class="col-md-3">
              <div class="card card-custom  animate__animated  animate__fadeInDown">
                <div class="card-body d-flex align-items-center">
                  <i class="fas fa-user text-primary fs-1 me-3"></i>
                  <div>
                  <h2 class="card-title fs-3"><?php echo $totalCustomers; ?></h2>
                  <p class="card-text">Total Customers</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card card-custom  animate__animated  animate__fadeInDown">
                <div class="card-body d-flex align-items-center">
                  <i class="fas fa-user text-primary fs-1 me-3"></i>
                  <div>
                  <h2 class="card-title fs-3"><?php echo $uniqueNames; ?></h2>
                  <p class="card-text">Unique Names</p>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-3">
              <div class="card card-custom  animate__animated  animate__fadeInDown">
                <div class="card-body d-flex align-items-center">
                  <i class="fas fa-user text-primary fs-1 me-3"></i>
                  <div>
                  <h2 class="card-title fs-3"><?php echo $uniqueAddresses; ?></h2>
                   <p class="card-text">Unique Addresses</p>
                  </div>
                </div>
              </div>
            </div>



            <div class="col-md-3 p-1">
              <button type="submit" class="btn btn-custom me-2 bg-primary text-white animate__animated animate__fadeInDown" data-bs-toggle="modal" data-bs-target="#modalAddCustomer">Add Customer</button>
            </div>
            <!-------------->
            <!-- Add Customer Modal -->
            <div class="modal fade" id="modalAddCustomer" tabindex="-1" aria-labelledby="modalAddCustomerLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title" id="modalAddCustomerLabel">Add Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <!-- FORM STARTS HERE with action and method -->
                  <form action="Customers.php" method="POST">
                    <div class="modal-body">
                      <div class="mb-3">
                        <label for="fullname" class="form-label text-primary">Full Name</label>
                        <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Enter full name" 
                         pattern="[A-Za-z\s]+" title="Please enter letters only" required>
                      </div>
                      <div class="mb-3">
                        <label for="contact" class="form-label text-primary">Contact Number</label>
                        <input type="text" name="contact" id="contact" class="form-control" placeholder="Enter contact number" maxlength="11" pattern="^09\d{9}$" title="Must be an 11-digit number starting with 09" required>
                      </div>
                      <div class="mb-3">
                        <label for="address" class="form-label text-primary">Address</label>
                        <textarea class="form-control" name="address" id="address" rows="2" maxlength="100" pattern="^[a-zA-Z0-9\s,.\-]+$" title="Only letters, numbers, commas, periods, hyphens, and spaces are allowed" placeholder="Enter address" required></textarea>
                      </div>
                    </div>
                    <!-- FORM ENDS HERE, button now inside form -->
                    <div class="modal-footer">
                      <button type="submit" class="btn btn-primary bg-primary">Add Customer</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
            <!----------------------------------------------------------------------------------------------------------------->


          </div>
          <div class="customer-card animate__animated animate__fadeInRight">
          <div class="tblcus" style="background-color:rgb(255, 255, 255); padding:20px; border-top:20px; margin-top:20px;">
            <table class="table table-striped table-hover">
              <thead>
                <div class="d-flex justify-content-between align-items-center mb-3 mt-0" id="searchcus-row">
                  <button aria-controls="sidebarMenu" aria-expanded="false" aria-label="Toggle navigation" class="btn btn-primary d-md-none" data-bs-target="#sidebarMenu" data-bs-toggle="collapse" type="button">
                    <i class="fas fa-bars"></i>
                  </button>
                  <div class="input-group w-50">
                    <span class="input-group-text">
                      <i class="fas fa-search"></i>
                    </span>
                    <input id="searchInput" class="form-control" placeholder="Search Data" type="text" />
                  </div>
                  <div id="sorttbl">
                    <div class="d-flex justify-content-end align-items-center mb-3">
                      <label for="sort" class="me-2">Sort by:</label>
                      <select id="sort" class="form-select w-auto" onchange="sortTable(this.value)">
                        <option value="latest">Latest</option>
                        <option value="name-asc">Name (A-Z)</option>
                        <option value="name-desc">Name (Z-A)</option>
                      </select>
                    </div>
                  </div>
                  <tr>
                    <th>Name</th>
                    <th>Contact No.</th>
                    <th>Address</th>
                    <th>Actions</th>
                  </tr>
              </thead>
              <tbody id="customerTableBody"> <?php if ($result->num_rows > 0) {
                // Loop through the result set and display customer data
                while ($row = $result->fetch_assoc()) {
                    $id = $row["customerID"];
                    $fullname = $row["fullname"];
                    $contact = $row["contact"];
                    $address = $row["address"];
                    ?> <tr>
                  <td> <?php echo $fullname; ?> </td>
                  <td> <?php echo $contact; ?> </td>
                  <td> <?php echo $address; ?> </td>
                  <td class="gap-2">


                    <!-- Delete button -->
                    <button class="btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-customer-id="<?php echo trim($id); ?>">

                      <i class="fas fa-trash"></i>
                    </button>


                    <!-- Edit button with customer data -->
                    <button>
                   <i class="fa-solid fa-pen"
                   data-bs-toggle="modal"
                   data-bs-target="#editModal"
                   id="edit"
                  data-customer-id="<?php echo htmlspecialchars($id); ?>"
                 data-fullname="<?php echo htmlspecialchars(trim($fullname)); ?>"
                data-contact="<?php echo htmlspecialchars($contact); ?>"
                data-address="<?php echo htmlspecialchars(trim($address)); ?>">
              </i>
               </button>

                  </td>
                </tr> <?php
                }
            } else {
                echo "
											<tr>
												<td colspan='5'>No customers found</td>
											</tr>";
            } ?> </tbody>
            </table>
          </div>
           </div>
          </div>


          <!-------delete info modal-->
          <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content text-center p-3">
                <div class="modal-body">
                  <p style="font-size: 18px;"> Are you sure you want to <strong>delete</strong> this data? </p>
                  <div class="d-flex justify-content-center gap-2 mt-3">
                    <button type="button" class="btn btn-primary" id="confirmDelete">Yes</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                  </div>
                </div>
              </div>
            </div>
          </div>


          <!-- modal logout -->
          <div class="modal fade" id="logoutModal" tabindex="-1" aria-labelledby="logoutModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content text-center p-3">
                <div class="modal-body">
                  <p style="font-size: 18px;"> Are you sure you want to <strong>logout</strong>
                  </p>
                  <div class="d-flex justify-content-center gap-2 mt-3">
                    <button type="button" class="btn btn-primary" id="confirmLogout">Yes</button>
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Cancel</button>
                  </div>
                </div>
              </div>
            </div>
          </div>



          <!-- Edit Customer Modal -->
          <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
              <div class="modal-content text-center p-3">
                <div class="modal-body">
                  <form method="POST" action="Customers.php" class="p-3 text-start">
                    <!-- Hidden ID Field -->
                    <input type="hidden" name="customerID" id="editCustomerId">
                    <!-- Hidden input for customer ID -->
                    <div class="mb-3">
                      <label for="editCustomerName" class="form-label text-primary">Full Name</label>
                      <input type="text" name="fullname" class="form-control" id="editCustomerName" placeholder="Enter full name" 
                      required pattern="[A-Za-z\s]+" title="Please enter letters only" required>
                  
                    </div>
                    <div class="mb-3">
                      <label for="editCustomerContact" class="form-label text-primary">Contact Number</label>
                      <input type="text" name="contact" class="form-control" id="editCustomerContact" placeholder="Enter contact number" maxlength="11" pattern="[0-9]{11}" required>
                    </div>
                    <div class="mb-3">
                      <label for="editCustomerAddress" class="form-label text-primary">Address</label>
                      <textarea class="form-control" name="address" id="editCustomerAddress" rows="2" placeholder="Enter address" required></textarea>
                    </div>
                    <div class="text-end">
                      <button type="submit" class="btn btn-primary">Update Customer</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>



          <!-- end modal logout -->
          <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
          <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
          <script src="../js/AdminBscript.js"></script>
          <script src="../js/customerEdit.js"></script>
          <script src="../js/customerDelete.js"></script>
          <script src="../js/customerSort.js"></script>

  <script>
document.getElementById('confirmLogout').addEventListener('click', function () {
  window.location.href = 'logout.php';
});
</script>

  </body>
</html>