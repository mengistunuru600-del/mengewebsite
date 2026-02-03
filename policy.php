<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Order Services Policy</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 0; }
    .container { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h1 { text-align: center; color: #333; }
    h2 { margin-top: 25px; color: #4CAF50; }
    p, li { line-height: 1.7; color: #555; }
    ul { margin-left: 20px; }
    .checkbox { margin-top: 20px; }
    button { margin-top: 20px; width: 100%; padding: 12px; background: #4CAF50; color: #fff; border: none; border-radius: 6px; font-size: 18px; cursor: pointer; }
    button:disabled { background: #ccc; cursor: not-allowed; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Order Services Policy</h1>
    <p>Before placing an order, please read and agree to the following policies:</p>

    <h2>📜 Terms & Conditions</h2>
    <ul>
      <li>All services must be prepaid unless otherwise agreed.</li>
      <li>Clients must provide accurate project details and requirements.</li>
      <li>Revisions are limited to the agreed scope of work.</li>
      <li>Additional features may require extra cost.</li>
      <li>Delivery timelines depend on project complexity and client cooperation.</li>
      <li>Refunds are only available if work has not started.</li>
      <li>Both parties agree to maintain clear communication.</li>
    </ul>

    <div class="checkbox">
      <input type="checkbox" id="agree" onclick="toggleButton()"> I have read and agree to the policy.
    </div>

    <form action="order.php" method="POST" onsubmit="return validateForm()">
      <input type="hidden" name="policy_agreement" id="policy_agreement" value="no">
      <button type="submit" id="submitBtn" disabled>Proceed to Order Services</button>
    </form>
  </div>

  <script>
    function toggleButton() {
      const checkbox = document.getElementById("agree");
      const button = document.getElementById("submitBtn");
      const hiddenInput = document.getElementById("policy_agreement");

      if (checkbox.checked) {
        button.disabled = false;
        hiddenInput.value = "yes";
      } else {
        button.disabled = true;
        hiddenInput.value = "no";
      }
    }

    function validateForm() {
      const hiddenInput = document.getElementById("policy_agreement").value;
      if (hiddenInput !== "yes") {
        alert("⚠ You must agree to the policy before continuing.");
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
