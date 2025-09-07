<?php
date_default_timezone_set('Asia/Manila');

/* Determine the active month/year ONCE so everyone uses the same values */
$activeMonth = isset($_GET['month']) ? (int)$_GET['month'] : (int)date('n');
$activeYear  = isset($_GET['year'])  ? (int)$_GET['year']  : (int)date('Y');

/* Precompute prev/next for cleaner links */
$baseTs     = mktime(0, 0, 0, $activeMonth, 1, $activeYear);
$prevTs     = strtotime('-1 month', $baseTs);
$nextTs     = strtotime('+1 month', $baseTs);
$prevMonth  = (int)date('n', $prevTs);
$prevYear   = (int)date('Y', $prevTs);
$nextMonth  = (int)date('n', $nextTs);
$nextYear   = (int)date('Y', $nextTs);

function build_calendar($month, $year) {
    $mysqli = new mysqli('localhost', 'root', '', 'odmsdb');
    $stmt = $mysqli->prepare("SELECT * FROM tblbooking WHERE MONTH(EventDate) = ? AND YEAR(EventDate) = ? AND Status = 'Approved'");
    $stmt->bind_param('ss', $month, $year);

    $bookings = array();
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $bookings[] = $row['EventDate'];
            }
            $stmt->close();
        }
    }

    $daysOfWeek = array('Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday');
    $firstDayOfMonth = mktime(0, 0, 0, (int)$month, 1, $year);
    $numberDays = date('t', $firstDayOfMonth);
    $dateComponents = getdate($firstDayOfMonth);
    $dayOfWeek = $dateComponents['wday'];

    // Wrapper for horizontal scroll
    $calendar = "<div class='calendar-wrapper'>";
    $calendar .= "<table class='table table-bordered text-center calendar-table'>";

    // REMOVE caption (we print month/year in the .month-nav instead)
    // $calendar .= "<caption class='calendar-caption'><h3>{$dateComponents['month']} $year</h3></caption>";

    $calendar .= "<tr>";
    foreach ($daysOfWeek as $day) {
        $calendar .= "<th class='header'>$day</th>";
    }

    $currentDay = 1;
    $calendar .= "</tr><tr>";

    if ($dayOfWeek > 0) {
        for ($k = 0; $k < $dayOfWeek; $k++) {
            $calendar .= "<td class='empty'></td>";
        }
    }

    $month = str_pad($month, 2, "0", STR_PAD_LEFT);

    while ($currentDay <= $numberDays) {
        if ($dayOfWeek == 7) {
            $dayOfWeek = 0;
            $calendar .= "</tr><tr>";
        }

        $currentDayRel = str_pad($currentDay, 2, "0", STR_PAD_LEFT);
        $date = "$year-$month-$currentDayRel";

        $today = $date == date('Y-m-d') ? "today" : "";
        if ($date < date('Y-m-d')) {
            $calendar .= "<td class='past'><h4>$currentDay</h4><button class='btn btn-danger btn-xs' disabled>N/A</button>";
        } elseif (in_array($date, $bookings)) {
            $calendar .= "<td class='$today booked'><h4>$currentDay</h4><button class='btn btn-danger btn-xs'><span class='glyphicon glyphicon-lock'></span> Booked</button>";
        } else {
            $calendar .= "<td class='$today available'><h4>$currentDay</h4><a href='services.php?date=" . $date . "' class='btn btn-success btn-xs'><span class='glyphicon glyphicon-ok'></span> Book Now</a>";
        }

        $calendar .= "</td>";
        $currentDay++;
        $dayOfWeek++;
    }

    if ($dayOfWeek != 7) {
        $remainingDays = 7 - $dayOfWeek;
        for ($l = 0; $l < $remainingDays; $l++) {
            $calendar .= "<td class='empty'></td>";
        }
    }

    $calendar .= "</tr>";
    $calendar .= "</table></div>"; // close wrapper
    echo $calendar;
}
?>

<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <title>Online Booking System</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f9f9f9;
            margin: 0;
        }
        .glyphicon-home{
            margin: 2em 1em;
        }

        .top-bar {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap; /* stack on mobile */
            gap: 10px;
            margin-bottom: 15px;
            padding: 10px;
        }

        .top-bar .heading {
            flex: 1 1 100%;
            text-align: center;
            font-size: 22px;
            font-weight: 600;
            margin: 5px 0;
        }

        .month-nav {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }
        .calendar-container {
         overflow-x: scroll;
        }
        /* Make the month title centered like the main heading and buttons */
        .month-nav .calendar-heading {
            order: 2;
            flex: 1 1 100%;
            text-align: center;
            margin: 0;
            font-size: 20px;
            font-weight: 600;
        }

        .calendar-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .calendar-table {
            min-width: 700px; /* ensures horizontal scroll */
            background: #fff;
            border-radius: 6px;
            overflow: hidden;
        }

        .calendar-caption { /* no longer used, but harmless if left */
            text-align: center;
            padding: 10px;
        }

        .calendar-table th {
            position: sticky;
            top: 0;
            background: #f4f4f4;
            z-index: 2;
            text-align: center;
            font-weight: 600;
        }

        .calendar-table td {
            vertical-align: top;
            padding: 8px;
            min-width: 100px;
        }

        .calendar-table h4 {
            margin-top: 0;
            font-size: 14px;
            font-weight: 600;
        }

        td.today { background: #fff8dc; }
        td.booked { background: #ffeaea; }
        td.available { background: #eaffea; }
        td.past { background: #f5f5f5; color: #999; }

        @media (max-width: 768px) {
            .top-bar { flex-direction: column; align-items: center; }
            .top-bar .heading { font-size: 18px; }
            .calendar-table td { min-width: 80px; padding: 6px; }
        }
    </style>
</head>
<body>
<div class="container-fluid p-0">
     <a href="index.php" class="home-button">
            <span class="glyphicon glyphicon-home"></span> Home
     </a>

    <div class="top-bar">
        <h2 class="heading">Pick Your Event Date</h2>

        <div class="month-nav">
            <!-- Buttons (row 1 on mobile) -->
            <a class="btn btn-sm btn-success" href="?month=<?= $prevMonth ?>&year=<?= $prevYear ?>">Previous</a>
            <a class="btn btn-sm btn-danger"  href="?month=<?= (int)date('n') ?>&year=<?= (int)date('Y') ?>">Today</a>
            <a class="btn btn-sm btn-primary" href="?month=<?= $nextMonth ?>&year=<?= $nextYear ?>">Next</a>

            <h3 class="calendar-heading"><?= date('F Y', mktime(0, 0, 0, $activeMonth, 1, $activeYear)) ?></h3>
        </div>
    </div>

    <div class="row">
        <div class="col-md-12 d-flex align-items-center justify-content-center">
            <?php
                echo build_calendar($activeMonth, $activeYear);
            ?>
        </div>
    </div>
</div>
</body>
</html>
