<!-- order.html -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Order My Service</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(to right, #ece9e6, #ffffff);
      margin: 0;
      padding: 0;
    }
    .order-container {
      max-width: 600px;
      margin: 50px auto;
      background: #f9f9f9;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
    h1 {
      text-align: center;
      color: #333;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    button {
      margin-top: 20px;
      width: 100%;
      padding: 12px;
      background: #4CAF50;
      color: #fff;
      border: none;
      border-radius: 6px;
      font-size: 18px;
      cursor: pointer;
      transition: background 0.3s ease;
    }
    button:hover {
      background: #45a049;
    }
    .success {
      color: green;
      font-weight: bold;
      text-align: center;
    }
    .error {
      color: red;
      font-weight: bold;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="order-container">
    <h1>Order My Service</h1>
    <form id="orderForm" action="process_order.php" method="POST">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required>

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>
      <label for="service">Select Service</label>
      <select id="service" name="service" required>
        <option value="">-- Choose a Service --</option>
        <option value="web_dev">Web Development</option>
        <option value="uiux">UI/UX Design</option>
        <option value="dashboard">Dashboard & Order Systems</option>
        <option value="media">Media Integration</option>
      </select>

      <label for="details">Project Details</label>
      <textarea id="details" name="details" rows="5" required></textarea>

      <button type="submit">Submit Order</button>
    </form>
    <div id="message"></div>
  </div>

  <script>
    // JavaScript validation
    document.getElementById("orderForm").addEventListener("submit", function(event) {
      let name = document.getElementById("name").value.trim();
      let email = document.getElementById("email").value.trim();
      let service = document.getElementById("service").value;
      let details = document.getElementById("details").value.trim();
      let messageBox = document.getElementById("message");

      if (!name || !email || !service || !details) {
        event.preventDefault();
        messageBox.innerHTML = "<p class='error'>⚠ Please fill in all fields.</p>";
      } else {
        messageBox.innerHTML = "<p class='success'>✅ Your order is being processed...</p>";
      }
    });
  </script>
</body>
</html>
