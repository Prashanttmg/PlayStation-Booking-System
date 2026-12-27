
<?php
session_start();
include 'config.php';

if(!isset($_SESSION['UserID']) || $_SESSION['Role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(isset($_GET['delete'])){

    $id = intval($_GET['delete']);

    // Prevent deleting own admin account
    if($id == $_SESSION['UserID']){
        echo "<script>
            alert('You cannot delete your own admin account.');
            window.location='manage_users.php';
        </script>";
        exit();
    }

    // Check if user has any booking
    $bookingCheck = mysqli_prepare(
        $conn,
        "SELECT BookingID FROM booking WHERE UserID = ? LIMIT 1"
    );

    mysqli_stmt_bind_param($bookingCheck, "i", $id);
    mysqli_stmt_execute($bookingCheck);
    $bookingResult = mysqli_stmt_get_result($bookingCheck);

    // Check if user participates in any tournament
    $tournamentCheck = mysqli_prepare(
        $conn,
        "SELECT TournamentID FROM tournament_participants
         WHERE UserID = ? LIMIT 1"
    );

    mysqli_stmt_bind_param($tournamentCheck, "i", $id);
    mysqli_stmt_execute($tournamentCheck);
    $tournamentResult = mysqli_stmt_get_result($tournamentCheck);

    $hasBooking = mysqli_num_rows($bookingResult) > 0;
    $hasTournament = mysqli_num_rows($tournamentResult) > 0;

    // Prevent deletion if user has booking or tournament participation
    if($hasBooking || $hasTournament){

        $message = "Cannot delete this user.";

        if($hasBooking && $hasTournament){
            $message .= "\\nUser has bookings and tournament participation.";
        }
        elseif($hasBooking){
            $message .= "\\nUser has an existing booking.";
        }
        elseif($hasTournament){
            $message .= "\\nUser has tournament participation.";
        }

        echo "<script>
            alert(" . json_encode($message) . ");
            window.location='manage_users.php';
        </script>";
        exit();
    }

    // Delete user only if no booking or tournament participation
    $delete = mysqli_prepare(
        $conn,
        "DELETE FROM user WHERE UserID = ?"
    );

    mysqli_stmt_bind_param($delete, "i", $id);

    if(mysqli_stmt_execute($delete)){
        echo "<script>
            alert('User deleted successfully.');
            window.location='manage_users.php';
        </script>";
    }else{
        echo "<script>
            alert('Failed to delete user.');
            window.location='manage_users.php';
        </script>";
    }

    exit();
}
?>

<?php include 'admin_header.php'; ?>

<div class="container">
    <h1>Manage Users</h1>

    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Role</th>
            <th>Action</th>
        </tr>

        <?php
        $result = mysqli_query(
            $conn,
            "SELECT * FROM user ORDER BY UserID DESC"
        );

        while($row = mysqli_fetch_assoc($result)){
        ?>

        <tr>
            <td><?= htmlspecialchars($row['UserID']); ?></td>
            <td><?= htmlspecialchars($row['FullName']); ?></td>
            <td><?= htmlspecialchars($row['Email']); ?></td>
            <td><?= htmlspecialchars($row['Phone']); ?></td>
            <td><?= htmlspecialchars($row['Role']); ?></td>

            <td>
                <?php if($row['UserID'] == $_SESSION['UserID']){ ?>
                    <span style="color:gray;">Your Account</span>
                <?php } else { ?>
                    <a href="?delete=<?= $row['UserID']; ?>"
                       onclick="return confirm('Are you sure you want to delete this user?')">
                        Delete
                    </a>
                <?php } ?>
            </td>
        </tr>

        <?php } ?>

    </table>
</div>

<style>
.container{
    padding:30px;
    color:white;
}

table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    border:1px solid #c9a84c;
    padding:12px;
}

th{
    background:#c9a84c;
    color:black;
}

a{
    color:red;
    text-decoration:none;
}

a:hover{
    color:#ff6666;
}
</style>
