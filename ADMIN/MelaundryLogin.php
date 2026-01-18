<?php
session_start();
include "../database/dbconnect.php";

$message = ""; // This will hold the error message.

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    $stmt = $conn->prepare("SELECT userID, username, password_hash, usertype FROM admintbl WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $data = $result->fetch_assoc();
        if (password_verify($password, $data['password_hash'])) {
            $_SESSION["user_id"] = $data["userID"];
            $_SESSION["username"] = $data["username"];
            $_SESSION["usertype"] = $data["usertype"];

            // Redirect based on usertype
            if ($data["usertype"] === "admin") {
                header("Location: ../ADMIN/adminDB.php");
            } elseif ($data["usertype"] === "employee") {
                header("Location: ../EMP/empDB.php");
            } else {
                $message = "Unknown user type.";
            }
            exit();
        } else {
            $message = "Incorrect password";
        }
    } else {
        $message = "Username not found";
    }

    $stmt->close();
    $conn->close();
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
	<title>Melaundry Login Page</title>
	<style>

.nav-item,.dropdown{
    color: #6ac5ef;
}

.dropdown-item:hover{
    background-color: #6ac5ef !important;
    
}

html, body {
    height: 100%;
    margin: 0;
    padding: 0;
    background: linear-gradient(135deg, #306bed, #aac8e6, #306bed);
    background-repeat: no-repeat;
    background-size: cover;
    font-family: 'Roboto', sans-serif;

}

.logo-image {
  margin-top: 3%;
  width:40%;
  height: auto;
}

#main-col {
    background-image: url('../images/bubblebg.png');
    background-size: cover;
    background-color: white;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    min-height: 550px;
	  width: 70%;
	  background-position: center;
}

.left-panel{
    padding: 20px 60px;
	margin-top:20px;
    
} 

.right-panel {
    padding: 30xp 100px;
	margin-top:50px;
    
    
}

.welcome-section {
    color: white;
    padding: 0 80px;
   
}


 .login-header{
    font-size: 50px;
    
    font-weight: bolder;
}

 p{
    font-size: smaller;
    font-weight: lighter;
    font-family: 'Roboto', sans-serif;
}




.login-form{
    padding: 0 20px;
    background: transparent;
    border: transparent;
}

.input-group, .input-group-text {
    background-color: lightgray;
    border-radius: 5px;
    min-height: 50px;
    min-width: 40px;
}

.custom-icon {
    font-size: 22px;
    vertical-align: middle;
}


#togglePassword{
    border-color: transparent !important;
}



.btn, .btn-primary{
    height: 50px;
    border-color: #aac8e6 !important;
    font-size: larger;
    font-weight: bolder;
}

.btn:hover, .btn-primary:hover{
    background-color: #aac8e6 !important;
}



@media (max-width: 768px) {
    .left-panel, .right-panel {
        text-align: center;
    }
}


.divider {
  display: flex;
  align-items: center;
  text-align: center;
  margin: 20px 0;
}

.divider::before,
.divider::after {
  content: "";
  flex: 1;
  border-top: 2px solid #000;
}

.divider:not(:empty)::before {
  margin-right: .75em;
}

.divider:not(:empty)::after {
  margin-left: .75em;
}

	</style>

</head>
	<body>
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col d-flex justify-content-between">
                <li class="nav-item dropdown" style="list-style-type: none;">
                  <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fa-solid fa-bars custom-icon"></i>
                  </a>
                  <ul class="dropdown-menu" style="border-color: #6ac5ef;">
                    <li>
                      <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalEthics">Code of Ethics</a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#" data-bs-toggle="modal" data-bs-target="#modalTermsOfService">Terms of Service</a>
                    </li>            
                  </ul>
                </li>
              </div>
              
        </div>
          <div class="row justify-content-center">
            <img src="../images/1.svg" alt="logo" class="logo-image">
        </div>
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8" id="main-col">
                <div class="row">
                    <!-- Right Panel (Text) -->
                    <div class="col-12 col-md-6 right-panel">
        
                        
                    </div>
                    <!-- Left Panel (Form) -->
                    <div class="col-12 col-md-6 left-panel ">
                        <form class="login-form" action="MelaundryLogin.php" method="POST">
						<div class="header">
                             <h2 class="login-header">Log in
                                
                             </h2>
							 <p class="sub-header">Fresh Clothes, Fresh Start</p>
                        </div>

                          <!-- Display Error Message -->
        <?php if ($message): ?>
            <div class="alert alert-danger" role="alert">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>
                        
                            <div class="mb-3 ">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-user custom-icon"></i></span>
                                    <input type="text" name="username" id="username" class="form-control login-form" placeholder="Enter Username" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fa-solid fa-lock custom-icon"></i></span>
                                    <input type="password" name="password" id="password" class="form-control login-form" placeholder="Enter Password" required>
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword" 
togglePassword
onclick="togglePasswordVisibilityCP()">Show</button>
                                </div>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <div class="form-check mb-3 text-start">
                                <input class="form-check-input" type="checkbox" id="Remember">
                                <label class="form-check-label" for="terms">Remember me</label></div>
								<a href="sendcode.php" class="text-decoration-none" id="forgotpass">Forgot Password?</a></div>

                            <button type="submit" class="btn btn-primary w-100">Log in</button>
                            <div class="divider">
                                <span>and</span>
                              </div>
                              <p class="text-center mt-2" style="font-size: smaller;">
                                Agree to the
                                <a href="#"  class="text-primary text-decoration-none"  data-bs-toggle="modal"  data-bs-target="#modalTermsPrivacy">
                                Terms and Condition & Data Privacy </a></p>  
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- modal contents -->

    <!-- Code of Ethics Modal -->
<div class="modal fade" id="modalEthics" tabindex="-1" aria-labelledby="modalEthicsLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-primary" id="modalEthicsLabel">Code of Ethics</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body px-3">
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
  
  <!-- Terms of service Modal -->
  <div class="modal fade" id="modalTermsOfService" tabindex="-1" aria-labelledby="modalTermsOfServiceLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-primary" id="modalTermsOfServiceLabel">Terms of Service</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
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
  <!-- terms of service modal end -->
  

  <!-- Terms and Conditions & privacy Modal -->
<div class="modal fade" id="modalTermsPrivacy" tabindex="-1" aria-labelledby="modalTermsPrivacyLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title text-primary" id="modalTermsPrivacyLabel">Terms and Condition & Data Privacy</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body px-3">
        <div class="container-fluid">

        <!-- Terms and Conditions -->
       
            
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
    
            <!-- Data Privacy -->
            <h5 class="text-primary">Data Privacy</h5>
    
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
            <strong class="text-primary">2. Use and Processing of Data</strong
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
            
            <!-- Checkbox Agreement -->
    <div class="form-check mt-4 px-3">
      <input class="form-check-input" type="checkbox" value="" id="agreeTerms">
      <label class="form-check-label text-primary fw-bold" for="agreeTerms">
        I have read and agree to the Terms and Conditions and Data Privacy Policy.
      </label>
    </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- end of terms and conditions and data privacy modal -->

<!-- end of modal contents  -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
  function togglePasswordVisibilityCP() {
    var passwordField = document.getElementById("password");
    if(passwordField.type === "password") {
      passwordField.type = "text";
    }else {
      passwordField.type = "password";
    }
  }

</script>
</body>
</html>