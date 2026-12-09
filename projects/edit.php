<?php
include '../db.php';

if (!isset($_GET['id'])) {
    die("Project ID not found.");
}

$id = $_GET['id'];

// Get project
$result = mysqli_query(
    $conn,
    "SELECT * FROM PROJECT WHERE Project_ID = $id"
);

if (mysqli_num_rows($result) == 0) {
    die("Project not found.");
}

$project = mysqli_fetch_assoc($result);

// Update project
if (isset($_POST['update'])) {

    $project_name = $_POST['project_name'];
    $description = $_POST['description'];
    $start_date = $_POST['start_date'];
    $target_amount = $_POST['target_amount'];
    $current_amount = $_POST['current_amount'];

    $sql = "UPDATE PROJECT SET
            Project_Name = '$project_name',
            Description = '$description',
            Start_Date = '$start_date',
            Target_Amount = '$target_amount',
            Current_Amount = '$current_amount'
            WHERE Project_ID = $id";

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

    <title>Edit Project</title>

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
            background: #2980b9;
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

    <h1>Edit Project</h1>

    <form method="POST">

        <label>Project Name</label>

        <input
            type="text"
            name="project_name"
            value="<?php echo htmlspecialchars($project['Project_Name']); ?>"
            required
        >

        <label>Description</label>

        <textarea
            name="description"
            rows="4"
        ><?php echo htmlspecialchars($project['Description']); ?></textarea>

        <label>Start Date</label>

        <input
            type="date"
            name="start_date"
            value="<?php echo $project['Start_Date']; ?>"
        >

        <label>Target Amount</label>

        <input
            type="number"
            name="target_amount"
            step="0.01"
            value="<?php echo $project['Target_Amount']; ?>"
            required
        >

        <label>Current Amount</label>

        <input
            type="number"
            name="current_amount"
            step="0.01"
            value="<?php echo $project['Current_Amount']; ?>"
        >

        <button type="submit" name="update">
            Update Project
        </button>

    </form>

    <a class="back" href="index.php">
        ← Back to Projects
    </a>

</div>

</body>

</html>