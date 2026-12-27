
<?php
session_start();
include 'config.php';

if (!isset($_SESSION['UserID']) || $_SESSION['Role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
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

if ($result->num_rows == 0) {
    header("Location: manage_tournament.php");
    exit();
}

$tournament = $result->fetch_assoc();
$stmt->close();

// Update tournament
if (isset($_POST['update'])) {

    $name = trim($_POST['TournamentName'] ?? '');
    $game = trim($_POST['GameName'] ?? '');
    $date = trim($_POST['TournamentDate'] ?? '');
    $time = trim($_POST['StartTime'] ?? '');
    $prize = trim($_POST['PrizePool'] ?? '');
    $fee = trim($_POST['EntryFee'] ?? '');
    $players = trim($_POST['MaxPlayers'] ?? '');
    $status = trim($_POST['Status'] ?? '');

    $allowed_status = [
        'Upcoming',
        'Ongoing',
        'Completed',
        'Cancelled'
    ];

    // Required field validation
    if (
        $name === '' || $game === '' || $date === '' ||
        $time === '' || $prize === '' || $fee === '' ||
        $players === '' || $status === ''
    ) {
        $message = "Please fill all required fields.";
    }

    // Tournament name validation
    elseif (strlen($name) < 3 || strlen($name) > 100) {
        $message = "Tournament name must be between 3 and 100 characters.";
    }

    // Game name validation
    elseif (strlen($game) < 2 || strlen($game) > 100) {
        $message = "Game name must be between 2 and 100 characters.";
    }

    // Date validation
    elseif (
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ||
        !checkdate(
            (int)substr($date, 5, 2),
            (int)substr($date, 8, 2),
            (int)substr($date, 0, 4)
        )
    ) {
        $message = "Please enter a valid tournament date.";
    }

    // Time validation
    elseif (!preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $time)) {
        $message = "Please enter a valid start time.";
    }

    // Prize pool validation
    elseif (
        !is_numeric($prize) ||
        !is_finite((float)$prize) ||
        (float)$prize < 0 ||
        (float)$prize > 999999999
    ) {
        $message = "Please enter a valid non-negative prize pool.";
    }

    // Entry fee validation
    elseif (
        !is_numeric($fee) ||
        !is_finite((float)$fee) ||
        (float)$fee < 0 ||
        (float)$fee > 999999999
    ) {
        $message = "Please enter a valid non-negative entry fee.";
    }

    // Maximum players validation
    elseif (
        !ctype_digit((string)$players) ||
        (int)$players < 2 ||
        (int)$players > 32
    ) {
        $message = "Maximum players must be between 2 and 32.";
    }

    // Status validation
    elseif (!in_array($status, $allowed_status, true)) {
        $message = "Invalid tournament status.";
    }

    else {

        $prize = (float)$prize;
        $fee = (float)$fee;
        $players = (int)$players;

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

        if ($stmt->execute()) {
            header("Location: manage_tournament.php");
            exit();
        } else {
            $message = "Failed to update tournament.";
        }

        $stmt->close();
    }

    // Preserve entered values after validation errors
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

    <?php if ($message !== '') { ?>
        <div class="error">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="POST">

        <label>Tournament Name</label>
        <input type="text" name="TournamentName"
        value="<?= htmlspecialchars($tournament['TournamentName']); ?>">

        <label>Game Name</label>
        <input type="text" name="GameName"
        value="<?= htmlspecialchars($tournament['GameName']); ?>">

        <label>Tournament Date</label>
        <input type="date" name="TournamentDate"
        value="<?= htmlspecialchars($tournament['TournamentDate']); ?>">

        <label>Start Time</label>
        <input type="time" name="StartTime"
        value="<?= htmlspecialchars(substr($tournament['StartTime'], 0, 5)); ?>">

        <label>Prize Pool (NPR)</label>
        <input type="number" name="PrizePool" step="0.01"
        value="<?= htmlspecialchars($tournament['PrizePool']); ?>">

        <label>Entry Fee (NPR)</label>
        <input type="number" name="EntryFee" step="0.01"
        value="<?= htmlspecialchars($tournament['EntryFee']); ?>">

        <label>Maximum Players</label>
        <input type="number" name="MaxPlayers"
        value="<?= htmlspecialchars($tournament['MaxPlayers']); ?>">

        <label>Status</label>
        <select name="Status">
            <?php
            foreach ($allowed_status as $s) {
                $selected = ($tournament['Status'] == $s) ? 'selected' : '';
                echo "<option value='" . htmlspecialchars($s) . "' $selected>"
                    . htmlspecialchars($s) . "</option>";
            }
            ?>
        </select>

        <div class="buttons">
            <button type="submit" name="update">
                Update Tournament
            </button>

            <a href="manage_tournament.php" class="cancel-btn">
                Cancel
            </a>
        </div>

    </form>
</div>

<style>
.container {
    padding: 30px;
    color: white;
    max-width: 700px;
}

.container label {
    display: block;
    margin-top: 15px;
}

.container input,
.container select {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    background: #222;
    color: white;
    border: 1px solid #444;
    border-radius: 5px;
    box-sizing: border-box;
}

.container button {
    margin-top: 20px;
    padding: 12px 20px;
    background: #c9a84c;
    color: black;
    border: none;
    cursor: pointer;
    font-weight: bold;
    border-radius: 5px;
}

.cancel-btn {
    display: inline-block;
    margin-left: 10px;
    padding: 12px 20px;
    background: #444;
    color: white;
    text-decoration: none;
    border-radius: 5px;
}

.error {
    background: #5c1f1f;
    color: #ffb3b3;
    border: 1px solid #e53935;
    padding: 12px;
    border-radius: 5px;
    margin-bottom: 20px;
}

.buttons {
    display: flex;
    gap: 10px;
    align-items: center;
}
</style>
</body>
</html>
