
<?php
include "../db.php";

$error = "";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid beneficiary ID. Please return to the beneficiaries page.");
}

// Fetch existing beneficiary
$stmt = mysqli_prepare(
    $conn,
    "SELECT * FROM BENEFICIARY WHERE Beneficiary_ID = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$beneficiary = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$beneficiary) {
    die("Beneficiary not found.");
}

$first = $beneficiary["First_Name"] ?? "";
$last = $beneficiary["Last_Name"] ?? "";
$contact = $beneficiary["Contact_Number"] ?? "";
$address = $beneficiary["Address"] ?? "";
$assistance = $beneficiary["Assistance_Type"] ?? "";
$ageInput = (string)($beneficiary["Age"] ?? "");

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

        $update = mysqli_prepare(
            $conn,
            "UPDATE BENEFICIARY
             SET First_Name = ?, Last_Name = ?, Contact_Number = ?,
                 Address = ?, Assistance_Type = ?, Age = ?
             WHERE Beneficiary_ID = ?"
        );

        if (!$update) {
            $error = "Database error: " . mysqli_error($conn);
        } else {
            mysqli_stmt_bind_param(
                $update,
                "sssssii",
                $first,
                $last,
                $contact,
                $address,
                $assistance,
                $age,
                $id
            );

            if (mysqli_stmt_execute($update)) {
                mysqli_stmt_close($update);
                header("Location: index.php");
                exit;
            } else {
                $error = "Could not update beneficiary: "
                       . mysqli_stmt_error($update);
            }

            mysqli_stmt_close($update);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Beneficiary | NGO Management</title>

    <style>
        * { box-sizing: border-box; }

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

        h1 { color: #176b55; margin-top: 0; }

        label {
            display: block;
            margin-top: 16px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            margin-top: 7px;
            border: 1px solid #ccd3dd;
            border-radius: 6px;
            font-size: 15px;
        }

        button {
            margin-top: 22px;
            padding: 12px 18px;
            background: #176b55;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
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
    </style>
</head>

<body>
<div class="container">
    <h1>Edit Beneficiary</h1>
    <p>Update the beneficiary's information below.</p>

    <?php if ($error !== ""): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="edit.php?id=<?= (int)$id ?>">
        <label for="first_name">First Name *</label>
        <input type="text" id="first_name" name="first_name"
               maxlength="50" required
               value="<?= htmlspecialchars($first) ?>">

        <label for="last_name">Last Name *</label>
        <input type="text" id="last_name" name="last_name"
               maxlength="50" required
               value="<?= htmlspecialchars($last) ?>">

        <label for="contact_number">Contact Number</label>
        <input type="text" id="contact_number" name="contact_number"
               maxlength="20"
               value="<?= htmlspecialchars($contact) ?>">

        <label for="address">Address</label>
        <textarea id="address" name="address" rows="3"><?= htmlspecialchars($address) ?></textarea>

        <label for="assistance_type">Assistance Type</label>
        <input type="text" id="assistance_type" name="assistance_type"
               maxlength="100"
               value="<?= htmlspecialchars($assistance) ?>">

        <label for="age">Age</label>
        <input type="number" id="age" name="age"
               min="0" max="150"
               value="<?= htmlspecialchars($ageInput) ?>">

        <button type="submit">Update Beneficiary</button>
    </form>

    <a class="back" href="index.php">&larr; Back to Beneficiaries</a>
</div>
</body>
</html>
