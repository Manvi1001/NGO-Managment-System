
<?php
include "../db.php";

$error = "";

$first = "";
$last = "";
$contact = "";
$address = "";
$assistance = "";
$ageInput = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $first = trim($_POST["first_name"] ?? "");
    $last = trim($_POST["last_name"] ?? "");
    $contact = trim($_POST["contact_number"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $assistance = trim($_POST["assistance_type"] ?? "");
    $ageInput = trim($_POST["age"] ?? "");

    if ($first === "" || $last === "") {
        $error = "First name and last name are required.";
    } elseif (
        $ageInput !== "" &&
        (!ctype_digit($ageInput) ||
         (int)$ageInput < 0 ||
         (int)$ageInput > 150)
    ) {
        $error = "Please enter a valid age between 0 and 150.";
    } else {

        $age = ($ageInput === "") ? null : (int)$ageInput;

        $sql = "INSERT INTO BENEFICIARY
                (First_Name, Last_Name, Contact_Number,
                 Address, Assistance_Type, Age)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            $error = "Database error: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param(
                $stmt,
                "sssssi",
                $first,
                $last,
                $contact,
                $address,
                $assistance,
                $age
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                header("Location: index.php");
                exit;
            } else {
                $error = "Could not add beneficiary: "
                       . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Beneficiary | NGO Management</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
            padding: 30px 15px;
            color: #243247;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #176b55;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 16px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccd3dd;
            border-radius: 6px;
            font-size: 15px;
        }

        textarea {
            resize: vertical;
        }

        button {
            margin-top: 22px;
            padding: 12px 18px;
            background: #176b55;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #105440;
        }

        .back {
            display: inline-block;
            margin-top: 18px;
            color: #176bba;
            text-decoration: none;
        }

        .error {
            background: #fee4e2;
            color: #b42318;
            padding: 12px;
            border-radius: 6px;
            overflow-wrap: anywhere;
        }

        .required {
            color: #c62828;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Add Beneficiary</h1>
    <p>Enter the details of the person receiving assistance.</p>

    <?php if ($error !== ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="add.php">

        <label for="first_name">
            First Name <span class="required">*</span>
        </label>
        <input
            type="text"
            id="first_name"
            name="first_name"
            maxlength="50"
            value="<?= htmlspecialchars($first) ?>"
            required
        >

        <label for="last_name">
            Last Name <span class="required">*</span>
        </label>
        <input
            type="text"
            id="last_name"
            name="last_name"
            maxlength="50"
            value="<?= htmlspecialchars($last) ?>"
            required
        >

        <label for="contact_number">Contact Number</label>
        <input
            type="text"
            id="contact_number"
            name="contact_number"
            maxlength="20"
            value="<?= htmlspecialchars($contact) ?>"
        >

        <label for="address">Address</label>
        <textarea
            id="address"
            name="address"
            rows="3"
        ><?= htmlspecialchars($address) ?></textarea>

        <label for="assistance_type">Assistance Type</label>
        <input
            type="text"
            id="assistance_type"
            name="assistance_type"
            maxlength="100"
            placeholder="Education, Medical, Food, etc."
            value="<?= htmlspecialchars($assistance) ?>"
        >

        <label for="age">Age</label>
        <input
            type="number"
            id="age"
            name="age"
            min="0"
            max="150"
            value="<?= htmlspecialchars($ageInput) ?>"
        >

        <button type="submit">Save Beneficiary</button>

    </form>

    <a class="back" href="index.php">
        &larr; Back to Beneficiaries
    </a>

</div>
</body>
</html>
