<?php
include '../db.php';

if (!isset($_GET['id'])) {
    die("Donation ID not found.");
}

$id = $_GET['id'];

// Get donation
$result = mysqli_query(
    $conn,
    "SELECT * FROM DONATION WHERE Donation_ID = $id"
);

if (mysqli_num_rows($result) == 0) {
    die("Donation not found.");
}

$donation = mysqli_fetch_assoc($result);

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

// Update donation
if (isset($_POST['update'])) {

    $donor_id = $_POST['donor_id'];
    $project_id = $_POST['project_id'];
    $amount = $_POST['amount'];
    $date = $_POST['donation_date'];
    $payment_mode = $_POST['payment_mode'];

    $sql = "UPDATE DONATION SET
            Donor_ID = '$donor_id',
            Project_ID = '$project_id',
            Amount = '$amount',
            Donation_Date = '$date',
            Payment_Mode = '$payment_mode'
            WHERE Donation_ID = $id";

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

    <title>Edit Donation</title>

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

    <h1>Edit Donation</h1>

    <form method="POST">

        <label>Donor</label>

        <select name="donor_id" required>

            <?php while ($donor = mysqli_fetch_assoc($donors)) { ?>

                <option
                    value="<?php echo $donor['Donor_ID']; ?>"
                    <?php
                    if ($donor['Donor_ID'] == $donation['Donor_ID']) {
                        echo "selected";
                    }
                    ?>
                >

                    <?php
                    echo $donor['First_Name'] . " "
                       . $donor['Last_Name'];
                    ?>

                </option>

            <?php } ?>

        </select>


        <label>Project</label>

        <select name="project_id" required>

            <?php while ($project = mysqli_fetch_assoc($projects)) { ?>

                <option
                    value="<?php echo $project['Project_ID']; ?>"
                    <?php
                    if ($project['Project_ID'] == $donation['Project_ID']) {
                        echo "selected";
                    }
                    ?>
                >

                    <?php echo $project['Project_Name']; ?>

                </option>

            <?php } ?>

        </select>


        <label>Amount</label>

        <input
            type="number"
            name="amount"
            step="0.01"
            value="<?php echo $donation['Amount']; ?>"
            required
        >


        <label>Donation Date</label>

        <input
            type="date"
            name="donation_date"
            value="<?php echo $donation['Donation_Date']; ?>"
            required
        >


        <label>Payment Mode</label>

        <select name="payment_mode" required>

            <option value="UPI"
                <?php if ($donation['Payment_Mode'] == 'UPI') echo 'selected'; ?>>
                UPI
            </option>

            <option value="Cash"
                <?php if ($donation['Payment_Mode'] == 'Cash') echo 'selected'; ?>>
                Cash
            </option>

            <option value="Card"
                <?php if ($donation['Payment_Mode'] == 'Card') echo 'selected'; ?>>
                Card
            </option>

            <option value="Net Banking"
                <?php if ($donation['Payment_Mode'] == 'Net Banking') echo 'selected'; ?>>
                Net Banking
            </option>

        </select>


        <button type="submit" name="update">
            Update Donation
        </button>

    </form>

    <a class="back" href="index.php">
        ← Back to Donations
    </a>

</div>

</body>

</html>