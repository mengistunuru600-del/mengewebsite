<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        /* dashboard.css */
.dashboard {
  display: flex;
  flex-direction: column;
  min-height: 100vh;
}

header {
  background: #007bff;
  color: white;
  padding: 15px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

header nav a {
  color: white;
  margin-left: 15px;
  text-decoration: none;
}

.stats {
  display: flex;
  flex-wrap: wrap;
  gap: 15px;
  padding: 20px;
}

.card {
  flex: 1 1 200px;
  background: #f4f4f4;
  padding: 15px;
  border-radius: 8px;
}

.actions {
  padding: 20px;
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.actions button {
  flex: 1 1 150px;
  padding: 12px;
  border: none;
  background: #007bff;
  color: white;
  border-radius: 5px;
}

/* Responsive tweaks */
@media (max-width: 768px) {
  header {
    flex-direction: column;
    align-items: flex-start;
  }
  .stats, .actions {
    flex-direction: column;
  }
}

    </style>
</head>
<body>
    <!-- dashboard.html -->
<div class="dashboard">
  <header>
    <h1>Inventory Dashboard</h1>
    <nav>
      <a href="#">Home</a>
      <a href="#">Reports</a>
      <a href="#">Logout</a>
    </nav>
  </header>

  <main>
    <section class="stats">
      <div class="card">Total Items: 120</div>
      <div class="card">Low Stock: 8</div>
      <div class="card">Pending Requests: 5</div>
    </section>

    <section class="actions">
      <button>Add Item</button>
      <button>View Reports</button>
      <button>Manage Users</button>
    </section>
  </main>
</div>
</body>
</html>
