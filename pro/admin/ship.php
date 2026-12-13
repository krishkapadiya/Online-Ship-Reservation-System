<?php
if (!isset($file_access)) die("Direct File Access Denied");
$source = 'ship';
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
                                All Ship</h3>
                            <div class='float-right'>
                                <button type="button" class="btn btn-info btn-sm" data-toggle="modal"
                                    data-target="#add">
                                    Add New Ship 
                                </button></div>
                        </div>

                        <div class="card-body">

                            <table id="example1" style="align-items: stretch;"
                                class="table table-hover w-100 table-bordered table-striped<?php //
                                                                                                                                            ?>">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Ship Image</th>
                                        <th>Ship Name</th>
                                        <th>First Class Seat</th>
                                        <th>Second Class Seat</th>
                                        <th style="width: 30%;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Handle query based on role
                                    if (isset($_SESSION['owner_id'])) {
                                        $owner_id = $_SESSION['owner_id'];
                                        $row = $conn->query("SELECT * FROM boat WHERE owner_id = $owner_id");
                                    } else {
                                        // Superadmin sees all
                                        $row = $conn->query("SELECT * FROM boat");
                                    }
                                    
                                    if ($row->num_rows < 1) echo "<tr><td colspan='7' class='text-center'>No Records Yet</td></tr>";
                                    $sn = 0;
                                    while ($fetch = $row->fetch_assoc()) {
                                        $id = $fetch['id'];
                                    ?>

                                    <tr>
                                        <td><?php echo ++$sn; ?></td>
                                        <td>
                                            <?php 
                                            $images = json_decode($fetch['images'], true);
                                            $thumb = (!empty($images)) ? '../' . $images[0] : 'https://cdn-icons-png.freepik.com/512/1924/1924086.png?ga=GA1.1.969078680.1737472727';
                                            ?>
                                            <img src="<?php echo $thumb; ?>" style="width: 60px; height: 45px; object-fit: cover; border-radius: 5px; border: 1px solid #ddd;">
                                        </td>
                                        <td><?php echo $fullname = $fetch['name']; ?></td>
                                        <td><?php echo $fetch['first_seat']; ?></td>
                                        <td><?php echo $fetch['second_seat']; ?></td>
                                        <td>
                                            <form method="POST">
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#edit<?php echo $id ?>">
                                                    Edit
                                                </button> -

                                                <input type="hidden" class="form-control" name="del_boat"
                                                    value="<?php echo $id ?>" required id="">
                                                <button type="button"
                                                 onclick="return confirmAction(event, 'Are you sure about this?')"
                                                    class="btn btn-danger btn-confirm-action"
                                                    data-confirm-msg="Are you sure you want to delete this ship?">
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

                                                                                        ?></h4>
                                                    <button type="button" class="close" data-dismiss="modal"
                                                        aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="" method="post" enctype="multipart/form-data">
                                                        <input type="hidden" class="form-control" name="id"
                                                            value="<?php echo $id ?>" required id="">
                                                        <p>Ship Name : <input type="text" class="form-control"
                                                                name="name" value="<?php echo $fetch['name'] ?>"
                                                                required minlength="3" id=""></p>
                                                        <p>First Class Capacity : <input type="number" min='0'
                                                                class="form-control"
                                                                value="<?php echo $fetch['first_seat'] ?>"
                                                                name="first_seat" required id="">
                                                        </p>
                                                        <p>Second Class Capacity : <input type="number" min='0'
                                                                class="form-control"
                                                                value="<?php echo $fetch['second_seat'] ?>"
                                                                name="second_seat" required id="">
                                                        </p>
                                                        <p>Current Images: <br>
                                                            <?php
                                                            $images = json_decode($fetch['images'], true);
                                                            if ($images) {
                                                                foreach ($images as $img) {
                                                                    echo "<img src='../$img' style='width: 100px; height: 100px; object-fit: cover; margin: 5px; border-radius: 5px;'>";
                                                                }
                                                            } else {
                                                                echo "No images uploaded.";
                                                            }
                                                            ?>
                                                        </p>
                                                        <p>Add More Images (optional): 
                                                            <input type="file" name="images[]" class="form-control" multiple accept="image/*">
                                                            <small class="text-muted">You can select multiple images. New images will be added to the gallery.</small>
                                                        </p>
                                                        <p>
                                                            <div class="custom-control custom-checkbox">
                                                                <input class="custom-control-input" type="checkbox" id="clear_images<?php echo $id ?>" name="clear_images" value="1">
                                                                <label for="clear_images<?php echo $id ?>" class="custom-control-label text-danger">Check this to remove all old images and start fresh</label>
                                                            </div>
                                                        </p>
                                                        <p>

                                                            <input class="btn btn-info" type="submit" value="Edit Ship"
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
                <h4 class="modal-title">Add New Ship
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="" method="post" enctype="multipart/form-data">

                    <table class="table table-bordered">
                        <tr>
                            <th>Ship Name</th>
                            <td><input type="text" class="form-control" name="name" required minlength="3" id=""></td>
                        </tr>
                        <tr>
                            <th>First Class Capacity</th>
                            <td><input type="number" min='0' class="form-control" name="first_seat" required id=""></td>
                        </tr>
                        <tr>
                            <th>Second Class Capacity</th>
                            <td><input type="number" min='0' class="form-control" name="second_seat" required id="">
                            </td>
                        </tr>
                        <tr>
                            <th>Ship Images</th>
                            <td>
                                <input type="file" name="images[]" class="form-control" multiple required accept="image/*">
                                <small class="text-muted">Select one or more images for the gallery.</small>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2">

                                <input class="btn btn-info" type="submit" value="Add Ship" name='submit'>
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
    $name = $_POST['name'];
    $first_seat = $_POST['first_seat'];
    $second_seat = $_POST['second_seat'];
    
    // Handle Image Uploads
    $imagePaths = [];
    if (isset($_FILES['images'])) {
        $files = $_FILES['images'];
        $targetDir = "uploads/ships/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
        
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] == 0) {
                $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $newName = uniqid() . "_" . $i . "." . $ext;
                $targetPath = $targetDir . $newName;
                if (move_uploaded_file($files['tmp_name'][$i], $targetPath)) {
                    $imagePaths[] = "pro/uploads/ships/" . $newName;
                }
            }
        }
    }
    $imagesJson = json_encode($imagePaths);

    if (!isset($name, $first_seat, $second_seat)) {
        alert("Fill Form Properly!");
    } else {
        $owner_id = $_SESSION['owner_id'] ?? 1; // Default to 1 if not set
        $conn = connect();
        //Check if boat exists for this owner
        $check = $conn->query("SELECT * FROM boat WHERE name = '$name' AND owner_id = $owner_id")->num_rows;
        if ($check) {
            alert("Ship with this name already exists!");
        } else {
            $ins = $conn->prepare("INSERT INTO boat (name, first_seat, second_seat, owner_id, images) VALUES (?,?,?,?,?)");
            $ins->bind_param("sssis", $name, $first_seat, $second_seat, $owner_id, $imagesJson);
            $ins->execute();
            alert("Ship Added Successfully!");
            load($_SERVER['PHP_SELF'] . "$me");
        }
    }
}

if (isset($_POST['edit'])) {
    $name = $_POST['name'];
    $first_seat = $_POST['first_seat'];
    $second_seat = $_POST['second_seat'];
    $id = $_POST['id'];
    
    $conn = connect();
    
    // Fetch existing images
    $stmt = $conn->prepare("SELECT images FROM boat WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    $existingImages = json_decode($existing['images'], true) ?: [];

    if (isset($_POST['clear_images']) && $_POST['clear_images'] == 1) {
        // Physically remove old images from server
        foreach ($existingImages as $oldImg) {
            // Use absolute path relative to this file's directory
            // This file is in pro/admin/, so dirname(dirname(__DIR__)) is the root
            $fullPath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $oldImg);
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
        }
        $existingImages = [];
    }

    // Handle New Image Uploads
    if (isset($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        $files = $_FILES['images'];
        $targetDir = "uploads/ships/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);
        
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] == 0) {
                $ext = pathinfo($files['name'][$i], PATHINFO_EXTENSION);
                $newName = uniqid() . "_edit_" . $i . "." . $ext;
                $targetPath = $targetDir . $newName;
                if (move_uploaded_file($files['tmp_name'][$i], $targetPath)) {
                    $existingImages[] = "pro/uploads/ships/" . $newName;
                }
            }
        }
    }
    $imagesJson = json_encode($existingImages);

    if (!isset($name, $first_seat, $second_seat)) {
        alert("Fill Form Properly!");
    } else {
        //Check if boat name exists for other boats
        $check = $conn->query("SELECT * FROM boat WHERE name = '$name' AND id != $id")->num_rows;
        if ($check > 0) {
            alert("Ship name already exists!");
        } else {
            $ins = $conn->prepare("UPDATE boat SET name = ?, first_seat = ?, second_seat = ?, images = ? WHERE id = ?");
            $ins->bind_param("ssssi", $name, $first_seat, $second_seat, $imagesJson, $id);
            $ins->execute();
            alert("Ship Modified!");
            load($_SERVER['PHP_SELF'] . "$me");
        }
    }
}

if (isset($_POST['del_boat'])) {
    $id = $_POST['del_boat'];
    $con = connect();
    
    // Check if the ship is tied to any schedules
    $check_sched = $con->query("SELECT id FROM schedule WHERE boat_id = '$id'");
    if ($check_sched->num_rows > 0) {
        $msg = "Cannot delete this ship! It is currently assigned to " . $check_sched->num_rows . " schedule(s). Please delete those schedules first.";
        if (isset($_POST['ajax'])) {
            echo json_encode(['status' => 'error', 'msg' => $msg]);
            exit;
        }
        alert($msg, "error");
        load($_SERVER['PHP_SELF'] . "$me");
        exit;
    }

    // Fetch image paths before deleting record
    $stmt = $con->prepare("SELECT images FROM boat WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $ship = $stmt->get_result()->fetch_assoc();
    
    $conn_del = $con->query("DELETE FROM boat WHERE id = '$id'");
    if ($con->affected_rows < 1) {
        $msg = "Ship Could Not Be Deleted. An unknown error occurred!";
        if (isset($_POST['ajax'])) {
            echo json_encode(['status' => 'error', 'msg' => $msg]);
            exit;
        }
        alert($msg, "error");
        load($_SERVER['PHP_SELF'] . "$me");
    } else {
        // Physically remove images from server after successful DB delete
        if ($ship && $ship['images']) {
            $images = json_decode($ship['images'], true);
            if ($images) {
                foreach ($images as $img) {
                    $fullPath = dirname(dirname(__DIR__)) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $img);
                    if (file_exists($fullPath)) {
                        unlink($fullPath);
                    }
                }
            }
        }
        $msg = "Ship Deleted Successfully!";
        if (isset($_POST['ajax'])) {
            echo json_encode(['status' => 'success', 'msg' => $msg]);
            exit;
        }
        alert($msg, "success");
        load($_SERVER['PHP_SELF'] . "$me");
    }
}
?>
