<?php
session_start();
include "../database/dbconnect.php";

if(!isset($_SESSION['username'])){
    header("Location: ../ADMIN/404.php");
  }
  
  if(isset($_POST['confirmLogout'])){
    session_unset(); //end variable session
    session_destroy(); //end session
    header("Location: ../ADMIN/MelaundryLogin.php");
  }


// Fetch the latest transaction details
$sql = "SELECT c.fullname, c.contact, c.address, t.transactionDate, t.soapVar, t.soapUsage, t.load, t.servicesAvail, t.amount, t.mop, s.laundryStat
        FROM customertbl c
        JOIN transactiontbl t ON c.customerID = t.customerID
        JOIN statustbl s ON t.transactionID = s.transactionID
        ORDER BY t.transactionID DESC
        LIMIT 1";

$result = $conn->query($sql);
$data = $result->fetch_assoc();

$action = isset($_GET['action']) ? $_GET['action'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            background: #fff;
        }

        /* Printable area only */
        @media print {
            body * {
                visibility: hidden;
            }
            #receipt, #receipt * {
                visibility: visible;
            }
            #receipt {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
            .no-print {
                display: none !important;
            }
        }

        .receipt-box {
            border: 1px dashed #000;
            padding: 15px;
            margin: 30px auto;
            width: 280px;
        }

        h4 {
            font-size: 16px;
            text-align: center;
            margin-bottom: 10px;
        }

        p {
            margin: 2px 0;
        }

        hr {
            border-top: 1px dashed #000;
            margin: 6px 0;
        }

        .text-center {
            text-align: center;
        }

        .btn {
            font-size: 12px;
            padding: 5px 10px;
        }
    </style>
</head>
<body>

<div id="receipt" class="receipt-box">
    <h4>Melaundry Receipt</h4>
    <p><strong>Customer:</strong> <?= $data['fullname'] ?></p>
    <p><strong>Contact:</strong> <?= $data['contact'] ?></p>
    <p><strong>Address:</strong> <?= $data['address'] ?></p>
    <hr>
    <p><strong>Date:</strong> <?= $data['transactionDate'] ?></p>
    <p><strong>Service:</strong> <?= $data['servicesAvail'] ?></p>
    <p><strong>Soap:</strong> <?= $data['soapVar'] ?> (x<?= $data['soapUsage'] ?>)</p>
    <p><strong>Weight:</strong> <?= $data['load'] ?> kg</p>
    <p><strong>Amount:</strong> ₱<?= $data['amount'] ?></p>
    <p><strong>Payment:</strong> <?= $data['mop'] ?></p>
    <p><strong>Status:</strong> <?= $data['laundryStat'] ?></p>
    <hr>
    <p class="text-center">Thank you!</p>
</div>

<div class="text-center mt-3 no-print">
    <?php if ($action == 'print'): ?>
        <button onclick="window.print()" class="btn btn-primary me-2">Print Receipt</button>
    <?php elseif ($action == 'pdf'): ?>
        <button onclick="downloadPDF()" class="btn btn-success">Save as PDF</button>
    <?php else: ?>
        <button onclick="window.print()" class="btn btn-primary me-2">Print Receipt</button>
        <button onclick="downloadPDF()" class="btn btn-success">Save as PDF</button>
    <?php endif; ?>
</div>

<div class="text-center mt-3">
    <button onclick="window.location.href='empTransactions.php';" class="btn btn-warning me-1">Back to Transactions</button>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function downloadPDF() {
    const element = document.getElementById('receipt');
    const opt = {
        margin: 0.2,
        filename: 'melaundry_receipt.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: [3.4, 4.5], orientation: 'portrait' }
    };
    html2pdf().from(element).set(opt).save();
}
</script>

</body>
</html>