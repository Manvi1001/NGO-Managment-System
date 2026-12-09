
<?php
include 'db.php';

// Get counts from the actual database tables
$donors = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM donor")
)['total'];

$volunteers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM volunteer")
)['total'];

$projects = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM project")
)['total'];

$donations = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM donation")
)['total'];

$beneficiaries = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM beneficiary")
)['total'];

$ngos = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM ngo")
)['total'];

$events = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM events")
)['total'];

$feedback = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM feedback")
)['total'];

$donor_phones = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM donor_phone")
)['total'];

$volunteer_phones = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM volunteer_phone")
)['total'];

$volunteer_skills = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM volunteer_skills")
)['total'];

$project_volunteers = mysqli_fetch_assoc(
    mysqli_query($conn, "SELECT COUNT(*) AS total FROM project_volunteer")
)['total'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NGO Management System</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f8;
            color: #222;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 25px;
            text-align: center;
        }

        .header h1 {
            margin-bottom: 10px;
        }

        .container {
            width: 90%;
            max-width: 1500px;
            margin: 30px auto;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            min-height: 160px;
            padding: 25px;
            text-align: center;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.10);
            display: flex;
            flex-direction: column;
            justify-content: center;
            transition: transform 0.2s;
        }

        .card:hover {
            transform: translateY(-4px);
        }

        .card h2 {
            margin: 0;
            font-size: 35px;
            color: #2c3e50;
        }

        .card p {
            font-size: 18px;
            margin: 15px 0 0;
        }

        .menu {
            margin: 30px 0;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
        }

        .menu a {
            text-decoration: none;
            background: #3498db;
            color: white;
            padding: 12px 22px;
            border-radius: 5px;
            text-align: center;
        }

        .menu a:hover {
            background: #217dbb;
        }

        @media (max-width: 800px) {
            .cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 500px) {
            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="header">
    <h1>NGO Management System</h1>
    <p>Dashboard</p>
</div>

<div class="container">

    <div class="cards">

        <div class="card">
            <h2><?= $donors ?></h2>
            <p>Donors</p>
        </div>

        <div class="card">
            <h2><?= $volunteers ?></h2>
            <p>Volunteers</p>
        </div>

        <div class="card">
            <h2><?= $projects ?></h2>
            <p>Projects</p>
        </div>

        <div class="card">
            <h2><?= $donations ?></h2>
            <p>Donations</p>
        </div>

        <div class="card">
            <h2><?= $beneficiaries ?></h2>
            <p>Beneficiaries</p>
        </div>

        <div class="card">
            <h2><?= $ngos ?></h2>
            <p>NGOs</p>
        </div>

        <div class="card">
            <h2><?= $events ?></h2>
            <p>Events</p>
        </div>

        <div class="card">
            <h2><?= $feedback ?></h2>
            <p>Feedback</p>
        </div>

        <div class="card">
            <h2><?= $donor_phones ?></h2>
            <p>Donor Phones</p>
        </div>

        <div class="card">
            <h2><?= $volunteer_phones ?></h2>
            <p>Volunteer Phones</p>
        </div>

        <div class="card">
            <h2><?= $volunteer_skills ?></h2>
            <p>Volunteer Skills</p>
        </div>

        <div class="card">
            <h2><?= $project_volunteers ?></h2>
            <p>Project Volunteers</p>
        </div>

    </div>

    <div class="menu">
        <a href="donors/">Donors</a>
        <a href="donations/">Donations</a>
        <a href="projects/">Projects</a>
        <a href="volunteers/">Volunteers</a>
        <a href="beneficiaries/">Beneficiaries</a>
        <a href="ngo/">NGO</a>
        <a href="events/">Events</a>
        <a href="feedback/">Feedback</a>
        <a href="donor_phone/">Donor Phones</a>
        <a href="volunteer_phone/">Volunteer Phones</a>
        <a href="volunteer_skills/">Volunteer Skills</a>
        <a href="project_volunteer/">Project Volunteers</a>
    </div>

</div>

</body>
</html>
