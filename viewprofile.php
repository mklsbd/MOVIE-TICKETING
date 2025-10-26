<?php
include('connect.php');
session_start();

if(!isset($_SESSION['uid'])){
  echo "<script> window.location.href='login.php'; </script>";
  exit;
}

$uid = $_SESSION['uid'];
$userQuery = "SELECT * FROM users WHERE userid = '$uid'";
$userResult = mysqli_query($con, $userQuery);
$user = mysqli_fetch_assoc($userResult);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>My Profile</title>
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body>

<?php include('header.php'); ?>

<section class="section-bg py-5">
  <div class="container">
    <div class="section-title">
      <h2>Profile</h2>
      <h3>Your <span>Account Details</span></h3>
    </div>

    <div class="row gy-4">

      <!-- Profile Overview -->
      <div class="col-lg-4">
        <div class="card text-center p-4 shadow-sm">
          <img src="<?php echo !empty($user['profile_pic']) ? $user['profile_pic'] : 'assets/img/default-profile.png'; ?>" 
               class="rounded-circle mx-auto mb-3" width="120" height="120" alt="Profile Picture">
          <h4><?php echo htmlspecialchars($user['name']); ?></h4>
          <p class="text-muted"><?php echo htmlspecialchars($user['email']); ?></p>

          <div class="d-grid gap-2 mt-3">
            <a href="edit_profile.php" class="btn btn-primary">Edit Profile</a>
            <a href="change_password.php" class="btn btn-outline-primary">Change Password</a>
            <a href="logout.php" class="btn btn-danger mt-2">Log Out</a>
          </div>
        </div>
      </div>

      <!-- Account & Booking Details -->
      <div class="col-lg-8">
        <div class="card p-4 mb-4 shadow-sm">
          <h5 class="mb-3">Saved Payment Methods</h5>
          <p><strong>Credit/Debit Card:</strong> <?php echo $user['card_number'] ?? 'Not added'; ?></p>
          <p><strong>E-Wallet:</strong> <?php echo $user['ewallet'] ?? 'Not linked'; ?></p>
          <p><strong>Default Payment:</strong> <?php echo $user['default_payment'] ?? 'N/A'; ?></p>
          <a href="payment_settings.php" class="btn btn-sm btn-outline-primary">Manage Payment Options</a>
        </div>

        <div class="card p-4 shadow-sm">
          <h5 class="mb-3">Booking History</h5>
          <table class="table table-striped align-middle">
            <thead>
              <tr>
                <th>Movie Title</th>
                <th>Date Watched</th>
                <th>Ticket Details</th>
                <th>Payment</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
            <?php
            $bookingQuery = "SELECT * FROM booking WHERE userid = '$uid' ORDER BY bookingdate DESC";
            $bookingResult = mysqli_query($con, $bookingQuery);
            if(mysqli_num_rows($bookingResult) > 0){
              while($b = mysqli_fetch_assoc($bookingResult)){
                echo "
                <tr>
                  <td>{$b['movie_title']}</td>
                  <td>{$b['booking_date']}</td>
                  <td>Seat: {$b['seat_number']}</td>
                  <td>{$b['payment_status']}</td>
                  <td><a href='leave_review.php?movie_id={$b['movie_id']}' class='btn btn-sm btn-success'>Leave a Review</a></td>
                </tr>";
              }
            } else {
              echo "<tr><td colspan='5' class='text-center text-muted'>No booking history found.</td></tr>";
            }
            ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</section>

<?php include('footer.php'); ?>

</body>
</html>
