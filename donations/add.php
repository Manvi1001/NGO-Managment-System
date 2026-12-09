<?php
include '../db.php';

// Get donors
$donors = mysqli_query(
    $conn,
    "SELECT Donor_ID, First_Name, Last_Name 
     FROM DONOR 
     ORDER BY First_Name"
);

// Get projects
$projects = mysqli_query(
    $conn,
    "SELECT Project_ID, Project_Name 
     FROM PROJECT 
     ORDER BY Project_Name"
);

// Add donation
if (isset($_POST['submit'])) {

    $donor_id = $_POST['donor_id'];
    $project_id = $_POST['project_id'];
    $amount = $_POST['amount'];
    $date = $_POST['donation_date'];
    $payment_mode = $_POST['payment_mode'];

    $sql = "INSERT INTO DONATION
            (Donor_ID, Project_ID, Amount, Donation_Date, Payment_Mode)
            VALUES
            ('$donor_id', '$project_id', '$amount', '$date', '$payment_mode')";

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

    <title>Add Donation</title>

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

        select,
        input {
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

    <h1>Add Donation</h1>

    <form method="POST">

        <label>Donor</label>

        <select name="donor_id" required>

            <option value="">Select Donor</option>

            <?php while ($donor = mysqli_fetch_assoc($donors)) { ?>

                <option value="<?php echo $donor['Donor_ID']; ?>">

                    <?php
                    echo $donor['First_Name'] . " " . $donor['Last_Name'];
                    ?>

                </option>

            <?php } ?>

        </select>


        <label>Project</label>

        <select name="project_id" required>

            <option value="">Select Project</option>

            <?php while ($project = mysqli_fetch_assoc($projects)) { ?>

                <option value="<?php echo $project['Project_ID']; ?>">

                    <?php echo $project['Project_Name']; ?>

                </option>

            <?php } ?>

        </select>


        <label>Amount</label>

        <input
            type="number"
            name="amount"
            step="0.01"
            min="0"
            required
        >


        <label>Donation Date</label>

        <input
            type="date"
            name="donation_date"
            required
        >


        <label>Payment Mode</label>

        <select name="payment_mode" required>

            <option value="">Select Payment Mode</option>

            <option value="UPI">UPI</option>

            <option value="Cash">Cash</option>

            <option value="Card">Card</option>

            <option value="Net Banking">Net Banking</option>

        </select>


        <button type="submit" name="submit">
            Add Donation
        </button>

    </form>

    <a class="back" href="index.php">
        ← Back to Donations
    </a>

</div>

</body>

</html>