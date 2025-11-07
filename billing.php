<?php
// billing.php

include "config.php";

if (isset($_REQUEST["submit"])) {
    
    // 1. Retrieve and Sanitize Input
    // The member ID from the form is named 'id'
    $member_id = $_REQUEST["id"]; 
    $name = $_REQUEST["name"];
    $date = $_REQUEST["date"];
    $amount = $_REQUEST["amount"];

    // 2. SQL Query with Placeholder
    // NOTE: The database column 'mid' is now correctly used here.
    $ins = "INSERT INTO billing (mid, name, date, amount) VALUES (?, ?, ?, ?)";
    
    // 3. Prepare the statement
    // Using object-oriented style for prepare/bind_param
    $stmt = $connection->prepare($ins);

    // Check if the statement was prepared successfully
    if ($stmt === false) {
        die('Prepare failed: ' . htmlspecialchars($connection->error));
    }

    // 4. Bind parameters and execute
    // "s" for string (mid, name, date), "d" for double/decimal (amount)
    // Adjust the types if 'mid' or 'amount' are integers/strings in your database
    $stmt->bind_param("sssd", $member_id, $name, $date, $amount); 
    
    $query1 = $stmt->execute();

    if ($query1) {
        // Optional: Success message or redirect
        echo "<script>alert('Billing record added successfully!');</script>";
    } else {
        // Optional: Error message
        echo "<script>alert('Error adding billing record: " . $stmt->error . "');</script>";
    }

    // 5. Close the statement
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biling - Gym Management System</title>
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
</head>
<body>
    
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <a class="navbar-brand" href="admin-login.php"><img src="img/TT.png" alt=""></a>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
        <li class="nav-item active">
          <a class="nav-link" href="#">Gym Mananagement System</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="coach.php">Coach</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="members.php">Members</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="membership.php">Membership</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="receptionist.php">receptionist</a>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="biling.php">billing</a>
        </li>
      </ul>
    </div>
</nav>
<form method="POST"> 
    <div class="form-row">
      <div class="form-group col-md-6">
        <label for="inputEmail4">Member ID</label>
        <input type="text" name="id" class="form-control" id="inputEmail4" placeholder="ID" required> </div>
      <div class="form-group col-md-6">
        <label for="inputPassword4">Member Name</label>
        <input type="text" name="name" class="form-control" id="inputPassword4" placeholder="Name" required>
      </div>
    </div>
    <div class="form-group">
      <label for="inputAddress">Billing Date</label>
      <input type="date" name="date" class="form-control" id="inputAddress" required> </div>
    <div class="form-group">
      <label for="inputAddress2">Amount</label>
      <input type="number" step="0.01" name="amount" class="form-control" id="inputAddress2" placeholder="Amount" required> </div>
    <button type="submit"  name= "submit" class="btn btn-primary">Save</button>
</form>
<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

</body>
</html>