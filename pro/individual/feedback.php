<?php
if (!isset($file_access)) die("Direct File Access Denied");
?>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="callout callout-info elevation-1" style="border-left-color: #0891b2; background: #f0fdfa; border-radius: 8px;">
                    <h5 class="font-weight-bold text-info"><i class="fas fa-comment-dots mr-2"></i> Feedback Portal</h5>
                    <p class="mb-0">We value your thoughts! Share your experience or report issues. We typically respond within 24 hours.</p>
                </div>

                <div class="card elevation-2" style="border-radius: 12px; overflow: hidden;">
                    <div class="card-header d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); color: white; padding: 18px 25px;">
                        <h5 class="m-0 font-weight-bold"><i class="fas fa-list mr-2"></i> Your Feedback History</h5>
                        <button type="button" class="btn btn-sm btn-light elevation-1 font-weight-bold" style="border-radius: 8px; color: #0891b2;" data-toggle="modal" data-target="#addFeedback">
                            + NEW FEEDBACK
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id='example1'>
                                <thead class="bg-light">
                                    <tr>
                                        <th class="px-4">#</th>
                                        <th>Your Message</th>
                                        <th>Official Response</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sn = 0;
                                    $query_fb = getFeedbacks();
                                    while ($row_fb = $query_fb->fetch_assoc()) {
                                        $sn++;
                                    ?>
                                        <tr>
                                            <td class="px-4 align-middle"><?php echo $sn; ?></td>
                                            <td class="align-middle" style="max-width: 400px;"><?php echo htmlspecialchars($row_fb['message']); ?></td>
                                            <td class="align-middle">
                                                <?php if($row_fb['response'] == NULL): ?>
                                                    <span class="text-muted italic"><i class="far fa-clock mr-1"></i> Awaiting response...</span>
                                                <?php else: ?>
                                                    <div class="p-2 rounded bg-light border" style="font-size: 14px;">
                                                        <i class="fas fa-reply mr-1 text-info"></i> <?php echo htmlspecialchars($row_fb['response']); ?>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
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

<div class="modal fade" id="addFeedback" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 12px; border: none; overflow: hidden;">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); color: white;">
                <h5 class="modal-title font-weight-bold">Send New Feedback</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <form action="" method="post">
                    <div class="form-group mb-4">
                        <label class="text-muted font-weight-bold small">SEND TO</label>
                        <select name="to_who" class="form-control form-control-lg" style="border-radius: 8px; background: #f8fafc;" required>
                            <option value="">System Administrator (General)</option>
                            <?php
                            $owners_list = connect()->query("SELECT id, name FROM owners");
                            while($ow_item = $owners_list->fetch_assoc()){
                                echo "<option value='".$ow_item['id']."'>Ship Owner: ".$ow_item['name']."</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group mb-4">
                        <label class="text-muted font-weight-bold small">YOUR MESSAGE</label>
                        <textarea name="message" class="form-control" style="border-radius: 8px; background: #f8fafc;" rows="6" placeholder="Describe your concern or feedback in detail..." required minlength="10"></textarea>
                    </div>

                    <button type="submit" name="sendFeedback" class="btn btn-block btn-lg elevation-2 mt-4" style="background: linear-gradient(135deg, #0891b2 0%, #06b6d4 100%); color: white; border-radius: 10px; font-weight: 700;">
                        SUBMIT FEEDBACK <i class="fas fa-paper-plane ml-2"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php 
if (isset($_POST['sendFeedback'])) {
    $fb_msg = $_POST['message'];
    $to_id = $_POST['to_who']; 
    if($to_id == '') $to_id = null;
    
    $isSent = sendFeedback($fb_msg, $to_id);
    if ($isSent) {
        echo "<script>alert('Feedback sent! We will review it shortly.'); window.location='individual.php?page=feedback';</script>";
    } else {
        echo "<script>alert('Failed to send feedback. Please try again later.');</script>";
    }
}
?>
