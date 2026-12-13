<?php
if (!isset($file_access)) die("Direct File Access Denied");
$source = 'route';
$me = "?page=$source"
?>

<div class="content">
    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">
                                All Routes</h3>
                            <div class='float-right'>
                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                    data-target="#add">
                                    Add New Route 
                                </button></div>
                        </div>

                        <div class="card-body">

                            <table id="example1" style="align-items: stretch;"
                                class="table table-hover w-100 table-bordered table-striped<?php //
                                                                                                                                            ?>">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>From</th>
                                        <th>To</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Get owner_id from session and show only this owner's routes
                                    $owner_id = $_SESSION['owner_id'] ?? 0;
                                    $row = $conn->query("SELECT * FROM route WHERE owner_id = $owner_id");
                                    if ($row->num_rows < 1) echo "No Records Yet";
                                    $sn = 0;
                                    while ($fetch = $row->fetch_assoc()) {
                                        $id = $fetch['id'];
                                    ?>

                                    <tr>
                                        <td><?php echo ++$sn; ?></td>
                                        <td><?php echo $fetch['start']; ?></td>
                                        <td><?php echo $fetch['stop'];

                                                $fullname = $fetch['start'] . " to " . $fetch['stop']; ?></td>
                                        <td>
                                            <form method="POST">
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#edit<?php echo $id ?>">
                                                    Edit
                                                </button> -

                                                <input type="hidden" class="form-control" name="del_boat"
                                                    value="<?php echo $id ?>" required id="">
                                                <button type="button"
                                                    class="btn btn-danger btn-confirm-action"
                                                    data-confirm-msg="Are you sure you want to delete this route?">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="edit<?php echo $id ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Editing <?php echo $fullname;


                                                                                        ?> </h4>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="" method="post">
                                                        <input type="hidden" class="form-control" name="id"
                                                            value="<?php echo $id ?>" required id="">
                                                        <p>From : <input type="text" class="form-control"
                                                                value="<?php echo $fetch['start'] ?>" name="start"
                                                                required id="">
                                                        </p>
                                                        <p> To : <input type="text" class="form-control"
                                                                value="<?php echo $fetch['stop'] ?>" name="stop"
                                                                required id="">
                                                        </p>
                                                        <p>

                                                            <input class="btn btn-info" type="submit" value="Edit Route"
                                                                name='edit'>
                                                        </p>
                                                    </form>
                                                    <div class="modal-footer justify-content-between">
                                                        <button type="button" class="btn btn-default"
                                                            data-dismiss="modal">Close</button>
                                                    </div>
                                                </div>
                                                <!-- /.modal-content -->
                                            </div>
                                            <!-- /.modal-dialog -->
                                        </div>
                                        <!-- /.modal -->
                                        <?php
                                    }
                                        ?>

                                </tbody>
                               
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
</div>
</div>
</div>
</section>
</div>

<div class="modal fade" id="add">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" align="center">
            <div class="modal-header">
                <h4 class="modal-title">Add New Route 
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post">

                    <table class="table table-bordered">

                        <tr>
                            <th>From</th>
                            <td><input type="text" class="form-control" name="start" required id=""></td>
                        </tr>
                        <tr>
                            <th>To</th>
                            <td><input type="text" class="form-control" name="stop" required id="">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">

                                <input class="btn btn-info" type="submit" value="Add Route" name='submit'>
                            </td>
                        </tr>
                    </table>
                </form>



            </div>

        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>

<?php

if (isset($_POST['submit'])) {
    $start = $_POST['start'];
    $stop = $_POST['stop'];
    if (!isset($stop, $start)) {
        alert("Fill Form Properly!");
    } else {
        $owner_id = $_SESSION['owner_id'] ?? 0;
        $conn = connect();

        $ins = $conn->prepare("INSERT INTO route (start,stop,owner_id) VALUES (?,?,?)");
        $ins->bind_param("ssi", $start, $stop, $owner_id);
        $ins->execute();
        alert("Route Added!");
        load($_SERVER['PHP_SELF'] . "$me");
    }
}

if (isset($_POST['edit'])) {
    $start = $_POST['start'];
    $stop = $_POST['stop'];
    $id = $_POST['id'];
    if (!isset($start, $stop)) {
        alert("Fill Form Properly!");
    } else {
        $conn = connect();
        $ins = $conn->prepare("UPDATE route SET start = ?, stop = ? WHERE id = ?");
        $ins->bind_param("ssi", $start, $stop, $id);
        $ins->execute();
        alert("Route Modified!");
        load($_SERVER['PHP_SELF'] . "$me");
    }
}

if (isset($_POST['del_boat'])) {
    $id = $_POST['del_boat'];
    $con = connect();
    
    // Check if route is tied to any schedules
    $check_sched = $con->query("SELECT id FROM schedule WHERE route_id = '$id'");
    if ($check_sched->num_rows > 0) {
        $msg = "Cannot delete this route! It is currently linked to " . $check_sched->num_rows . " active schedule(s). Please delete those schedules first.";
        if (isset($_POST['ajax'])) {
            echo json_encode(['status' => 'error', 'msg' => $msg]);
            exit;
        }
        alert($msg, "error");
        load($_SERVER['PHP_SELF'] . "$me");
        exit;
    }

    $conn = $con->query("DELETE FROM route WHERE id = '$id'");
    if ($con->affected_rows < 1) {
        $msg = "Route Could Not Be Deleted. An unknown error occurred!";
        if (isset($_POST['ajax'])) {
            echo json_encode(['status' => 'error', 'msg' => $msg]);
            exit;
        }
        alert($msg, "error");
        load($_SERVER['PHP_SELF'] . "$me");
    } else {
        $msg = "Route Deleted Successfully!";
        if (isset($_POST['ajax'])) {
            echo json_encode(['status' => 'success', 'msg' => $msg]);
            exit;
        }
        alert($msg, "success");
        load($_SERVER['PHP_SELF'] . "$me");
    }
}
?>
