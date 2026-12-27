<?php
session_start();
date_default_timezone_set('Asia/Kathmandu');
include 'config.php';

if(!isset($_SESSION['UserID'])){
    header("Location: login.php");
    exit();
}

if(isset($_POST['book'])){

    $userid = $_SESSION['UserID'];
    $console_id = trim($_POST['console_id'] ?? '');
    $booking_date = trim($_POST['booking_date'] ?? '');
    $start_time = trim($_POST['start_time'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    if(empty($console_id) || empty($booking_date) ||
       empty($start_time) || empty($duration)){

        echo "<script>alert('All fields are required');
        window.history.back();
        </script>";
        exit();
    }

    if(!ctype_digit($console_id) || $console_id <= 0){

        echo "<script>alert('Invalid console selection');
        window.history.back();
        </script>";
        exit();
    }

    $stmt = $conn->prepare(
        "SELECT ConsoleID FROM console WHERE ConsoleID = ?"
    );
    $stmt->bind_param("i", $console_id);
    $stmt->execute();

    if($stmt->get_result()->num_rows == 0){

        echo "<script>alert('Selected console does not exist');
        window.history.back();
        </script>";
        exit();
    }
    $date = DateTime::createFromFormat('!Y-m-d', $booking_date);

    if(!$date || $date->format('Y-m-d') != $booking_date){

        echo "<script>alert('Invalid booking date');
        window.history.back();
        </script>";
        exit();
    }


// Allowed booking time slots
$allowed_times = [
    "10:00:00",
    "11:00:00",
    "12:00:00",
    "13:00:00",
    "14:00:00",
    "15:00:00",
    "16:00:00",
    "17:00:00",
    "18:00:00",
    "19:00:00",
    "20:00:00"
];

// Validate selected time
if(!in_array($start_time, $allowed_times, true)){
    echo "<script>
        alert('Invalid time slot selected');
        window.history.back();
    </script>";
    exit();
}

// Prevent past dates
$today = date("Y-m-d");

if($booking_date < $today){
    echo "<script>
        alert('Past dates are not allowed');
        window.history.back();
    </script>";
    exit();
}

// Allow booking only within 21 days
$max_date = date("Y-m-d", strtotime("+21 days"));

if($booking_date > $max_date){
    echo "<script>
        alert('You can only book up to 21 days in advance.');
        window.history.back();
    </script>";
    exit();
}

// Prevent past and ongoing slots today
$current_time = date("H:i:s");

if($booking_date == $today && $start_time <= $current_time){
    echo "<script>
        alert('This slot has already started or is ongoing. Please select a future time.');
        window.history.back();
    </script>";
    exit();
}

    if(!ctype_digit($duration) ||
       (int)$duration < 1 || (int)$duration > 4){

        echo "<script>alert('Number of players must be between 1 and 4');
        window.history.back();
        </script>";
        exit();
    }

    $stmt = $conn->prepare("
        SELECT BookingID
        FROM booking
        WHERE ConsoleID = ?
        AND BookingDate = ?
        AND StartTime = ?
        AND Status IN ('Pending', 'Approved')
    ");

    $stmt->bind_param(
        "iss",
        $console_id,
        $booking_date,
        $start_time
    );

    $stmt->execute();
    $check = $stmt->get_result();

    if($check->num_rows > 0){

        echo "<script>
            alert('This console is already booked for the selected date and time.');
            window.history.back();
        </script>";
        exit();
    }

    // 8. Insert booking
    $status = "Pending";

    $stmt = $conn->prepare("
        INSERT INTO booking
        (UserID, ConsoleID, BookingDate, StartTime, Duration, Status)
        VALUES (?, ?, ?, ?, ?, ?)
    ");
    $stmt->bind_param(
        "iissis",
        $userid,
        $console_id,
        $booking_date,
        $start_time,
        $duration,
        $status
    );
    if($stmt->execute()){

        echo "<script>
            alert('Booking request submitted successfully. Waiting for admin approval.');
            window.location='booking.php';
        </script>";
        exit();
    }else{

        echo "<script>alert('Booking Failed');
        window.history.back();
        </script>";
        exit();
    }
}
?>

<?php include 'header.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now</title>
    <style>
        body{
            background:#111;
            color:white;
            font-family:Poppins,sans-serif;
        }

        .booking-container{
            width:60%;
            margin:120px auto 50px auto;
            background:#1b1b1b;
            padding:40px;
            border-radius:10px;
        }

        h2{
            color:#c9a84c;
            text-align:center;
            margin-bottom:30px;
        }

        label{
            display:block;
            margin-top:15px;
            margin-bottom:5px;
        }

        input,select{
            width:100%;
            padding:12px;
            background:#222;
            border:1px solid #444;
            color:white;
            border-radius:5px;
        }

        button{
            width:100%;
            margin-top:25px;
            padding:15px;
            background:#c9a84c;
            border:none;
            font-size:16px;
            font-weight:bold;
            cursor:pointer;
        }

        button:hover{
            opacity:0.9;
        }
        .booking-content{
            display:flex;
            gap:30px;
            align-items:center;
        }
        .form-section{
            width:55%;
        }
        .image-section{
            width:45%;
        }
        .image-section img{
            width:100%;
            height:350px;
            object-fit:cover;
            border-radius:10px;
            border:2px solid #c9a84c;
        }
    </style>
</head>
<body>

<div class="booking-container">
    <h2>BOOK YOUR SESSION</h2>
    <form action="" method="POST">

    <div class="booking-content">

        <div class="form-section">

            <select name="console_id" id="consoleSelect"
                onchange="changeConsoleImage()">

                <option value="">Select Console</option>

                <?php
                $console_result = mysqli_query(
                    $conn,
                    "SELECT ConsoleID, ConsoleName, ImagePath, MaxPlayers, Availability
                    FROM console
                    WHERE Availability = 'Available'
                    ORDER BY ConsoleID"
                );

                while($console = mysqli_fetch_assoc($console_result)) {

                    echo '<option
                        value="'.(int)$console['ConsoleID'].'"
                        data-image="'.htmlspecialchars($console['ImagePath'] ?? '', ENT_QUOTES).'"
                        data-max="'.(int)$console['MaxPlayers'].'"
                    >'.htmlspecialchars($console['ConsoleName']).'</option>';
                }
                ?>

            </select>

            <label>Date</label>
            <input type="date" name="booking_date">

            <label>Start Time</label>
            <select name="start_time">
                <option value="">Select Time</option>
                <option value="10:00:00">10:00 AM</option>
                <option value="11:00:00">11:00 AM</option>
                <option value="12:00:00">12:00 PM</option>
                <option value="13:00:00">1:00 PM</option>
                <option value="14:00:00">2:00 PM</option>
                <option value="15:00:00">3:00 PM</option>
                <option value="16:00:00">4:00 PM</option>
                <option value="17:00:00">5:00 PM</option>
                <option value="18:00:00">6:00 PM</option>
                <option value="19:00:00">7:00 PM</option>
                <option value="20:00:00">8:00 PM</option>
            </select>

            <label>Num of Players</label>
            <input type="number" name="duration">

            <button type="submit" name="book">Book Now</button>

        </div>

        <div class="image-section">
            <img id="consoleImage" src="images/tv1.jpg" alt="Console Setup">
        </div>

    </div>
</form>
</div>
<script>
function changeConsoleImage() {

    const select = document.getElementById("consoleSelect");
    const selectedOption = select.options[select.selectedIndex];

    const img = document.getElementById("consoleImage");

    if (!select.value) {
        img.src = "images/tv1.jpg";
        return;
    }

    const imagePath = selectedOption.dataset.image;

    if (imagePath) {
        img.src = imagePath;
    } else {
        img.src = "images/tv1.jpg";
    }
}
</script>
</body>
</html>

<?php include 'footer.php'; ?>