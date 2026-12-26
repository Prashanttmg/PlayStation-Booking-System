
<?php
session_start();
include 'config.php';

if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'admin'){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['id']) || !ctype_digit($_GET['id'])){
    header("Location: manage_tournament.php");
    exit();
}

$tournament_id = (int)$_GET['id'];

// Fetch tournament information
$stmt = $conn->prepare("
    SELECT TournamentName, GameName, TournamentDate,
           StartTime, MaxPlayers
    FROM tournament
    WHERE TournamentID = ?
");

$stmt->bind_param("i", $tournament_id);
$stmt->execute();

$tournament_result = $stmt->get_result();

if($tournament_result->num_rows == 0){
    header("Location: manage_tournament.php");
    exit();
}

$tournament = $tournament_result->fetch_assoc();

// Fetch participants
$stmt = $conn->prepare("
    SELECT user.UserID, user.FullName, user.Email, user.Phone
    FROM tournament_participants
    JOIN user
    ON tournament_participants.UserID = user.UserID
    WHERE tournament_participants.TournamentID = ?
    ORDER BY user.UserID DESC
");

$stmt->bind_param("i", $tournament_id);
$stmt->execute();

$result = $stmt->get_result();

$participant_count = $result->num_rows;
?>

<?php include 'admin_header.php'; ?>

<div class="container">

    <h1>Tournament Participants</h1>

    <div class="tournament-info">
        <h2>
            <?php echo htmlspecialchars($tournament['TournamentName']); ?>
        </h2>

        <p>
            <strong>Game:</strong>
            <?php echo htmlspecialchars($tournament['GameName']); ?>
        </p>

        <p>
            <strong>Date:</strong>
            <?php echo htmlspecialchars($tournament['TournamentDate']); ?>
        </p>

        <p>
            <strong>Time:</strong>
            <?php echo date("h:i A", strtotime($tournament['StartTime'])); ?>
        </p>

        <p>
            <strong>Maximum Players:</strong>
            <?php echo htmlspecialchars($tournament['MaxPlayers']); ?>
        </p>

        <p>
            <strong>Registered Participants:</strong>
            <?php echo $participant_count; ?>
        </p>
    </div>

    <h2>Participant List</h2>

    <table>
        <tr>
            <th>User ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>

        <?php if($participant_count > 0){ ?>

            <?php while($row = $result->fetch_assoc()){ ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($row['UserID']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['FullName']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['Email']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['Phone'] ?? 'Not Provided'); ?>
                </td>
            </tr>

            <?php } ?>

        <?php } else { ?>

            <tr>
                <td colspan="4">No participants have joined this tournament yet.</td>
            </tr>

        <?php } ?>

    </table>

    <a href="manage_tournament.php" class="back-btn">
        Back to Tournaments
    </a>

</div>

<style>
.container{
    padding:30px;
    color:white;
}
.tournament-info{
    background:#1b1b1b;
    padding:20px;
    margin:20px 0;
    border-left:4px solid #c9a84c;
    border-radius:5px;
}
.tournament-info h2{
    color:#c9a84c;
}
table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}
th,td{
    border:1px solid #c9a84c;
    padding:12px;
    text-align:center;
}
th{
    background:#c9a84c;
    color:black;
}
.back-btn{
    display:inline-block;
    margin-top:20px;
    padding:10px 15px;
    background:#c9a84c;
    color:black;
    text-decoration:none;
    border-radius:5px;
}
</style>

</div>
</body>
</html>
