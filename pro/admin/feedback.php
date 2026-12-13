<?php
if (!isset($file_access)) die("Direct File Access Denied");
$source = 'boat';
$me = "?page=$source";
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
                                All Feedbacks</h3>
                        </div>

                        <div class="card-body">

                            <table id="example1" style="align-items: stretch;"
                                class="table table-hover w-100 table-bordered table-striped<?php //
                                                                                                                                            ?>">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Passenger</th>
                                        <th>Message</th>
                                        <th>Status</th>
                                        <th style="width: 30%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Get owner_id from session
                                    $owner_id = $_SESSION['owner_id'] ?? 0;
                                    $whereClause = "";
                                    if(isset($_SESSION['owner_id'])) {
                                        // If Owner: Only show feedback explicitly sent to them
                                        $whereClause = "WHERE f.owner_id = '$owner_id'";
                                    } else {
                                        // If Admin: Show generic feedback (system-wide) OR all feedback
                                        // For now let's show feedback where owner_id is NULL (system feedback)
                                        $whereClause = "WHERE f.owner_id IS NULL"; 
                                    }

                                    $row = $conn->query("SELECT f.* FROM feedback f $whereClause ORDER BY f.response ASC");
                                    
                                    if ($row->num_rows < 1) echo "No Feedbacks Yet";
                                    $sn = 0;
                                    while ($fetch = $row->fetch_assoc()) {
                                        $id = $fetch['id'];
                                    ?>

                                    <tr>
                                        <td><?php echo ++$sn; ?></td>
                                        <td><?php echo $fullname = getIndividualName($fetch['user_id']); ?></td>
                                        <td><?php echo $fetch['message']; ?></td>
                                        <td><?php echo $response = $fetch['response']; ?></td>
                                        <td>
                                            <form method="POST">
                                                <?php
                                                    if ($response == NULL) {
                                                    ?>
                                                <button type="button" class="btn btn-info" data-toggle="modal"
                                                    data-target="#edit<?php echo $id ?>">
                                                    Reply
                                                </button>
                                                <?php
                                                    } else {
                                                        echo "No action";
                                                    }
                                                    ?>


                                            </form>
                                        </td>
                                    </tr>

                                    <div class="modal fade" id="edit<?php echo $id ?>">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h4 class="modal-title">Replying to <?php echo $fullname; ?>'s
                                                        Message</h4>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="" method="post">
                                                        <input type="hidden" class="form-control" name="id"
                                                            value="<?php echo $id ?>" required id="">
                                                        <p>Reply : <textarea class="form-control" name="reply" required
                                                                minlength="3"></textarea>

                                                        <p>

                                                            <input class="btn btn-info" type="submit" value="Reply"
                                                                name='send_reply'>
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
<?php

if (isset($_POST['send_reply'])) {
    $reply = $_POST['reply'];
    $id = $_POST['id'];
    $page = basename($_SERVER['PHP_SELF']);
    if (replyTo($id, $reply)) {
        echo "<script>alert('Reply sent!');window.location='$page?page=feedback'</script>";
    } else {
        echo "<script>alert('Reply could not be sent!');window.location='$page?page=feedback'</script>";
    }
}

?>
