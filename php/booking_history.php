
<?php
session_start();
include 'config.php';

// Admin access protection
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'admin'){
    header("Location: login.php");
    exit();
}

// Fetch all booking records
$sql = "
    SELECT 
        booking.BookingID,
        booking.BookingDate,
        booking.StartTime,
        booking.Duration,
        booking.Status,
        user.FullName,
        console.ConsoleName
    FROM booking
    JOIN user ON booking.UserID = user.UserID
    LEFT JOIN console ON booking.ConsoleID = console.ConsoleID
    ORDER BY booking.BookingID DESC
";

$result = mysqli_query($conn, $sql);
?>

<?php include 'admin_header.php'; ?>

<h1>Booking History</h1>
<p>View all customer booking records.</p>

<table>
    <tr>
        <th>Booking ID</th>
        <th>Customer</th>
        <th>Console</th>
        <th>Date</th>
        <th>Start Time</th>
        <th>Players</th>
        <th>Status</th>
    </tr>

    <?php if($result && mysqli_num_rows($result) > 0){ ?>

        <?php while($row = mysqli_fetch_assoc($result)){ ?>

        <tr>
            <td>
                <?php echo htmlspecialchars($row['BookingID']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['FullName']); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['ConsoleName'] ?? 'Unknown'); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['BookingDate']); ?>
            </td>

            <td>
                <?php echo date("h:i A", strtotime($row['StartTime'])); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row['Duration']); ?>
            </td>

            <td>
                <?php
                $status = $row['Status'];

                if($status == 'Approved'){
                    echo "<span style='color:#4caf50;'>Approved</span>";
                }
                elseif($status == 'Pending'){
                    echo "<span style='color:#ffc107;'>Pending</span>";
                }
                elseif($status == 'Cancelled'){
                    echo "<span style='color:#f44336;'>Cancelled</span>";
                }
                else{
                    echo htmlspecialchars($status);
                }
                ?>
            </td>
        </tr>

        <?php } ?>

    <?php } else { ?>

        <tr>
            <td colspan="7">No booking records found.</td>
        </tr>

    <?php } ?>

</table>

</div>
</body>
</html>
