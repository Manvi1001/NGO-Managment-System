<?php
include '../db.php';

if (isset($_POST['submit'])) {

    $project_name = $_POST['project_name'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $target_amount = $_POST['target_amount'];
    $current_amount = $_POST['current_amount'];

    $sql = "INSERT INTO PROJECT
            (Project_Name, Description, Start_Date, Target_Amount, Current_Amount)
            VALUES
            ('$project_name',
             '$description',
             '$start_date',
             '$target_amount',
             '$current_amount')";

    if (mysqli_query($conn, $sql)) {

        header("Location: index.php");
        exit();

    } else {

        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>

<head>

    <title>Add Project</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
        }

        .container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input,
        textarea {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #27ae60;
            color: white;
            border: none;
            cursor: pointer;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
            text-decoration: none;
        }

    </style>

</head>

<body>

<div class="container">

    <h1>Add Project</h1>

    <form method="POST">

        <label>Project Name</label>

        <input
            type="text"
            name="project_name"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            rows="4"
        ></textarea>

        <label>Start Date</label>

        <input
            type="date"
            name="start_date"
        >

        <label>Target Amount</label>

        <input
            type="number"
            name="target_amount"
            step="0.01"
            min="0"
            required
        >

        <label>Current Amount</label>

        <input
            type="number"
            name="current_amount"
            step="0.01"
            min="0"
            value="0"
        >

        <button type="submit" name="submit">
            Add Project
        </button>

    </form>

    <a class="back" href="index.php">
        ← Back to Projects
    </a>

</div>

</body>

</html>