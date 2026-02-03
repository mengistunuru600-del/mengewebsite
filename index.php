 <html lang="en"> <head> <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Personal Website</title> 
  <link rel="stylesheet" href="style.css"> </head>
<body>
  <header>
    <h1 class="gt">Hello, Yeu well come </h1>
    <p>Passionate Web Developer & Creative Thinker</p>
  </header>

  <nav>
 
  <!-- Dropdown Example -->
  <div class="dropdown">
    <button class="dropbtn">order service  ▼</button>
    <div class="dropdown-content">
      <a href="contract.php">contract agreement</a>
      <!-- <a href="#contact">Contact</a> -->
    </div>
  </div>
    <div class="dropdown">
    <button class="dropbtn">view order ▼</button>
    <div class="dropdown-content">
      <a href="view_response.php">view response</a>
      <!-- <a href="#skills">Skills</a> -->
      <!-- <a href="#projects">Projects</a> -->
      <!-- <a href="#contact">Contact</a> -->
    </div>
  </div>
    <a href="about.php">About Me</a>
    <a href="#skills">Skills</a>
    <a href="#projects">Projects</a>
  <div class="dropdown">
    <button class="dropbtn">Contact Me ▼</button>
    <div class="dropdown-content">
      <a href="tel:+2510917516532">📞 Contact me by Phone</a>
      <a href="mailto:mengistunuru600@gmai.com">📧 Contact me by Email</a>
      <a href="https://wa.me/251917516532">💬 Contact me by WhatsApp</a>
      <a href="sms:+251917516532">✉️ Contact me by Text</a>
      <a href="https://maps.google.com/?q=Addis+Ababa">📍 Location</a>
    </div>
  </div>
  </li>
    <div class="dropdown">
    <a href="login.php"class="dropbtn">login</a>
    </div>

  </nav>

  <section id="Policy">
    <p>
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

    <form action="request_form.php" method="POST" onsubmit="return validateForm()">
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

    </p>
  </section>

  <section id="skills">
    <h2>Skills</h2>
    <ul>
     <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My YouTube Tutorials</title>
  <style>
    body { font-family: Arial, sans-serif; background: #f4f4f9; }
    .video-container {
      max-width: 800px;
      margin: 30px auto;
      background: #fff;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    iframe {
      width: 100%;
      height: 450px;
      border: none;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="video-container">
    <h1>My Programming Tutorials</h1>
    <!-- Example YouTube embed -->
    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" 
            title="YouTube video player" 
            allowfullscreen>
    </iframe>
  </div>
  
</body>
</html>


    </ul>
  </section>

  <section id="projects">
    <h2>Projects</h2>
    <p>Here are some things I've built recently:</p>
    <ul>
      <li>Personal Dashboard with role-based access control</li>
      <li>Order management system with admin login</li>
      <li>Interactive portfolio site with media integration</li>
    </ul>
  </section>
<?php
$conn = new mysqli("localhost", "root", "", "contracts_db");

// Fetch all uploaded proposals
$sql = "SELECT * FROM project_proposals ORDER BY uploaded_at DESC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin - Project Proposals</title>
  <style>
    body { font-family: Arial; margin: 40px; background: #f9f9f9; }
    h1 { text-align: center; color: #2c3e50; }
    table { width: 100%; border-collapse: collapse; background: #fff; margin-top: 20px; }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    th { background: #2c3e50; color: #fff; }
    tr:nth-child(even) { background: #f2f2f2; }
    a.download-btn {
      background: #2980b9; color: #fff; padding: 6px 12px;
      text-decoration: none; border-radius: 4px;
    }
    a.download-btn:hover { background: #3498db; }
  </style>
</head>
<body>
  <h1>Uploaded Project Proposals</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>User ID</th>
      <th>Filename</th>
      <th>Uploaded At</th>
      <th>Action</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['user_id'] ?></td>
          <td><?= $row['filename'] ?></td>
          <td><?= $row['uploaded_at'] ?></td>
          <td>
            <a class="download-btn" href="<?= $row['filepath'] ?>" target="_blank">View/Download</a>
          </td>
        </tr>
      <?php endwhile; ?>
    <?php else: ?>
      <tr><td colspan="5">No proposals uploaded yet.</td></tr>
    <?php endif; ?>
  </table>

  <script>
    // Example: alert admin if there are pending proposals
    document.addEventListener("DOMContentLoaded", function() {
      const rows = document.querySelectorAll("table tr");
      if (rows.length > 1) {
        alert("Admin Notice: New project proposals are available for review.");
      }
    });
  </script>
</body>
</html>

  <section id="contact">
    <h2>Contact</h2>
    <p>Email: <a href="mailto:mengistu@example.com">mengistu@example.com</a></p>
    <p>GitHub: <a href="https://github.com/yourusername" target="_blank">github.com/yourusername</a></p>
  </section>

  <footer>
    <p>&copy; 2026 Mengistu. All rights reserved.</p>
  </footer>
</body>
</html>
