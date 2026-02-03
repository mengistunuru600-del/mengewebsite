<?php
session_start();
if ($_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit;
}
?>
<?php

?>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
 <style>
  body {
  font-family: Arial, sans-serif;
  margin: 0;
  background: #f4f4f9;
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
}

nav ul {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
}

nav li {
  margin-right: 20px;
}

nav a {
  color: white;
  text-decoration: none;
}

nav a:hover {
  color: #4a90e2;
}

main {
  padding: 20px;
}
h1{
      text-align: center;
    }

 </style>
</head>
<body>
  <header>
    <h1>Admin Dashboard</h1>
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
    </style>
  </header>

  <nav>



<div class="dropdown">
    <button class="dropbtn">manage account  ▼</button>
    <div class="dropdown-content">
      <a href="create.php">Create Account</a>
     <a href="manage_user.php">Manage Accounts</a>
    <a href="roles.php">Assign Roles</a>
    
    </div>
  </div>

  
  <div class="dropdown">
    <button class="dropbtn">manage request  ▼</button>
    <div class="dropdown-content">
      <a href="manage_request.php">view request</a>
     <!-- <a href="#.php">view request</a> -->
    
     
    </div>

  </div>
 
  <div class="dropdown">
    <button class="dropbtn">manage  contract payment  ▼</button>
    <div class="dropdown-content">
      <a href="contractor_agreement_view_admin.php">pending paymnt</a>
     <!-- <a href="#.php">view request</a> -->
    
     
    </div>

  </div>
   <div class="dropdown">
    <a href="logout.php"class="dropbtn">logout</a>
    </div>



   
  </nav>

  <!DOCTYPE html>
  <html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
  
<style>
.vertical-menu {
  width: 150;
  height: 200px;
  margin-left:50px;
}

.vertical-menu a {
  background-color: #150404;
  color: black;
  display: block;
  padding: 12px;
  text-decoration: none;
}

.vertical-menu a:hover {
  background-color: #140f0f;
}

.vertical-menu a.active {
  background-color: #04AA6D;
  color: white;
}
h2{
  margin-left:50px;
}
    </style>
  </head>
  <body bgcolor="blue" >

    <h2>proposa upolad phse</h2>
    <!-- <p>Select an option from the menu to manage users.</p> -->
  </main><?php
include 'db.php'; // database connection

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = 1; // Example: logged-in user ID
    $allowed = ['pdf','doc','docx','xls','xlsx'];
    $file_name = $_FILES['file']['name'];
  $file_type = pathinfo($file_name, PATHINFO_EXTENSION);
    $target = "uploads/" . basename($file_name);

    if (in_array(strtolower($file_type), $allowed)) {
        if (move_uploaded_file($_FILES['file']['tmp_name'], $target)) {
            $sql = "INSERT INTO uploads (user_id, file_name, file_type) 
                    VALUES ('$user_id', '$file_name', '$file_type')";
            mysqli_query($conn, $sql);
            echo "File uploaded successfully!";
        } else {
            echo "Upload failed!";
        }
    } else {
        echo "Only PDF, DOC, DOCX, XLS, XLSX files are allowed.";
    }
}
?>

<form method="POST" enctype="multipart/form-data" >
<div class="vertical-menu">
  <a href="" class="active">upload proposal</a>
    <input type="file" name="file" required>
    <button type="submit">Upload</button>
</div>
</form>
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
  width: 50%;
  margin-left:600px;
  margin-top:-150px;
  page:responsive;
  background:lightblue;


}
th, td {
  border: 1px solid #7b801e;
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
$user_id = 1; // Example: logged-in user ID
$result = mysqli_query($conn, "SELECT * FROM uploads WHERE user_id='$user_id'");

echo "<table border='1'>
<tr><th>File</th><th>Type</th><th>Status</th></tr>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td><a href='uploads/{$row['file_name']}' target='_blank'>{$row['file_name']}</a></td>
            <td>{$row['file_type']}</td>
            <td>{$row['status']}</td>
          </tr>";
}
echo "</table>";
?>


</body>
</html>


  <footer>
    <p>&copy; 2026  Mengistu Nuru</p>
  </footer>
</body>
</html>
