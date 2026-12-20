<?php
if (!isset($file_access)) die("Direct File Access Denied");
?>
<?php
$me = $_SESSION['user_id'];
?>

<div class="content">
    <section class="content">
        <div class="container-fluid">
            <div class="card elevation-2" style="border-radius: 12px; overflow: hidden;">
                <div class="card-header" style="background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); color: white; padding: 18px 25px;">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-ship mr-2"></i> Available Ship Schedules</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="example1" class="table table-hover mb-0" style="width: 100%;">
                            <thead class="bg-light">
                                <tr>                
                                    <th class="border-top-0 px-4">#</th>
                                    <th class="border-top-0">Route Path</th>
                                    <th class="border-top-0">Availability</th>
                                    <th class="border-top-0">Scheduled Date & Time</th>
                                    <th class="border-top-0 text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $row = querySchedule('future');
                                if ($row->num_rows < 1) {
                                    echo "<tr><td colspan='5'><div class='alert alert-info m-3'><i class='fas fa-calendar-times mr-2'></i> No upcoming schedules available at the moment. Please check back later.</div></td></tr>";
                                }
                                $sn = 0;
                                while ($fetch = $row->fetch_assoc()) {
                                    $db_date = $fetch['date'];
                                    if ($db_date == date('d-m-Y')) {
                                        $db_time = $fetch['time'];
                                        $current_time = date('H:i');
                                        if ($current_time >= $db_time) {
                                            continue;
                                        }
                                    }
                                    $id = $fetch['id']; 
                                    $available = getTotalBookByType($id);
                                    $max_first = ($available['first'] - $available['first_booked']);
                                    $max_second = ($available['second'] - $available['second_booked']);
                                ?>
                                <tr>
                                    <td class="px-4 align-middle"><?php echo ++$sn; ?></td>
                                    <td class="align-middle text-dark font-weight-bold">
                                        <?php echo $fullname = getRoutePath($fetch['route_id']); ?>
                                    </td>
                                    <td class="align-middle">
                                        <div class="small">
                                            <span class="badge badge-primary px-2 py-1 mb-1">1st Class: <?php echo $max_first; ?> left</span><br/>
                                            <span class="badge badge-info px-2 py-1">2nd Class: <?php echo $max_second; ?> left</span>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="text-muted"><i class="far fa-calendar-alt mr-1"></i> <?php echo $fetch['date']; ?></span><br/>
                                        <span class="text-muted"><i class="far fa-clock mr-1"></i> <?php echo formatTime($fetch['time']); ?></span>
                                    </td>
                                    <td class="text-center align-middle">
                                        <?php if ($max_first <= 0 && $max_second <= 0): ?>
                                            <button type="button" class="btn disabled" style="background: #e2e8f0; color: #94a3b8; border-radius: 8px; font-weight: 600; padding: 6px 20px; cursor: not-allowed;">
                                                FULLY BOOKED
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn elevation-1" style="background: linear-gradient(135deg, #0891b2 0%, #0e7490 100%); color: white; border-radius: 8px; font-weight: 600; padding: 6px 20px;" data-toggle="modal" data-target="#book<?php echo $id ?>">
                                                BOOK NOW
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                                <div class="modal fade" id="book<?php echo $id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content" style="border-radius: 12px; border: none; overflow: hidden;">
                                            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); color: white;">
                                                <h5 class="modal-title font-weight-bold">Ticket Booking</h5>
                                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body p-4">
                                                <div class="mb-4 text-center">
                                                    <h6 class="text-muted text-uppercase small font-weight-bold mb-1">Route Path</h6>
                                                    <h5 class="text-dark font-weight-bold mb-0"><?php echo $fullname; ?></h5>
                                                </div>

                                                <form action="individual.php?page=pay" method="post">
                                                    <input type="hidden" name="id" value="<?php echo $id ?>">
                                                    
                                                    <div class="form-group mb-4">
                                                        <label class="text-muted font-weight-bold small">NUMBER OF TICKETS</label>
                                                        <input type="number" name="number" class="form-control form-control-lg" value="1" min="1" max="<?php echo max($max_first, $max_second); ?>" style="border-radius: 8px; background: #f8fafc;">
                                                    </div>

                                                    <div class="form-group mb-4">
                                                        <label class="text-muted font-weight-bold small">SELECT CLASS</label>
                                                        <select name="class" required class="form-control form-control-lg" style="border-radius: 8px; background: #f8fafc;">
                                                            <option value="">-- Choose Class --</option>
                                                            <option value="first" <?php echo ($max_first <= 0) ? 'disabled style="color: #cbd5e1;"' : ''; ?>>
                                                                First Class (₹<?php echo $fetch['first_fee']; ?>) <?php echo ($max_first <= 0) ? '- (SOLDOUT)' : ''; ?>
                                                            </option>
                                                            <option value="second" <?php echo ($max_second <= 0) ? 'disabled style="color: #cbd5e1;"' : ''; ?>>
                                                                Second Class (₹<?php echo $fetch['second_fee']; ?>) <?php echo ($max_second <= 0) ? '- (SOLDOUT)' : ''; ?>
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <button type="submit" name="submit" class="btn btn-block btn-lg elevation-2 mt-4" style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; border-radius: 10px; font-weight: 700;">
                                                        PROCEED TO PREVIEW
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
