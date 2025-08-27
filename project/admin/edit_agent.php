<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$id = (int)($_GET['id'] ?? 0);
$msg = "";

if ($id <= 0) {
    header("Location: manage_agent.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM agent WHERE id=$id");
$agent = mysqli_fetch_assoc($res);

if (!$agent) {
    header("Location: manage_agent.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $password = $_POST['password'] ?? '';

    // Check if email already exists for another agent
    $checkEmail = mysqli_query($conn, "SELECT id FROM agent WHERE email='$email' AND id != $id");
    if (mysqli_num_rows($checkEmail) > 0) {
        $msg = "This email is already taken by another agent!";
    } else {
        $update_sql = "UPDATE agent SET name='$name', email='$email', city='$city'";

        if (!empty($password)) {
            $password = mysqli_real_escape_string($conn, $password);
            $update_sql .= ", password='$password'";
        }

        $update_sql .= " WHERE id=$id";

        if (mysqli_query($conn, $update_sql)) {
            $msg = "Agent updated successfully.";
            $res = mysqli_query($conn, "SELECT * FROM agent WHERE id=$id");
            $agent = mysqli_fetch_assoc($res);
        } else {
            $msg = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Edit Agent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-dark text-light p-4">

<div class="container">
  <h2>Edit Agent</h2>

  <?php if ($msg): ?>
  <div class="alert alert-info"><?php echo $msg; ?></div>
  <?php endif; ?>

  <form method="post" action="">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" required value="<?php echo htmlspecialchars($agent['name']); ?>" class="form-control" />
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" required value="<?php echo htmlspecialchars($agent['email']); ?>" class="form-control" />
    </div>
    <div class="mb-3">
      <label>City</label>
      <input type="text" name="city" required value="<?php echo htmlspecialchars($agent['city']); ?>" class="form-control" />
    </div>
    <div class="mb-3">
      <label>Password (leave blank to keep unchanged)</label>
      <input type="password" name="password" class="form-control" />
    </div>
    <button type="submit" class="btn btn-primary">Update Agent</button>
    <a href="manage_agent.php" class="btn btn-secondary">Back to List</a>
  </form>
</div>

</body>
</html>
