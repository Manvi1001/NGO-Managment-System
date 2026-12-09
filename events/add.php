```php
<?php
include "../db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $event_name = trim($_POST["event_name"] ?? "");
    $event_date = $_POST["event_date"] ?? "";
    $location = trim($_POST["location"] ?? "");

    if ($event_name === "") {
        $message = "Event name is required.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO events (Event_Name, Event_Date, Location)
             VALUES (?, NULLIF(?, ''), ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $event_name,
            $event_date,
            $location
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $message = "Error adding event: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Event</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 500px;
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

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button {
            margin-top: 20px;
            padding: 11px 18px;
            background: #198754;
            color: white;
            border: none;
            cursor: pointer;
        }

        .message { color: #dc3545; }
        a { display: inline-block; margin-top: 18px; }
    </style>
</head>
<body>

<div class="container">
    <h1>Add New Event</h1>

    <?php if ($message !== "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">
        <label>Event Name *</label>
        <input type="text" name="event_name" maxlength="100"
               value="<?php echo htmlspecialchars($_POST['event_name'] ?? ''); ?>"
               required>

        <label>Event Date</label>
        <input type="date" name="event_date"
               value="<?php echo htmlspecialchars($_POST['event_date'] ?? ''); ?>">

        <label>Location</label>
        <input type="text" name="location" maxlength="100"
               value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">

        <button type="submit">Save Event</button>
    </form>

    <a href="index.php">← Back to Events</a>
</div>

</body>
</html>
```