
<?php
session_start();
include 'config.php';

// Check login
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$userid = $_SESSION['UserID'];

// Fetch only the logged-in user's bookings
$stmt = $conn->prepare("
    SELECT 
        b.BookingID,
        b.BookingDate,
        b.StartTime,
        b.Duration,
        b.Status,
        b.ConsoleID,
        c.ConsoleName,
        c.PricePerHour
    FROM booking b
    JOIN console c ON b.ConsoleID = c.ConsoleID
    WHERE b.UserID = ?
    ORDER BY b.BookingDate DESC, b.StartTime DESC
");

$stmt->bind_param("i", $userid);
$stmt->execute();

$result = $stmt->get_result();
?>

<?php include 'header.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Bookings | Namuz PlayStation</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            background: #111;
            color: white;
            font-family: 'Poppins', sans-serif;
        }
        html, body {
            min-height: 100%;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .booking-container {
            flex: 1;
            width: 100%;
            max-width: 1200px;
            margin: 130px auto 60px;
            padding: 25px;
        }

        .booking-container h1 {
            text-align: center;
            color: #c9a84c;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #aaa;
            margin-bottom: 35px;
        }

        .table-container {
            overflow-x: auto;
            background: #1b1b1b;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 750px;
        }

        th {
            background: #c9a84c;
            color: #111;
            padding: 15px;
            text-align: center;
        }

        td {
            padding: 15px;
            text-align: center;
            border-bottom: 1px solid #333;
            color: #ddd;
        }

        tr:hover {
            background: #292929;
        }

        .status {
            padding: 6px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .Pending {
            background: #66521c;
            color: #ffe08a;
        }

        .Approved {
            background: #174d2c;
            color: #7dffa8;
        }

        .Cancelled {
            background: #632626;
            color: #ff9999;
        }

        .empty {
            text-align: center;
            padding: 50px 15px;
            color: #aaa;
        }

        .book-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background: #c9a84c;
            color: black;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
        }

        .book-btn:hover {
            background: #e2c36c;
        }

        .booking-id {
            color: #c9a84c;
            font-weight: 600;
        }

        @media(max-width: 600px) {
            .booking-container {
                padding: 12px;
            }

            .table-container {
                padding: 10px;
            }
        }
    </style>
</head>

<body>

<div class="booking-container">

    <h1>MY BOOKINGS</h1>

    <p class="subtitle">
        View and track your PlayStation reservations.
    </p>

    <?php if ($result->num_rows > 0) { ?>

        <div class="table-container">

            <table>
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Console</th>
                        <th>Date</th>
                        <th>Start Time</th>
                        <th>Duration</th>
                        <th>Price / Hour</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <tr>
                        <td class="booking-id">
                            #<?php echo $row['BookingID']; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['ConsoleName']); ?>
                        </td>

                        <td>
                            <?php echo date('d M Y', strtotime($row['BookingDate'])); ?>
                        </td>

                        <td>
                            <?php echo date('h:i A', strtotime($row['StartTime'])); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars($row['Duration']); ?> Hour(s)
                        </td>

                        <td>
                            NPR <?php echo number_format((float)$row['PricePerHour'], 2); ?>
                        </td>

                        <td>
                            <span class="status <?php echo htmlspecialchars($row['Status']); ?>">
                                <?php echo htmlspecialchars($row['Status']); ?>
                            </span>
                        </td>
                    </tr>

                <?php } ?>

                </tbody>
            </table>

        </div>

    <?php } else { ?>

        <div class="empty">

            <h2>No Bookings Found!</h2>

            <p>You haven't made any PlayStation reservations yet.</p>

            <a href="booking.php" class="book-btn">
                BOOK NOW
            </a>

        </div>

    <?php } ?>

</div>

<?php include 'myfooter.php'; ?>

</body>
</html>

<?php
$stmt->close();
?>
