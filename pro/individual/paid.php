<?php
if (!isset($file_access)) die("Direct File Access Denied");

if (isset($_GET['now'])) {
    echo "<script>window.location='individual.php?page=paid';</script>";
    exit;
}
?>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="callout callout-info elevation-1" style="border-left-color: #0891b2; background: #f0fdfa; border-radius: 8px;">
                    <h5 class="font-weight-bold text-info"><i class="fas fa-history mr-2"></i> Booking & Payment History</h5>
                    <p class="mb-0">Track your past journeys and print your e-tickets for boarding.</p>
                </div>

                <div class="card elevation-2" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; padding: 18px 25px;">
                        <h5 class="m-0 font-weight-bold"><i class="fas fa-ticket-alt mr-2"></i> Purchased Tickets</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id='example1'>
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4">#</th>
                                        <th>Ticket ID</th>
                                        <th>Trip Date</th>
                                        <th>Status</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $conn_db = connect()->query("SELECT *, booked.id as id, payment.date as pd FROM `booked` INNER JOIN payment ON booked.payment_id = payment.id INNER JOIN schedule ON schedule.id = booked.schedule_id  WHERE payment.passenger_id = '$user_id' ORDER BY booked.id DESC");
                                    $sn = 0;
                                    while ($row = $conn_db->fetch_assoc()) {
                                        $fullname_route = getRouteFromSchedule($row['schedule_id']);
                                        $id = $row['id'];
                                        $sn++;
                                        $isActive = isScheduleActive($row['schedule_id']);
                                    ?>
                                        <tr>
                                            <td class="px-4 align-middle"><?php echo $sn; ?></td>
                                            <td class="align-middle font-weight-bold text-primary"><?php echo $row['code']; ?></td>
                                            <td class="align-middle"><?php echo $row['date']; ?></td>
                                            <td class="align-middle">
                                                <?php if ($isActive): ?>
                                                    <span class="badge badge-success px-3 py-2" style="border-radius: 20px;">ACTIVE</span>
                                                <?php else: ?>
                                                    <span class="badge badge-danger px-3 py-2" style="border-radius: 20px;">EXPIRED</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <button type='button' class='btn btn-sm btn-outline-primary font-weight-bold' style="border-radius: 6px;" data-toggle='modal' data-target='#view<?php echo $id ?>'>
                                                    VIEW DETAILS
                                                </button>
                                            </td>
                                        </tr>

                                        <div class="modal fade" id="view<?php echo $id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content" style="border-radius: 12px; border: none; overflow: hidden;">
                                                    <div class="modal-header py-3 px-4 bg-primary text-white">
                                                        <h5 class="modal-title font-weight-bold">Ticket Information</h5>
                                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                        </button>
                                                    </div>
                                                    <div class="modal-body p-4">
                                                        <div class="mb-4">
                                                            <h6 class="text-muted text-uppercase small font-weight-bold mb-1">Route Path</h6>
                                                            <h5 class="text-dark font-weight-bold"><?php echo $fullname_route; ?></h5>
                                                        </div>

                                                        <div class="row mb-4">
                                                            <div class="col-6 border-right">
                                                                <small class="text-muted font-weight-bold d-block mb-1 text-uppercase">Seat No</small>
                                                                <span class="h5 font-weight-bold text-dark"><?php echo $row['seat']; ?></span>
                                                            </div>
                                                            <div class="col-6 pl-4">
                                                                <small class="text-muted font-weight-bold d-block mb-1 text-uppercase">Ship Name</small>
                                                                <span class="h6 font-weight-bold text-dark"><?php echo getBoatName($row['boat_id']); ?></span>
                                                            </div>
                                                        </div>

                                                        <div class="bg-light p-3 rounded mb-4">
                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span class="text-muted small">Payment Date:</span>
                                                                <span class="small font-weight-bold"><?php echo $row['pd']; ?></span>
                                                            </div>
                                                            <div class="d-flex justify-content-between mb-2">
                                                                <span class="text-muted small">Amount Paid:</span>
                                                                <span class="small font-weight-bold text-success">₹<?php echo $row['amount']; ?></span>
                                                            </div>
                                                            <div class="d-flex justify-content-between">
                                                                <span class="text-muted small">Ref ID:</span>
                                                                <span class="small text-monospace"><?php echo $row['ref']; ?></span>
                                                            </div>
                                                        </div>

                                                        <div class="d-flex flex-column gap-2 mt-4">
                                                            <?php if ($isActive): ?>
                                                                <a href="individual.php?page=print&print=<?php echo $id; ?>" target="_blank" class="btn btn-success btn-block py-2 font-weight-bold elevation-1" style="border-radius: 8px;">
                                                                    <i class="fas fa-print mr-2"></i> PRINT E-TICKET
                                                                </a>
                                                            <?php else: ?>
                                                                <button disabled class="btn btn-secondary btn-block py-2 font-weight-bold" style="border-radius: 8px;">
                                                                    <i class="fas fa-calendar-times mr-2"></i> TICKET EXPIRED
                                                                </button>
                                                            <?php endif; ?>

                                                            <?php if ($isActive): ?>
                                                                <div x-data="{ open: false }" class="mt-3 border-top pt-3">
                                                                    <button @click="open = !open" class="btn btn-link btn-sm text-muted font-weight-bold">
                                                                        <i class="fas fa-edit mr-1"></i> Modify Schedule?
                                                                    </button>
                                                                    <div x-show="open" class="mt-2 text-left bg-light p-3 rounded border">
                                                                        <form method="POST">
                                                                            <label class="small font-weight-bold">Change to Upcoming Schedule:</label>
                                                                            <select class="form-control form-control-sm mb-3" name="s" required>
                                                                                <option value="">-- Choose New Schedule --</option>
                                                                                <?php
                                                                                $fet_sched = querySchedule('future');
                                                                                while ($fetch_s = $fet_sched->fetch_assoc()) {
                                                                                    if ($fetch_s['date'] == date('d-m-Y') && date('H:i') >= $fetch_s['time']) continue;
                                                                                    echo "<option value='{$fetch_s['id']}'>" . getRoutePath($fetch_s['route_id']) . " - {$fetch_s['date']} / " . formatTime($fetch_s['time']) . "</option>";
                                                                                }
                                                                                ?>
                                                                            </select>
                                                                            <input type="hidden" name="pk" value="<?php echo $id; ?>">
                                                                            <button type="submit" name="modify" class="btn btn-primary btn-sm btn-block">SAVE CHANGES</button>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php 
if (isset($_POST['modify'])){
    $pk = $_POST['pk'];
    $s_id = $_POST['s'];
    $db_conn = connect();
    $sql_update = "UPDATE booked SET schedule_id = '$s_id' WHERE id = '$pk';";
    if ($db_conn->query($sql_update)){
        echo "<script>alert('Schedule modification saved successfully!'); window.location='individual.php?page=paid';</script>";
    } else {
        echo "<script>alert('Error occurred while saving modifications.');</script>";
    }
}
?>
