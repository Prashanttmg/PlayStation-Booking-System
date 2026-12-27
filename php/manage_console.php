
<?php
session_start();
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Admin authentication
if (
    !isset($_SESSION['UserID']) ||
    !isset($_SESSION['Role']) ||
    $_SESSION['Role'] !== 'admin'
) {
    header("Location: login.php");
    exit();
}

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$message = "";

// Image upload function
function uploadConsoleImage($file) {

    if ($file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Image upload failed.");
    }

    if ($file['size'] > 3 * 1024 * 1024) {
        throw new Exception("Image must be smaller than 3 MB.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    if (!isset($allowed[$mime])) {
        throw new Exception("Only JPG, PNG and WEBP images are allowed.");
    }

    $folder = __DIR__ . '/images/consoles/';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!move_uploaded_file($file['tmp_name'], $folder . $filename)) {
        throw new Exception("Could not save image.");
    }

    return 'images/consoles/' . $filename;
}

// Handle form actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $message = "Invalid request. Refresh and try again.";
    } else {

        $action = $_POST['action'] ?? '';

        try {

            // ADD OR EDIT CONSOLE
            if ($action === 'save_console') {

                $id = (int)($_POST['console_id'] ?? 0);
                $name = trim($_POST['console_name'] ?? '');
                $price = trim($_POST['price'] ?? '');
                $players = trim($_POST['max_players'] ?? '');
                $availability = $_POST['availability'] ?? '';

                if (strlen($name) < 2 || strlen($name) > 50) {
                    throw new Exception("Console name must be 2-50 characters.");
                }

                if (!is_numeric($price) || $price < 0 || $price > 99999999) {
                    throw new Exception("Enter a valid console price.");
                }

                if (!ctype_digit($players) || (int)$players < 1 || (int)$players > 20) {
                    throw new Exception("Maximum players must be between 1 and 20.");
                }

                if (!in_array($availability, ['Available', 'Unavailable'], true)) {
                    throw new Exception("Invalid availability.");
                }

                $stmt = $conn->prepare(
                    "SELECT ImagePath FROM console WHERE ConsoleID = ?"
                );
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $oldConsole = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if ($id > 0 && !$oldConsole) {
                    throw new Exception("Console not found.");
                }

                $imagePath = $oldConsole['ImagePath'] ?? null;
                $newImage = uploadConsoleImage($_FILES['image']);

                if ($newImage !== null) {
                    $imagePath = $newImage;
                }

                if ($id > 0) {

                    $stmt = $conn->prepare("
                        UPDATE console
                        SET ConsoleName = ?,
                            PricePerHour = ?,
                            Availability = ?,
                            ImagePath = ?,
                            MaxPlayers = ?
                        WHERE ConsoleID = ?
                    ");

                    $price = (float)$price;
                    $players = (int)$players;

                    $stmt->bind_param(
                        "sdssii",
                        $name,
                        $price,
                        $availability,
                        $imagePath,
                        $players,
                        $id
                    );

                    $stmt->execute();
                    $stmt->close();

                    // Remove replaced image
                    if ($newImage && !empty($oldConsole['ImagePath'])
                        && strpos($oldConsole['ImagePath'], 'images/consoles/') === 0) {

                        $oldFile = __DIR__ . '/' . $oldConsole['ImagePath'];

                        if (is_file($oldFile)) {
                            unlink($oldFile);
                        }
                    }

                    $message = "Console updated successfully.";

                } else {

                    $stmt = $conn->prepare("
                        INSERT INTO console
                        (ConsoleName, PricePerHour, Availability, ImagePath, MaxPlayers)
                        VALUES (?, ?, ?, ?, ?)
                    ");

                    $price = (float)$price;
                    $players = (int)$players;

                    $stmt->bind_param(
                        "sdssi",
                        $name,
                        $price,
                        $availability,
                        $imagePath,
                        $players
                    );

                    $stmt->execute();
                    $stmt->close();

                    $message = "Console added successfully.";
                }
            }

            // DELETE CONSOLE
            elseif ($action === 'delete_console') {

                $id = (int)($_POST['console_id'] ?? 0);

                if ($id <= 0) {
                    throw new Exception("Invalid console ID.");
                }

                // Do not delete consoles that have booking records
                $stmt = $conn->prepare(
                    "SELECT COUNT(*) AS total FROM booking WHERE ConsoleID = ?"
                );

                $stmt->bind_param("i", $id);
                $stmt->execute();

                $count = $stmt->get_result()->fetch_assoc()['total'];
                $stmt->close();

                if ($count > 0) {
                    throw new Exception(
                        "This console has booking records. Set it to Unavailable instead."
                    );
                }

                $stmt = $conn->prepare(
                    "SELECT ImagePath FROM console WHERE ConsoleID = ?"
                );

                $stmt->bind_param("i", $id);
                $stmt->execute();

                $console = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                if (!$console) {
                    throw new Exception("Console not found.");
                }

                $stmt = $conn->prepare(
                    "DELETE FROM console WHERE ConsoleID = ?"
                );

                $stmt->bind_param("i", $id);
                $stmt->execute();
                $stmt->close();

                if (!empty($console['ImagePath'])
                    && strpos($console['ImagePath'], 'images/consoles/') === 0) {

                    $file = __DIR__ . '/' . $console['ImagePath'];

                    if (is_file($file)) {
                        unlink($file);
                    }
                }

                $message = "Console deleted successfully.";
            }

            // ADD TIME SLOT
            elseif ($action === 'add_slot') {

                $id = (int)($_POST['console_id'] ?? 0);
                $time = $_POST['start_time'] ?? '';

                $date = DateTime::createFromFormat('!H:i', $time);

                if (!$date || $date->format('H:i') !== $time) {
                    throw new Exception("Invalid time slot.");
                }

                $stmt = $conn->prepare(
                    "INSERT INTO console_time_slots (ConsoleID, StartTime)
                     SELECT ConsoleID, ? FROM console WHERE ConsoleID = ?"
                );

                $formattedTime = $time . ':00';

                $stmt->bind_param("si", $formattedTime, $id);
                $stmt->execute();

                if ($stmt->affected_rows !== 1) {
                    throw new Exception("Console not found or slot could not be added.");
                }

                $stmt->close();

                $message = "Time slot added successfully.";
            }

            // DELETE TIME SLOT
            elseif ($action === 'delete_slot') {

                $slotId = (int)($_POST['slot_id'] ?? 0);

                $stmt = $conn->prepare(
                    "DELETE FROM console_time_slots WHERE SlotID = ?"
                );

                $stmt->bind_param("i", $slotId);
                $stmt->execute();

                $message = $stmt->affected_rows === 1
                    ? "Time slot deleted successfully."
                    : "Time slot not found.";

                $stmt->close();
            }

            else {
                throw new Exception("Invalid action.");
            }

        } catch (Throwable $e) {
            $message = $e->getMessage();
        }
    }
}

// Edit console data
$editConsole = null;

if (isset($_GET['edit']) && ctype_digit($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM console WHERE ConsoleID = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $editConsole = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

// Fetch consoles
$consoles = $conn->query(
    "SELECT * FROM console ORDER BY ConsoleID DESC"
);

include 'admin_header.php';
?>

<div class="manage-container">

    <h1>Manage Consoles</h1>
    <p class="subtitle">Add, edit and manage your gaming consoles.</p>

    <?php if ($message !== '') { ?>
        <div class="message">
            <?= htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <!-- ADD / EDIT FORM -->

    <div class="console-form">

        <h2><?= $editConsole ? 'Edit Console' : 'Add New Console'; ?></h2>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="csrf_token"
                value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

            <input type="hidden" name="action" value="save_console">

            <input type="hidden" name="console_id"
                value="<?= (int)($editConsole['ConsoleID'] ?? 0); ?>">

            <label>Console Name</label>
            <input type="text" name="console_name"
                maxlength="50"
                required
                value="<?= htmlspecialchars($editConsole['ConsoleName'] ?? ''); ?>">

            <label>Price Per Hour (NPR)</label>
            <input type="number" name="price"
                min="0" step="0.01" required
                value="<?= htmlspecialchars($editConsole['PricePerHour'] ?? ''); ?>">

            <label>Maximum Players</label>
            <input type="number" name="max_players"
                min="1" max="20" required
                value="<?= htmlspecialchars($editConsole['MaxPlayers'] ?? '4'); ?>">

            <label>Availability</label>
            <select name="availability">
                <option value="Available"
                    <?= ($editConsole['Availability'] ?? '') === 'Available' ? 'selected' : ''; ?>>
                    Available
                </option>

                <option value="Unavailable"
                    <?= ($editConsole['Availability'] ?? '') === 'Unavailable' ? 'selected' : ''; ?>>
                    Unavailable
                </option>
            </select>

            <label>Console Image</label>
            <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

            <?php if (!empty($editConsole['ImagePath'])) { ?>
                <p>Current image:</p>
                <img class="preview"
                    src="<?= htmlspecialchars($editConsole['ImagePath']); ?>"
                    alt="Console image">
            <?php } ?>

            <button type="submit" class="save-btn">
                <?= $editConsole ? 'Update Console' : 'Add Console'; ?>
            </button>

            <?php if ($editConsole) { ?>
                <a href="manage_console.php" class="back-btn">Cancel Edit</a>
            <?php } ?>

        </form>

    </div>

    <!-- CONSOLE LIST -->

    <h2 class="section-title">Existing Consoles</h2>

    <div class="console-grid">

        <?php while ($console = $consoles->fetch_assoc()) { ?>

            <div class="console-card">

                <?php if (!empty($console['ImagePath'])) { ?>

                    <img src="<?= htmlspecialchars($console['ImagePath']); ?>"
                        alt="<?= htmlspecialchars($console['ConsoleName']); ?>">

                <?php } else { ?>

                    <div class="no-image">No Image</div>

                <?php } ?>

                <div class="console-info">

                    <h3><?= htmlspecialchars($console['ConsoleName']); ?></h3>

                    <p>Price: NPR <?= number_format($console['PricePerHour'], 2); ?>/hour</p>

                    <p>Maximum Players: <?= (int)$console['MaxPlayers']; ?></p>

                    <p>
                        Status:
                        <?= htmlspecialchars($console['Availability']); ?>
                    </p>

                    <a class="edit-btn"
                        href="manage_console.php?edit=<?= (int)$console['ConsoleID']; ?>">
                        Edit Console
                    </a>

                    <form method="POST"
                        onsubmit="return confirm('Delete this console?');">

                        <input type="hidden" name="csrf_token"
                            value="<?= htmlspecialchars($_SESSION['csrf_token']); ?>">

                        <input type="hidden" name="action" value="delete_console">

                        <input type="hidden" name="console_id"
                            value="<?= (int)$console['ConsoleID']; ?>">

                        <button class="delete-btn" type="submit">
                            Delete Console
                        </button>

                    </form>

                </div>

            </div>

        <?php } ?>

    </div>

</div>

<style>
.manage-container {
    padding: 30px;
    color: white;
}

.manage-container h1 {
    color: #c9a84c;
}

.subtitle {
    color: #aaa;
    margin-bottom: 25px;
}

.console-form {
    background: #1b1b1b;
    border: 1px solid #333;
    border-radius: 10px;
    padding: 25px;
    max-width: 650px;
    margin-bottom: 40px;
}

.console-form h2,
.section-title {
    color: #c9a84c;
    margin-bottom: 20px;
}

.console-form label {
    display: block;
    margin: 15px 0 7px;
}

.console-form input,
.console-form select,
.add-slot-form input {
    width: 100%;
    padding: 12px;
    background: #222;
    color: white;
    border: 1px solid #444;
    border-radius: 5px;
    box-sizing: border-box;
}

.preview {
    display: block;
    width: 150px;
    margin-top: 10px;
    border-radius: 8px;
}

.save-btn,
.slot-btn {
    background: #c9a84c;
    color: black;
    padding: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 18px;
}

.save-btn {
    width: 100%;
}

.back-btn,
.edit-btn {
    display: inline-block;
    background: #444;
    color: white;
    padding: 10px;
    border-radius: 5px;
    text-decoration: none;
    margin-top: 10px;
}

.console-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 25px;
}

.console-card {
    background: #1b1b1b;
    border: 1px solid #333;
    border-radius: 10px;
    overflow: hidden;
}

.console-card > img {
    width: 100%;
    height: 190px;
    object-fit: cover;
}

.no-image {
    height: 190px;
    display: grid;
    place-items: center;
    color: #aaa;
}

.console-info {
    padding: 18px;
}

.console-info h3 {
    color: #c9a84c;
}

.console-info p {
    color: #ccc;
}

.delete-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
    margin-top: 10px;
}

.slots {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin: 12px 0;
}

.slot {
    display: flex;
    align-items: center;
    gap: 5px;
    background: #333;
    padding: 7px 9px;
    border-radius: 5px;
}

.remove-slot {
    background: #dc3545;
    color: white;
    border: none;
    cursor: pointer;
    border-radius: 3px;
}

.add-slot-form {
    margin-top: 20px;
}

.message {
    background: #292929;
    border-left: 4px solid #c9a84c;
    padding: 14px;
    margin-bottom: 20px;
}

@media(max-width: 600px) {
    .manage-container {
        padding: 15px;
    }
}
</style>

</body>
</html>
