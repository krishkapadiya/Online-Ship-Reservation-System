<?php
if (!isset($file_access)) die("Direct File Access Denied");
?>

<div class="content">
    <div class="container-fluid">
        <?php
        if (!isset($_POST['submit'])) {
        ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="card elevation-2" style="border-radius: 15px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); color: white; padding: 20px;">
                        <h5 class="m-0 font-weight-bold"><i class="fas fa-lightbulb mr-2"></i> Quick Tips for Booking</h5>
                    </div>
                    <div class="card-body" style="font-size: 16px; line-height: 1.8; color: #4b5563;">
                        <p><i class="fas fa-check-circle text-success mr-2"></i> Use the links in the sidebar to navigate your portal.</p>
                        <p><i class="fas fa-check-circle text-success mr-2"></i> Click on <strong>"New Booking"</strong> to see all available ship schedules.</p>
                        <p><i class="fas fa-check-circle text-success mr-2"></i> After selecting a schedule, you'll be redirected to pay and finalize your booking.</p>
                        <p><i class="fas fa-check-circle text-success mr-2"></i> Once payment is successful, a unique <strong>Ticket ID</strong> will be generated for you.</p>
                        <p><i class="fas fa-check-circle text-success mr-2"></i> You can view your entire travel history under <strong>"View Bookings"</strong>.</p>
                    </div>
                </div>
            </div><?php
                    } else {
                        $class = $_POST['class'];
                        $number = $_POST['number'];
                        $schedule_id = $_POST['id'];
                        if ($number < 1) die("Invalid Number");
                        ?>

            <div class="row">
                <div class="col-lg-12">
                    <div class="card elevation-3" style="border-radius: 15px; overflow: hidden;">
                        <div class="card-header" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; padding: 20px;">
                            <h5 class="m-0 font-weight-bold"><i class="fas fa-ticket-alt mr-2"></i> Booking Preview</h5>
                        </div>
                        <div class="card-body">
                            <div class="callout callout-info" style="border-left-color: #4f46e5; background: #f8fafc; padding: 25px; border-radius: 8px;">
                                <h5 class="text-primary font-weight-bold"><i class="fas fa-info-circle"></i> <?php echo ucwords($class), " Class" ?> Selection:</h5>
                                <p style="font-size: 16px;">You are booking <strong><?php echo $number, " Ticket", $number > 1 ? 's' : ''; ?></strong> for <strong><?php echo getRouteFromSchedule($schedule_id); ?></strong>.</p>
                                <hr/>

                                <div style="font-size: 18px; color: #1e293b;">
                                    <?php
                                    $fee = ($_SESSION['amount'] = getFee($schedule_id, $class));
                                    echo "<div class='d-flex justify-content-between mb-2'><span>Tickets ($number x ₹$fee)</span> <span>₹", ($fee * $number), "</span></div>";
                                    $fee = $fee * $number;
                                    $amount = intval($fee);
                                    $vat = ceil($fee * 0.01);
                                    echo "<div class='d-flex justify-content-between mb-2'><span>V.A.T Charges (1%)</span> <span>₹$vat</span></div>";
                                    echo "<hr/>";
                                    echo "<div class='d-flex justify-content-between font-weight-bold text-lg' style='color: #4f46e5;'><span>Total Amount</span> <span>₹", $total = $amount + $vat, "</span></div>";
                                    
                                    $fee =  intval($total) . "00";
                                    $_SESSION['amount'] =  $total;
                                    $_SESSION['original'] =  $fee;
                                    $_SESSION['schedule'] =  $schedule_id;
                                    $_SESSION['no'] =  $number;
                                    $_SESSION['class'] =  $class;
                                    ?>
                                </div>
                            </div>
                            
                            <div class="text-right mt-4">
                                <a href="pay.php" onclick="return confirm('You will be directed to the payment gateway. Payment finalizes your booking!')">
                                    <button class="btn btn-lg elevation-2" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; border: none; padding: 12px 35px; border-radius: 10px; font-weight: 700;">
                                        PROCEED TO PAY <i class="fas fa-chevron-right ml-2"></i>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                    }
                ?>
            </div>
        </div>
    </div>
</div>
