<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Service Contract Agreement</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 0; }
    .container { max-width: 800px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h1 { text-align: center; }
    .contract-text { height: 300px; overflow-y: scroll; border: 1px solid #ccc; padding: 15px; margin-bottom: 20px; background: #fafafa; }
    .checkbox { margin-top: 20px; }
    button { margin-top: 20px; width: 100%; padding: 12px; background: #4CAF50; color: #fff; border: none; border-radius: 6px; font-size: 18px; cursor: pointer; }
    button:disabled { background: #ccc; cursor: not-allowed; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Service Contract Agreement</h1>
    <div class="contract-text">
      <h3>Terms & Conditions</h3>
      <p>
        By ordering my services, you agree to the following:
        <br><br>
        ✔ I will deliver web development services as described in the project scope.<br>
        ✔ Payment terms must be respected as agreed.<br>
        ✔ Client must provide necessary information and materials on time.<br>
        ✔ Revisions are limited to the agreed scope.<br>
        ✔ Any additional features may require extra cost.<br>
        ✔ Both parties agree to respect deadlines and communication.<br>
      </p>
    </div>

    <div class="checkbox">
      <input type="checkbox" id="agree" onclick="toggleButton()"> I have read and agree to the contract terms.
    </div>

    <form action="process_contract.php" method="POST" onsubmit="return validateForm()">
      <input type="hidden" name="agreement" id="agreement" value="no">
      <button type="submit" id="submitBtn" disabled>Agree & Continue</button>
    </form>
  </div>

  <script>
    function toggleButton() {
      const checkbox = document.getElementById("agree");
      const button = document.getElementById("submitBtn");
      const hiddenInput = document.getElementById("agreement");

      if (checkbox.checked) {
        button.disabled = false;
        hiddenInput.value = "yes";
      } else {
        button.disabled = true;
        hiddenInput.value = "no";
      }
    }

    function validateForm() {
      const hiddenInput = document.getElementById("agreement").value;
      if (hiddenInput !== "yes") {
        alert("⚠ You must agree to the contract before continuing.");
        return false;
      }
      return true;
    }
  </script>
</body>
</html>
