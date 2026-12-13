<?php
if (!isset($file_access)) die("Direct File Access Denied");

// Get logged-in owner's ID
$owner_id = $_SESSION['owner_id'] ?? 0;
?>
<div class="content">
    <h5 class="mt-4 mb-2">Hi, <?php echo $fullname ?></h5>
    <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box bg-danger">
                <span class="info-box-icon"><i class="fa fa-users"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Passengers</span>
                    <span class="info-box-number"><?php
                        // Get passengers who booked this owner's boats
                        $query = "SELECT COUNT(DISTINCT p.id) as count 
                                  FROM passenger p 
                                  JOIN booked b ON p.id = b.user_id
                                  WHERE b.owner_id = $owner_id";
                        echo $conn->query($query)->fetch_assoc()['count'];
                    ?></span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box bg-info">
                <span class="info-box-icon">
                     <img src="https://cdn-icons-png.freepik.com/512/11084/11084529.png?ga=GA1.1.969078680.1737472727" alt="Boat Icon" style="width: 50px; height: 50px;">
                </span>
                </i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Ship</span>
                    <span class="info-box-number"><?php
                        echo $conn->query("SELECT COUNT(*) as count FROM boat WHERE owner_id = $owner_id")->fetch_assoc()['count'];
                    ?></span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box bg-secondary">
                <span class="info-box-icon"><i class="far fa-calendar-alt"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Schedules</span>
                    <span class="info-box-number"><?php 
                        echo $conn->query("SELECT COUNT(*) as count FROM schedule WHERE owner_id = $owner_id")->fetch_assoc()['count'];
                    ?></span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /.col -->
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box bg-success">
                <span class="info-box-icon"><i class="fa fa-rupee-sign"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Payments</span>
                    <span class="info-box-number">₹ <?php
                        $row = $conn->query("SELECT COALESCE(SUM(CAST(amount AS DECIMAL(10,2))), 0) AS amount FROM payment WHERE owner_id = $owner_id")->fetch_assoc();
                        echo $row['amount'] == null ? '0' : number_format($row['amount'], 2);
                    ?></span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 70%"></div>
                    </div>

                </div>
            </div>
        </div>

        <!-- /.col-md-6 -->
    </div>

    <div class="row">
        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box bg-primary">
                <span class="info-box-icon"><i class="fa fa-route"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Routes</span>
                    <span class="info-box-number"><?php 
                        // Routes used by this owner's schedules
                        echo $conn->query("SELECT COUNT(DISTINCT route_id) as count FROM schedule WHERE owner_id = $owner_id")->fetch_assoc()['count'];
                    ?></span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 50%"></div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-md-3 col-sm-6 col-12">
            <div class="info-box bg-warning">
                <span class="info-box-icon"><i class="fa fa-comment-dots"></i></span>

                <div class="info-box-content">
                    <span class="info-box-text">Feedbacks Received</span>
                    <span class="info-box-number"><?php 
                        // Feedbacks for this owner's passengers/boats
                        echo $conn->query("SELECT COUNT(*) as count FROM feedback WHERE owner_id = $owner_id")->fetch_assoc()['count'];
                    ?></span>

                    <div class="progress">
                        <div class="progress-bar" style="width: 50%"></div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- /.row -->
</div>
<!-- /.container-fluid -->
</div>
<!-- /.content -->
<!-- /.col -->
</div>
<!-- /.row -->

</div>
