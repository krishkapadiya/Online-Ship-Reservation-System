<?php
if (!isset($file_access)) die("Direct File Access Denied");
$source = 'boat';
$me = "?page=$source";
?>

<div class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="card shadow-sm border-0 rounded-lg mt-4">
                    <div class="card-header bg-transparent border-0 pt-4 pb-2">
                        <h3 class="card-title text-primary font-weight-bold" style="font-size: 1.5rem;">
                            <i class="fas fa-search mr-2"></i>Verify User Ticket
                        </h3>
                    </div>

                    <div class="card-body">
                        <!-- Search Form -->
                        <form action="" method="post" class="mb-5">
                            <div class="input-group input-group-lg">
                                <input type="text" 
                                       class="form-control" 
                                       name="ticket" 
                                       placeholder="Enter Ticket Number (e.g., 2024/005/1...)" 
                                       required 
                                       minlength="3"
                                       style="border-top-left-radius: 50px; border-bottom-left-radius: 50px; border-right: 0; box-shadow: none;">
                                <div class="input-group-append">
                                    <button class="btn btn-primary px-4" 
                                            type="submit" 
                                            name="submit"
                                            style="border-top-right-radius: 50px; border-bottom-right-radius: 50px;">
                                        Check Ticket
                                    </button>
                                </div>
                            </div>
                        </form>

                        <?php
                        if (isset($_POST['submit'])) {
                            $ticket = trim($_POST['ticket']);
                            $conn = connect();
                            
                            // Secure input
                            $escaped_ticket = $conn->real_escape_string($ticket);

                            // Expanded Search Query to check Code, Seat, or ID (if numeric)
                            $searchCondition = "booked.code LIKE '%$escaped_ticket%' OR booked.seat LIKE '$escaped_ticket'";
                            if (is_numeric($escaped_ticket)) {
                                $searchCondition .= " OR booked.id = '$escaped_ticket'";
                            }

                            $query = "SELECT 
                                        booked.id as booked_id, booked.code, booked.class, booked.seat, booked.no,
                                        schedule.id as schedule_id, schedule.date, schedule.time, schedule.boat_id,
                                        passenger.name as fullname, passenger.email, passenger.phone, passenger.loc,
                                        payment.amount, payment.ref, payment.date as payment_date
                                      FROM booked 
                                      INNER JOIN schedule ON booked.schedule_id = schedule.id 
                                      INNER JOIN payment ON booked.payment_id = payment.id 
                                      INNER JOIN passenger ON booked.user_id = passenger.id 
                                      WHERE $searchCondition
                                      ORDER BY booked.id DESC";

                            $result = $conn->query($query);
                            
                            if ($result->num_rows < 1) {
                                echo '
                                <div class="alert alert-danger shadow-sm rounded-lg border-0 d-flex align-items-center" role="alert">
                                    <i class="fas fa-exclamation-circle fa-2x mr-3"></i>
                                    <div>
                                        <h5 class="alert-heading mb-1">No Matches Found</h5>
                                        <p class="mb-0">We could not find any booked tickets matching <strong>'.htmlspecialchars($ticket).'</strong> (Code, Seat, or ID).</p>
                                    </div>
                                </div>';
                            } else {
                                echo '<h5 class="mb-4 text-muted">Found ' . $result->num_rows . ' Result(s)</h5>';
                                
                                while($row = $result->fetch_assoc()) {
                                    // Parse Image
                                    $imagePath = 'uploads/'.$row['loc'];
                                    if(empty($row['loc']) || !file_exists($imagePath)) {
                                        $imagePath = 'https://cdn-icons-png.freepik.com/512/149/149071.png'; // Fallback
                                    }
                                    ?>
                                    <div class="card shadow border-0 rounded-lg overflow-hidden animate__animated animate__fadeInUp mb-4">
                                        <div class="card-header bg-success text-white">
                                            <h5 class="mb-0"><i class="fas fa-check-circle mr-2"></i> Ticket #<?php echo $row['code']; ?></h5>
                                        </div>
                                        <div class="card-body p-0">
                                            <div class="row no-gutters">
                                                <div class="col-md-4 bg-light d-flex align-items-center justify-content-center p-4">
                                                    <div class="text-center">
                                                        <img src="<?php echo $imagePath; ?>" 
                                                             class="img-fluid rounded-circle shadow-sm mb-3" 
                                                             style="width: 150px; height: 150px; object-fit: cover; border: 4px solid white;">
                                                        <h5 class="font-weight-bold mb-0"><?php echo htmlspecialchars($row['fullname']); ?></h5>
                                                        <span class="badge badge-pill badge-primary mt-2"><?php echo $row['class']; ?> Class</span>
                                                        <div class="mt-2 text-muted small"><?php echo $row['email']; ?></div>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <div class="p-4">
                                                        <div class="row mb-3">
                                                            <div class="col-6">
                                                                <small class="text-muted text-uppercase font-weight-bold">Ticket Code</small>
                                                                <div class="h5"><?php echo $row['code']; ?></div>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-muted text-uppercase font-weight-bold">Seat Number</small>
                                                                <div class="h5"><?php echo $row['seat']; ?></div>
                                                            </div>
                                                        </div>
                                                        
                                                        <hr class="my-3">

                                                        <div class="row mb-3">
                                                            <div class="col-6">
                                                                <small class="text-muted text-uppercase font-weight-bold">Route</small>
                                                                <div><?php echo getRouteFromSchedule($row['schedule_id']); ?></div>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-muted text-uppercase font-weight-bold">Ship</small>
                                                                <div><?php echo getBoatName($row['boat_id']); ?></div>
                                                            </div>
                                                        </div>

                                                        <div class="row mb-3">
                                                            <div class="col-6">
                                                                <small class="text-muted text-uppercase font-weight-bold">Travel Date</small>
                                                                <div><?php echo date("D d, M Y", strtotime($row['date'])); ?> (<?php echo formatTime($row['time']); ?>)</div>
                                                            </div>
                                                            <div class="col-6">
                                                                <small class="text-muted text-uppercase font-weight-bold">Paid</small>
                                                                <div class="text-success font-weight-bold">₹<?php echo $row['amount']; ?></div>
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="bg-light rounded p-3 mt-3">
                                                            <div class="d-flex justify-content-between align-items-center">
                                                                <div>
                                                                    <small class="text-muted d-block">Ref: <?php echo $row['ref']; ?></small>
                                                                    <small class="text-muted">Paid on: <?php echo $row['payment_date']; ?></small>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                            }
                        } else {
                            // Empty State / Initial View
                            echo '
                            <div class="text-center py-5 text-muted">
                                <i class="fas fa-ticket-alt fa-4x mb-3 text-secondary" style="opacity: 0.3;"></i>
                                <p class="lead">Enter a Ticket Code, Seat Number, or ID to verify details.</p>
                            </div>
                            ';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
