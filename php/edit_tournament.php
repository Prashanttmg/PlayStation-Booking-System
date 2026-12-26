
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

$id = (int)$_GET['id'];
$message = "";

// Fetch tournament details
$stmt = $conn->prepare(
    "SELECT * FROM tournament WHERE TournamentID = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    header("Location: manage_tournament.php");
    exit();
}

$tournament = $result->fetch_assoc();

// Update tournament
if(isset($_POST['update'])){

    $name = trim($_POST['TournamentName'] ?? '');
    $game = trim($_POST['GameName'] ?? '');
    $date = trim($_POST['TournamentDate'] ?? '');
    $time = trim($_POST['StartTime'] ?? '');
    $prize = trim($_POST['PrizePool'] ?? '');
    $fee = trim($_POST['EntryFee'] ?? '');
    $players = trim($_POST['MaxPlayers'] ?? '');
    $status = trim($_POST['Status'] ?? '');

    $allowed_status = ['Upcoming', 'Ongoing', 'Completed', 'Cancelled'];

    if(
        $name == '' || $game == '' || $date == '' ||
        $time == '' || $prize == '' || $fee == '' ||
        $players == '' || $status == ''
    ){
        $message = "All fields are required.";
    }
    elseif(
        !is_numeric($prize) || $prize < 0 ||
        !is_numeric($fee) || $fee < 0
    ){
        $message = "Prize pool and entry fee must be valid amounts.";
    }
    elseif(!ctype_digit($players) || (int)$players < 1){
        $message = "Maximum players must be at least 1.";
    }
    elseif(!in_array($status, $allowed_status, true)){
        $message = "Invalid tournament status.";
    }
    else{
        $dateObj = DateTime::createFromFormat('!Y-m-d', $date);

        if(!$dateObj || $dateObj->format('Y-m-d') !== $date){
            $message = "Invalid tournament date.";
        }
        else{
            $timeObj = DateTime::createFromFormat('!H:i', $time);

            if(!$timeObj || $timeObj->format('H:i') !== $time){
                $message = "Invalid tournament time.";
            }
            else{
                $stmt = $conn->prepare("
                    UPDATE tournament
                    SET TournamentName = ?,
                        GameName = ?,
                        TournamentDate = ?,
                        StartTime = ?,
                        PrizePool = ?,
                        EntryFee = ?,
                        MaxPlayers = ?,
                        Status = ?
                    WHERE TournamentID = ?
                ");

                $prize = (float)$prize;
                $fee = (float)$fee;
                $players = (int)$players;

                $stmt->bind_param(
                    "ssssddisi",
                    $name,
                    $game,
                    $date,
                    $time,
                    $prize,
                    $fee,
                    $players,
                    $status,
                    $id
                );

                if($stmt->execute()){
                    header("Location: manage_tournament.php");
                    exit();
                }
                else{
                    $message = "Failed to update tournament.";
                }
            }
        }
    }

    // Keep entered values if validation fails
    $tournament['TournamentName'] = $name;
    $tournament['GameName'] = $game;
    $tournament['TournamentDate'] = $date;
    $tournament['StartTime'] = $time;
    $tournament['PrizePool'] = $prize;
    $tournament['EntryFee'] = $fee;
    $tournament['MaxPlayers'] = $players;
    $tournament['Status'] = $status;
}
?>

<?php include 'admin_header.php'; ?>

<div class="container">

    <h1>Edit Tournament</h1>

    <?php if($message != ''){ ?>
        <p class="error">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Tournament Name</label>
        <input type="text" name="TournamentName"
        value="<?php echo htmlspecialchars($tournament['TournamentName']); ?>"
        required>

        <label>Game Name</label>
        <input type="text" name="GameName"
        value="<?php echo htmlspecialchars($tournament['GameName']); ?>"
        required>

        <label>Tournament Date</label>
        <input type="date" name="TournamentDate"
        value="<?php echo htmlspecialchars($tournament['TournamentDate']); ?>"
        required>

        <label>Start Time</label>
        <input type="time" name="StartTime"
        value="<?php echo htmlspecialchars(substr($tournament['StartTime'], 0, 5)); ?>"
        required>

        <label>Prize Pool (Rs)</label>
        <input type="number" name="PrizePool" min="0" step="0.01"
        value="<?php echo htmlspecialchars($tournament['PrizePool']); ?>"
        required>

        <label>Entry Fee (Rs)</label>
        <input type="number" name="EntryFee" min="0" step="0.01"
        value="<?php echo htmlspecialchars($tournament['EntryFee']); ?>"
        required>

        <label>Maximum Players</label>
        <input type="number" name="MaxPlayers" min="1"
        value="<?php echo htmlspecialchars($tournament['MaxPlayers']); ?>"
        required>

        <label>Status</label>
        <select name="Status" required>
            <?php
            $statuses = ['Upcoming', 'Ongoing', 'Completed', 'Cancelled'];

            foreach($statuses as $status){
                $selected = ($tournament['Status'] == $status) ? 'selected' : '';
                echo "<option value='$status' $selected>$status</option>";
            }
            ?>
        </select>

        <button type="submit" name="update">Update Tournament</button>

        <a href="manage_tournament.php" class="cancel-btn">
            Cancel
        </a>

    </form>
</div>

<style>
.container{
    padding:30px;
    color:white;
    max-width:700px;
}
.container label{
    display:block;
    margin-top:15px;
}
.container input,
.container select{
    width:100%;
    padding:12px;
    margin-top:5px;
    background:#222;
    color:white;
    border:1px solid #444;
    border-radius:5px;
    box-sizing:border-box;
}
.container button{
    margin-top:20px;
    padding:12px 20px;
    background:#c9a84c;
    border:none;
    cursor:pointer;
    font-weight:bold;
}
.cancel-btn{
    display:inline-block;
    margin-left:10px;
    padding:12px 20px;
    background:#444;
    color:white;
    text-decoration:none;
}
.error{
    color:#ff6b6b;
}
</style>

</div>
</body>
</html>
