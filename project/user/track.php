<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

$status_text = "";
$details = null;

if (isset($_GET['consignment_no'])) {
    $consignment_no = mysqli_real_escape_string($conn, $_GET['consignment_no']);
    $sql = "SELECT * FROM courier WHERE consignment_no = '$consignment_no'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $details = mysqli_fetch_assoc($result);
        $status_text = $details['status'];
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Track Consignment</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        :root{
            --dark: #0f172a;
            --darker: #020617;
            --primary: #7c3aed;
            --primary-light: #8b5cf6;
        }
        body {
            /* background: linear-gradient(90deg, #4facfe, #00f2fe); */
            /* background-color: #8b5cf6; */
            background-color: #697992ff;
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }
        .btn-back {
                display: inline-flex;
                align-items: center;
                gap: 10px;
                background: linear-gradient(to right, var(--primary), var(--primary-light));
                color: #fff;
                padding: 10px 20px;
                font-weight: 600;
                border-radius: 50px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                text-decoration: none;
                transition: all 0.3s ease;
            }
            .btn-back:hover {
                transform: translateY(-3px);
                box-shadow: 0 8px 20px rgba(0,0,0,0.2);
                        }
            .btn-icon {
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(255,255,255,0.2);
                border-radius: 50%;
                width: 35px;
                height: 35px;
                transition: all 0.3s ease;
            }
            .btn-back:hover .btn-icon {
                background: rgba(255,255,255,0.4);
                transform: scale(1.1);
                }
            .track-card {
                /* background: linear-gradient(90deg, #4facfe, #00f2fe);  */
           background: linear-gradient(to bottom right, var(--darker), var(--dark));
              
                border-radius: 15px;
                padding: 30px;
                box-shadow: 0 15px 35px rgba(0,0,0,0.1);
                transition: transform 0.3s;
            }
            .track-card:hover {
                transform: translateY(-5px);
            }
            .timeline {
                display: flex;
                justify-content: space-between;
                position: relative;
                margin-bottom: 40px;
            }
        .timeline::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 5%;
            width: 90%;
            height: 6px;
            background: #e0e0e0;
            border-radius: 3px;
            z-index: 0;
        }
        .timeline-step {
            position: relative;
            text-align: center;
            width: 20%;
            z-index: 1;
        }
        .timeline-step .icon {
            width: 55px;
            height: 55px;
            line-height: 55px;
            border-radius: 50%;
            background: #e0e0e0;
            margin: 0 auto 10px;
            color: #fff;
            font-size: 24px;
            transition: all 0.5s;
            cursor: default;
        }
        .timeline-step.completed .icon {
            background: #28a745;
            animation: pulse 1.2s infinite;
        }
        .timeline-step span {
            display: block;
            font-size: 14px;
            font-weight: 600;
        }
        p{
            color: white;
        }
         /* PRINT STYLES */
    @media print {
        @page {
            margin: 0;
            size: auto;
        }
        body::before {
            content: none !important;
        }
        .btn-back {
            display: none !important;
        }
        .track-card {
            box-shadow: none !important;
            border: 1px solid #000 !important;
        }
        body {
            background: white !important;
            color: black !important;
        }
        p {
            color: black !important;
        }
        h5 {
            color: black !important;
        }
    }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(40,167,69,0.7);}
            70% { box-shadow: 0 0 0 15px rgba(40,167,69,0);}
            100% { box-shadow: 0 0 0 0 rgba(40,167,69,0);}
        }
        .status-badge {
            font-weight: bold;
            padding: 7px 14px;
            border-radius: 12px;
            color: #fff;
            display: inline-block;
        }
        p{
           color: white;
        }
        .Pending { background: #ffc107; }
        .In\ Transit { background: #17a2b8; }
        .Out\ for\ Delivery { background: #fd7e14; }
        .Delivered { background: #28a745; }
        .Cancelled { background: #dc3545; }
        @media(max-width:768px){
            .timeline-step span { font-size:12px; }
            .timeline-step .icon { width:45px; height:45px; line-height:45px; font-size:20px; }
        }
    </style>
</head>
<body data-theme="light"> 
<div class="container mt-5" style="max-width:850px;">
    <a href="dashboard.php" class="btn btn-back mb-4">
    <span class="btn-icon"><i class="fa fa-arrow-left"></i></span>
    <span class="btn-text">Back to Dashboard</span>
</a>
   <center> <h2 style="color: white;">🚚 Track Your Consignment</h2></center>
 <br>
    <?php if ($details): ?>
        <div class="timeline" id="timeline">
            <?php
            $steps = ['Pending','In Transit','Out for Delivery','Delivered','Cancelled'];
            foreach($steps as $index => $step):
                $completed = false;
                if($status_text == 'Cancelled' && $step == 'Cancelled') $completed = true;
                elseif($step == 'Pending') $completed = in_array($status_text,['Pending','In Transit','Out for Delivery','Delivered']);
                elseif($step == 'In Transit') $completed = in_array($status_text,['In Transit','Out for Delivery','Delivered']);
                elseif($step == 'Out for Delivery') $completed = in_array($status_text,['Out for Delivery','Delivered']);
                elseif($step == 'Delivered') $completed = $status_text == 'Delivered';
            ?>
            <div class="timeline-step <?= $completed ? 'completed' : '' ?>" title="<?= $step ?>">
                <div class="icon"><i class="fa fa-shipping-fast"></i></div>
                <span><?= $step ?></span>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="track-card">
            <h5 style="color: white;">📋 Courier Details</h5>
            <p><b>Consignment No:</b> <?= htmlspecialchars($details['consignment_no']) ?></p>
            <p><b>Sender:</b> <?= htmlspecialchars($details['sender_name']) ?> (<?= htmlspecialchars($details['sender_contact']) ?>)</p>
            <p><b>Receiver:</b> <?= htmlspecialchars($details['receiver_name']) ?> (<?= htmlspecialchars($details['receiver_contact']) ?>)</p>
            <p><b>Route:</b> <?= htmlspecialchars($details['sender_city']) ?> → <?= htmlspecialchars($details['receiver_city']) ?></p>
            <p><b>Weight:</b> <?= htmlspecialchars($details['weight']) ?> </p>
            <p><b>Price:</b> Rs. <?= htmlspecialchars($details['price']) ?></p>
            <p><b>Created At:</b> <?= htmlspecialchars($details['created_at']) ?></p>
            <p><b>Status:</b> <span class="status-badge <?= str_replace(' ','\\ ',$details['status']) ?>"><?= htmlspecialchars($details['status']) ?></span></p>
            <button onclick="window.print()" class="btn btn-secondary mt-3"><i class="fa fa-print"></i> Print Bill</button>
        </div>
    <?php else: ?>
        <div class="alert alert-warning">No record found for this consignment number.</div>
    <?php endif; ?>
</div>

<?php if ($status_text): ?>
<script>
    // Animate timeline steps one by one
    const steps = document.querySelectorAll('.timeline-step');
    let delay = 0;
    steps.forEach((step) => {
        if(step.classList.contains('completed')){
            setTimeout(() => {
                step.querySelector('.icon').style.transform = 'scale(1.2)';
            }, delay);
            setTimeout(() => {
                step.querySelector('.icon').style.transform = 'scale(1)';
            }, delay + 500);
            delay += 400;
        }
    });

    // Status wise message
    let status = "<?= $status_text ?>";
    let message = "";

    switch(status){
        case "Pending":
            message = "Your shipment is pending and will be processed soon.";
            break;
        case "In Transit":
            message = "Your shipment is on the way.";
            break;
        case "Out for Delivery":
            message = "Your shipment is out for delivery.";
            break;
        case "Delivered":
            message = "Your shipment has been delivered successfully.";
            break;
        case "Cancelled":
            message = "Your shipment has been cancelled.";
            break;
        default:
            message = "Shipment status: " + status;
    }

    Swal.fire({
        title: "Shipment Status",
        text: message,
        icon: "info",
        confirmButtonText: "OK"
    });
</script>
<?php endif; ?>

</body>
</html>
