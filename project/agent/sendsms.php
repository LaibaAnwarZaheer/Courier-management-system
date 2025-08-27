<?php
session_start();
include '../db.php';

// Agent login check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

$messageSent = false;

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $from_number = mysqli_real_escape_string($conn, $_POST['from_number']);
    $to_number = mysqli_real_escape_string($conn, $_POST['to_number']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    $agent_id = $_SESSION['user_id'];

    // Save SMS log in database (for record)
    $sql = "INSERT INTO sms_logs (agent_id, from_number, to_number, message, sent_at) 
            VALUES ('$agent_id', '$from_number', '$to_number', '$message', NOW())";
    if (mysqli_query($conn, $sql)) {
        $messageSent = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Send SMS - Agent</title>
    <link rel="stylesheet" href="agent.css">
    <style>
        .form-container {
            width: 400px;
            margin: 80px auto;
            padding: 20px;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0px 3px 8px rgba(0,0,0,0.1);
        }
        .form-container h2 {
            margin-bottom: 15px;
            text-align: center;
        }
        .form-container input, .form-container textarea, .form-container button {
            width: 100%;
            margin-bottom: 12px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            outline: none;
        }
        .form-container button {
            background: #697992;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }
        .popup {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }
        .popup-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0px 5px 12px rgba(0,0,0,0.2);
        }
        .popup-content button {
            margin-top: 15px;
            background: #697992;
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Send SMS (From → To)</h2>
        <form method="POST">
            <input type="text" name="from_number" placeholder="From Number" required>
            <input type="text" name="to_number" placeholder="To Number" required>
            <textarea name="message" rows="4" placeholder="Enter your message..." required></textarea>
            <button type="submit">Send SMS</button>
        </form>
    </div>

    <!-- Success Popup -->
    <div class="popup" id="successPopup">
        <div class="popup-content">
            <h3>✅ SMS Sent Successfully!</h3>
            <button onclick="closePopup()">OK</button>
        </div>
    </div>

    <?php if ($messageSent): ?>
    <script>
        document.getElementById("successPopup").style.display = "flex";
        function closePopup() {
            document.getElementById("successPopup").style.display = "none";
            window.location.href = "sendsms.php"; // refresh page
        }
    </script>
    <?php endif; ?>
</body>
</html>
