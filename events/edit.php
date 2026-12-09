```php
<?php
include "../db.php";

$message = "";
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    die("Invalid event ID.");
}

// Fetch existing event
$stmt = mysqli_prepare(
    $conn,
    "SELECT Event_ID, Event_Name, Event_Date, Location
     FROM events
     WHERE Event_ID = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$event = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$event) {
    die("Event not found.");
}

$event_name = $event["Event_Name"];
$event_date = $event["Event_Date"] ?? "";
$location = $event["Location"] ?? "";

// Update event
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $event_name = trim($_POST["event_name"] ?? "");
    $event_date = $_POST["event_date"] ?? "";
    $location = trim($_POST["location"] ?? "");

    if ($event_name === "") {
        $message = "Event name is required.";
    } else {
        $stmt = mysqli_prepare(
            $conn,
            "UPDATE events
             SET Event_Name = ?,
                 Event_Date = NULLIF(?, ''),
                 Location = NULLIF(?, '')
             WHERE Event_ID = ?"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $event_name,
            $event_date,
            $location,
            $id
        );

        if (mysqli_stmt_execute($stmt)) {
            mysqli_stmt_close($stmt);
            header("Location: index.php");
            exit;
        } else {
            $message = "Error updating event: " . mysqli_stmt_error($stmt);
            mysqli_stmt_close($stmt);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Event</title>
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
            background: #0879d1;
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
    <h1>Edit Event</h1>

    <?php if ($message !== "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST"
          action="edit.php?id=<?php echo $id; ?>">

        <label>Event Name *</label>
        <input type="text" name="event_name" maxlength="100"
               value="<?php echo htmlspecialchars($event_name); ?>"
               required>

        <label>Event Date</label>
        <input type="date" name="event_date"
               value="<?php echo htmlspecialchars($event_date); ?>">

        <label>Location</label>
        <input type="text" name="location" maxlength="100"
               value="<?php echo htmlspecialchars($location); ?>">

        <button type="submit">Update Event</button>
    </form>

    <a href="index.php">← Back to Events</a>
</div>

</body>
</html>
```