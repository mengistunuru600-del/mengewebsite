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
      <!-- <a href="create.php">Create Account</a> -->
     <a href="manage.php">Manage Accounts</a>
    <!-- <a href="roles.php">Assign Roles</a> -->
    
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
    <a href="logout.php"class="dropbtn">logout</a>
    </div>



   
  </nav>

  <main>
    <h2>Welcome, manager </h2>
    <p>Select an option from the menu to manage users.</p>
  </main>

  <footer>
    <p>&copy; 2026 Admin Panel</p>
  </footer>
</body>
</html>
