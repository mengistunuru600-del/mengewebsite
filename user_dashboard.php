<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
   <style>
      body {
      font-family: Arial, sans-serif;
      margin: 0;
      background: #f4f4f9;
      color: #333;
    }
    header {
      background: #4a90e2;
      color: white;
      padding: 20px;
      text-align: center;
    }
    nav {
      background: #333;
      padding: 10px;
      text-align: center;
    }
    nav a {
      color: white;
      margin: 0 15px;
      text-decoration: none;
    }
    section {
      padding: 40px;
      max-width: 800px;
      margin: auto;
    }
    footer {
      background: #333;
      color: white;
      text-align: center;
      padding: 15px;
      margin-top: 40px;
    }
      .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropbtn {
      background-color: #4a90e2;
      color: white;
      padding: 12px 20px;
      font-size: 16px;
      border: none;
      cursor: pointer;
      border-radius: 5px;
      transition: background 0.3s ease;
    }

    .dropbtn:hover {
      background-color: #357ABD; /* hover effect */
    }

    .dropdown-content {
      display: none;
      position: absolute;
      background-color: #fff;
      min-width: 160px;
      box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
      border-radius: 5px;
      z-index: 1;
    }

    .dropdown-content a {
      color: #333;
      padding: 12px 16px;
      text-decoration: none;
      display: block;
      transition: background 0.3s ease;
    }

    .dropdown-content a:hover {
      background-color: #f1f1f1;
    }

    .dropdown:hover .dropdown-content {
      display: block;
    }

    /* Hover button (standalone) */
    .hover-btn {
      background-color: #28a745;
      color: white;
      padding: 12px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      transition: transform 0.3s ease, background 0.3s ease;
    }

    .hover-btn:hover {
      background-color: #218838;
      transform: scale(1.1); /* zoom effect */
    }
    .gt{
        background-color: #f1f1f1;
        width: 50%;
        float:center;
        margin-left: auto;
        margin-right: auto;
        text-shadow: #357ABD;
        color: black;
    }
    h1{
      text-align: center;
    }
  p{
    text-align: center;
  }
    </style>
</head>
<body>
  <?php
session_start();
if ($_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
?>
<h1 >User Dashboard</h1>
<p>Welcome <?php echo $_SESSION['username']; ?>!</p>

 <nav>
<div class="dropdown">
    <button class="dropbtn">manage own account  ▼</button>
    <div class="dropdown-content">
<a href="changepass.php?id=<?php echo $_SESSION['user_id']; ?>">Change Password</a>
    
    </div>
  </div>

  <div class="dropdown">
    <button class="dropbtn">manage request  ▼</button>
    <div class="dropdown-content">
    <a href="view_response.php">view respones</a>
    </div>
</div>

      <div class="dropdown">
    <button class="dropbtn">manage contract  ▼</button>
    <div class="dropdown-content">
    <a href="view_response.php">view respones</a>
     <a href="contractor_agreement_view_user.php">file payment form</a>
    </div>

  </div>

   <div class="dropdown">
    <a href="logout.php"class="dropbtn">logout</a>
    </div>
  </nav>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
  border-collapse: collapse;
  width: 80%;
  margin: 20px auto;
}
th, td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
}
button, a {
  padding: 5px 10px;
  background: #007BFF;
  color: white;
  text-decoration: none;
  border-radius: 4px;
}
a:hover, button:hover {
  background: #0056b3;
}

    </style>
</head>
<body>
    <?php
include 'db.php';

if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    mysqli_query($conn, "UPDATE uploads SET status='Approved' WHERE id='$id'");
}
if (isset($_GET['reject'])) {
    $id = $_GET['reject'];
    mysqli_query($conn, "UPDATE uploads SET status='Rejected' WHERE id='$id'");
}

$result = mysqli_query($conn, "SELECT * FROM uploads");

echo "<table border='1'>
<tr><th>User</th><th>File</th><th>Type</th><th>Status</th><th>Action</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$row['user_id']}</td>
            <td><a href='uploads/{$row['file_name']}' target='_blank'>{$row['file_name']}</a></td>
            <td>{$row['file_type']}</td>
            <td>{$row['status']}</td>
            <td>
                <a href='admin.php?approve={$row['id']}'>Approve</a> |
                <a href='admin.php?reject={$row['id']}'>Reject</a>
            </td>
          </tr>";
}
echo "</table>";
?>

</body>
</html>

