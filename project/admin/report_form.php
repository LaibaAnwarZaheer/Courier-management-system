<?php
include '../include_files/sidebar.php';
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Download Courier Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: var(--bg);
            padding: 40px;
            color: #333;
        }
         .wrap{
        display:flex;
        gap:20px;
        padding:20px;
    }
    /* sidebar */
    .sidebar{
        width:260px;
        background:linear-gradient(180deg,#071129,#081426);
        padding:22px;
        border-radius:12px;
       margin-top: -40px;
       margin-left: -40px;
       height: 1036px !important;
    }
    .logo{
        font-weight:700;
        font-size:18px;
        color:var(--accent);
        margin-bottom:16px;
    }
    .nav-link{
        display:block;
        color:var(--muted);
        padding:10px;
        border-radius:8px;
        text-decoration:none;
        margin-bottom:6px;
    }
    .nav-link:hover{
        background:#0f2238;
        color:var(--text);
    }
        .container {
            width: 500px;
            margin: auto;
            margin-top: 37px;
            background: var(--card);
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
        }
        h2 {
            margin-bottom: 25px;
            text-align: center;
            color: #007bff;
        }
        label {
            display: block;
            padding-top:8px;
            margin-bottom: 6px;
            font-weight: 600;
            color: white;
        }
        input[type=date],
        input[type=text] {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 20px;
            border: 1.5px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        input[type=date]:focus,
        input[type=text]:focus {
            border-color: #007bff;
            outline: none;
        }
        button {
            width: 100%;
            background: #007bff;
            border: none;
            padding: 12px;
            color: white;
            font-weight: 700;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background: #0056b3;
        }
        .note {
            font-size: 14px;
            color: #e9a5a5ff;
            margin-top: -15px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Download Courier Report</h2>

        <form method="GET" action="download_report.php">
            <label for="date">Select Date (Optional):</label>
            <input type="date" id="date" name="date" />

            <label for="city">Sender City (Optional):</label>
            <input type="text" id="city" name="city" placeholder="Enter sender city name" />

            <button type="submit" name="download" value="1">Download Report</button>
        </form>
        <br>
        <p class="note">* Leave both fields empty to download all data.</p>
    </div>
</body>
</html>
