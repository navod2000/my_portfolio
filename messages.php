<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messages | Navod Dilshan</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: #0f0f0f;
      color: white;
      padding: 40px;
    }

    h1 {
      text-align: center;
      color: crimson;
      margin-bottom: 30px;
      font-size: 2.5rem;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: #1e1e1e;
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 15px;
      text-align: left;
      border-bottom: 1px solid #333;
    }

    th {
      background: crimson;
      color: white;
      font-weight: 600;
      text-transform: uppercase;
    }

    tr:hover {
      background: #2a2a2a;
    }

    td {
      color: #ddd;
    }

    .back-btn {
      display: inline-block;
      margin-top: 30px;
      padding: 10px 20px;
      background: crimson;
      color: white;
      text-decoration: none;
      border-radius: 8px;
      transition: 0.3s;
    }

    .back-btn:hover {
      background: white;
      color: crimson;
    }
  </style>
</head>
<body>

  <h1>📩 Contact Messages</h1>

  <?php
  // Database connection
  $conn = new mysqli('localhost', 'root', '', 'portfolio_db');

  // Check connection
  if ($conn->connect_error) {
      die("<p style='color:red;'>Database Connection Failed: " . $conn->connect_error . "</p>");
  }

  // Fetch data from the table
  $sql = "SELECT * FROM contact_messages ORDER BY created_at DESC";
  $result = $conn->query($sql);

  if ($result->num_rows > 0) {
      echo "<table>";
      echo "<tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Submitted At</th></tr>";

      while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . $row["id"] . "</td>";
          echo "<td>" . htmlspecialchars($row["name"]) . "</td>";
          echo "<td>" . htmlspecialchars($row["email"]) . "</td>";
          echo "<td>" . nl2br(htmlspecialchars($row["message"])) . "</td>";
          echo "<td>" . $row["created_at"] . "</td>";
          echo "</tr>";
      }

      echo "</table>";
  } else {
      echo "<p style='text-align:center; font-size:1.5rem; color:#ccc;'>No messages yet.</p>";
  }

  $conn->close();
  ?>

  <div style="text-align:center;">
    <a href="index.html" class="back-btn">← Back to Home</a>
  </div>

</body>
</html>
