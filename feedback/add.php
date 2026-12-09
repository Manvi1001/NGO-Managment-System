```php
<?php
include "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["feedbacker_name"] ?? "");
    $feedback_message = trim($_POST["message"] ?? "");
    $feedback_date = $_POST["feedback_date"] ?? "";

    if ($name === "") {
        $message = "Feedbacker's name is required.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO feedback (Feedbacker_Name, Message, Feedback_Date)
             VALUES (?, NULLIF(?, ''), NULLIF(?, ''))"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $name,
            $feedback_message,
            $feedback_date
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $message = "Error adding feedback: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Feedback</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 550px;
            margin: auto;
            padding: 25px;
            border-radius: 8px;
        }

        h1 { color: #263746; }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        button {
            margin-top: 20px;
            padding: 11px 18px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        .error { color: #dc3545; }

        a {
            display: inline-block;
            margin-top: 18px;
        }
    </style>
</head>

<body>

<div class="container">
    <h1>Add Feedback</h1>

    <?php if ($message !== "") { ?>
        <p class="error"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">
        <label>Feedbacker's Name *</label>
        <input
            type="text"
            name="feedbacker_name"
            maxlength="100"
            value="<?php echo htmlspecialchars($_POST['feedbacker_name'] ?? ''); ?>"
            required
        >

        <label>Feedback Message</label>
        <textarea name="message"><?php
            echo htmlspecialchars($_POST['message'] ?? '');
        ?></textarea>

        <label>Feedback Date</label>
        <input
            type="date"
            name="feedback_date"
            value="<?php echo htmlspecialchars($_POST['feedback_date'] ?? date('Y-m-d')); ?>"
        >

        <button type="submit">Save Feedback</button>
    </form>

    <a href="index.php">← Back to Feedback</a>
</div>

</body>
</html>
```