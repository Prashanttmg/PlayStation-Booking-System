<?php
session_start();
include 'config.php';

if(!isset($_SESSION['UserID'])){
    header("Location: login.php");
    exit();
}
<?php include 'admin_header.php'; ?>
<section class="availability-section">
        <h2 class="availability-title">
            PLAYSTATION BOOKING CALENDAR
        </h2>
        <div id="calendar"></div>
    </section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var calendarEl = document.getElementById('calendar');

    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: window.innerWidth < 768 ? 'timeGridDay' : 'timeGridWeek',
        height: 'auto',
        allDaySlot: false,
        nowIndicator: true,

        // Time axis: 10 AM to 8 PM (last slot 8-9 PM), one row per hour
        slotMinTime: "10:00:00",
        slotMaxTime: "21:00:00",
        slotDuration: "01:00:00",
        slotLabelInterval: "01:00",
        slotLabelFormat: { hour: 'numeric', hour12: true, meridiem: 'short' },

        dayHeaderFormat: { weekday: 'short', day: 'numeric', month: 'short' },
        eventTimeFormat: { hour: 'numeric', minute: '2-digit', hour12: true, meridiem: 'short' },
        slotEventOverlap: false,
        expandRows: true,

        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        buttonText: { today: 'Today', month: 'Month', week: 'Week', day: 'Day' },

        events: <?php echo json_encode($events, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>
    });

    calendar.render();
});
</script>l