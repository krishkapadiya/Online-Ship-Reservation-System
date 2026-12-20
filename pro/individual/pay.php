<?php
if (!isset($file_access)) die("Direct File Access Denied");

$me = $_SESSION['user_id'];

// If coming from the booking form
if (isset($_POST['id'], $_POST['number'], $_POST['class'])) {
    $schedule_id = $_POST['id'];
    $number = $_POST['number'];
    $class = $_POST['class'];
    
    // Fetch schedule info
    $con = connect();
    $stmt = $con->query("SELECT * FROM schedule WHERE id = '$schedule_id'");
    if ($stmt->num_rows < 1) {
        alert("Invalid Schedule selected!", "error");
        load("individual.php?page=reg");
        exit;
    }
    
    $fetch = $stmt->fetch_assoc();
    $fee = ($class == 'first') ? $fetch['first_fee'] : $fetch['second_fee'];
    $total = $fee * $number;
    
    // Set sessions for pro/pay.php
    $_SESSION['amount'] = $total;
    $_SESSION['original'] = $total . "00"; // Amount in kobo for Paystack
    $_SESSION['schedule'] = $schedule_id;
    $_SESSION['no'] = $number;
    $_SESSION['class'] = $class;
    
    // Need user email for Paystack
    $userQuery = $con->query("SELECT email FROM passenger WHERE id = '$me'");
    $userData = $userQuery->fetch_assoc();
    $_SESSION['email'] = $userData['email'];
}

// Ensure we have the necessary data to show the preview
if (!isset($_SESSION['amount'], $_SESSION['schedule'])) {
    alert("No booking data found! Please selection a schedule again.", "warning");
    load("individual.php?page=reg");
    exit;
}

$schedule_id = $_SESSION['schedule'];
$number = $_SESSION['no'];
$class = $_SESSION['class'];
$total = $_SESSION['amount'];

$con = connect();
$fetch = $con->query("SELECT * FROM schedule WHERE id = '$schedule_id'")->fetch_assoc();
$route_path = getRoutePath($fetch['route_id']);
$boat_name = getBoatName($fetch['boat_id']);

// Handle payment errors from redirected pro/pay.php
if (isset($_GET['error'])) {
    alert(urldecode($_GET['error']), "error");
}
?>

<div class="content">
    <section class="content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <div class="card elevation-3" style="border-radius: 20px; border: none; overflow: hidden; background: white;">
                        <!-- Header -->
                        <div class="card-header border-0 text-center py-4" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);">
                            <i class="fas fa-receipt fa-3x text-white mb-3" style="opacity: 0.9;"></i>
                            <h3 class="card-title d-block text-white w-100 font-weight-bold" style="font-size: 24px;">Booking Preview</h3>
                            <p class="text-white-50 mb-0 small text-uppercase font-weight-bold letter-spacing-1">Review your ticket details</p>
                        </div>

                        <!-- Body -->
                        <div class="card-body p-4 p-md-5">
                            <div class="mb-4">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted font-weight-600">Ship Name</span>
                                    <span class="text-dark font-weight-bold"><?php echo $boat_name; ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted font-weight-600">Route</span>
                                    <span class="text-dark font-weight-bold"><?php echo $route_path; ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted font-weight-600">Travel Date</span>
                                    <span class="badge bg-indigo-100 text-indigo-700 font-weight-bold px-3 py-2" style="background: #e0e7ff; color: #4338ca; border-radius: 12px;">
                                        <i class="far fa-calendar-alt mr-2"></i><?php echo $fetch['date']; ?>
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="text-muted font-weight-600">Class Type</span>
                                    <span class="badge px-3 py-2 text-capitalize" style="border-radius: 12px; font-weight: 700; background: <?php echo ($class == 'first') ? '#fef3c7' : '#f1f5f9'; ?>; color: <?php echo ($class == 'first') ? '#92400e' : '#475569'; ?>;">
                                        <i class="fas <?php echo ($class == 'first') ? 'fa-crown' : 'fa-chair'; ?> mr-2"></i><?php echo $class; ?> Class
                                    </span>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="text-muted font-weight-600">Number of Tickets</span>
                                    <span class="text-dark font-weight-bold"><?php echo $number; ?> Ticket(s)</span>
                                </div>
                            </div>

                            <div style="border-top: 2px dashed #e2e8f0; margin: 25px 0;"></div>

                            <!-- Total Amount -->
                            <div class="text-center py-3 px-4 mb-4" style="background: #f8fafc; border-radius: 15px;">
                                <p class="text-muted font-weight-bold small text-uppercase mb-1">Total Payable Amount</p>
                                <h2 class="text-indigo font-weight-bold mb-0" style="color: #4f46e5;">₹<?php echo number_format($total, 2); ?></h2>
                            </div>

                            <!-- Action Buttons -->
                            <div class="row g-3 mt-4">
                                <div class="col-6">
                                    <a href="individual.php?page=reg" class="btn btn-light btn-block py-3 font-weight-bold" style="border-radius: 12px; color: #64748b;">
                                        <i class="fas fa-arrow-left mr-2"></i>Cancel
                                    </a>
                                </div>
                                <div class="col-6">
                                    <a href="pay.php" class="btn btn-block py-3 font-weight-bold shadow-sm" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; border-radius: 12px;">
                                        Confirm & Pay<i class="fas fa-credit-card ml-2"></i>
                                    </a>
                                </div>
                            </div>

                            <p class="text-center text-muted small mt-4">
                                <i class="fas fa-shield-alt mr-1"></i> Secure Payment powered by Paystack
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
