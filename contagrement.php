<?php
// contractor-agreement.php
// Simple dynamic contractor agreement template

// Example: capture form data (POST) to fill agreement
$company = $_POST['company'] ?? "Your Company Name";
$contractor = $_POST['contractor'] ?? "Contractor Name";
$date = $_POST['date'] ?? date("Y-m-d");
$services = $_POST['services'] ?? "Describe services here";
$payment = $_POST['payment'] ?? "Payment terms here";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contractor Agreement</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background: #f9f9f9;
      color: #333;
    }
    h1 {
      text-align: center;
      color: #2c3e50;
    }
    .agreement {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      line-height: 1.6;
    }
    .signature {
      margin-top: 40px;
      display: flex;
      justify-content: space-between;
    }
    .signature div {
      width: 45%;
      border-top: 1px solid #000;
      text-align: center;
      padding-top: 10px;
    }
    .highlight {
      background: #ecf0f1;
      padding: 5px;
      border-radius: 4px;
    }
  </style>
</head>
<body>
  <h1>Contractor Agreement</h1>
  <div class="agreement">
    <p>This Contractor Agreement (“Agreement”) is made on <span class="highlight"><?= $date ?></span> between:</p>
    <p><strong><?= $company ?></strong> (“Company”) and <strong><?= $contractor ?></strong> (“Contractor”).</p>

    <h2>1. Scope of Work</h2>
    <p><?= $services ?></p>

    <h2>2. Payment</h2>
    <p><?= $payment ?></p>

    <h2>3. Independent Contractor Status</h2>
    <p>Contractor is not an employee of the Company and is responsible for their own taxes, insurance, and compliance with applicable laws.</p>

    <h2>4. Confidentiality</h2>
    <p>Contractor agrees not to disclose or use any confidential information belonging to the Company.</p>

    <h2>5. Intellectual Property</h2>
    <p>Any work product created under this Agreement shall be the property of the Company unless otherwise agreed.</p>

    <h2>6. Governing Law</h2>
    <p>This Agreement shall be governed by the laws of [Jurisdiction].</p>

    <div class="signature">
      <div><?= $company ?><br>Authorized Representative</div>
      <div><?= $contractor ?><br>Contractor</div>
    </div>
  </div>

  <script>
    // Example: alert when agreement is loaded
    window.onload = function() {
      alert("Contractor Agreement loaded successfully!");
    };
  </script>
</body>
</html>
