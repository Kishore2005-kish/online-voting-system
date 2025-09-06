<?php
// session_start();


?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel | Voting System</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      font-family: 'Poppins', sans-serif;
    }

    body, html {
      margin: 0;
      padding: 0;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: #f4f7fb;
    }

    .container {
      width: 100%;
      max-width: 600px;
      background: #fff;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
      animation: fadeIn 1s ease-in-out;
    }

    .container h2 {
      text-align: center;
      font-size: 30px;
      margin-bottom: 20px;
      color: #333;
    }

    .input-group {
      margin-bottom: 20px;
    }

    .input-group input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 2px solid #ddd;
      border-radius: 10px;
      font-size: 16px;
      outline: none;
      transition: border-color 0.3s ease;
    }

    .input-group input:focus {
      border-color: #1e90ff;
    }

    .input-group button {
      width: 100%;
      padding: 12px;
      background: #1e90ff;
      color: white;
      border: none;
      font-size: 16px;
      border-radius: 10px;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.2s ease;
    }

    .input-group button:hover {
      background: #156fc1;
      transform: translateY(-2px);
    }

    .input-group button:active {
      transform: translateY(1px);
    }

    .footer {
      text-align: center;
      margin-top: 30px;
    }

    .footer a {
      text-decoration: none;
      color: #1e90ff;
      font-weight: 500;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <h2>Admin Dashboard</h2>
    <p>Welcome, Admin! Add a student to the voting system.</p>

    <div class="input-group">
      <input type="text" id="studentName" placeholder="Student Full Name" required>
    </div>

    <div class="input-group">
      <input type="text" id="usn" placeholder="USN" required pattern="^[A-Za-z0-9]{10}$" title="Enter a valid 10-character USN">
    </div>

    <div class="input-group">
      <input type="password" id="password" placeholder="Password" required>
    </div>

    <div class="input-group">
      <input type="text" id="branch" placeholder="Branch" required>
    </div>

    <div class="input-group">
      <input type="text" id="batch" placeholder="Batch" required>
    </div>

    <div class="input-group">
      <button onclick="addStudent()">Add Student</button>
    </div>

    <div class="footer">
      <p><a href="logout.php">Logout</a></p>
    </div>
  </div>

  <script>
    function addStudent() {
      const studentName = document.getElementById("studentName").value;
      const usn = document.getElementById("usn").value;
      const password = document.getElementById("password").value;
      const branch = document.getElementById("branch").value;
      const batch = document.getElementById("batch").value;

      const formData = new URLSearchParams();
      formData.append("name", studentName);
      formData.append("usn", usn);
      formData.append("password", password);
      formData.append("branch", branch);
      formData.append("batch", batch);

      fetch("add_students.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: formData.toString()
      })
      .then(response => response.text())
      .then(data => {
        alert(data);
        document.getElementById("studentName").value = "";
        document.getElementById("usn").value = "";
        document.getElementById("password").value = "";
        document.getElementById("branch").value = "";
        document.getElementById("batch").value = "";
      })
      .catch(error => {
        alert("Error adding student.");
        console.error(error);
      });
    }
  </script>

</body>
</html>
