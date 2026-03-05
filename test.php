<?php

$insert = false;
$update = false;
$delete = false;

$servername = "localhost";
$username = "root";
$password = "";
$database = "notes";

$conn = mysqli_connect($servername, $username, $password, $database);

if (!$conn) {
    die("Sorry, we failed to connect: " . mysqli_connect_error());
}

// ================= Delete =================
if (isset($_GET['delete'])) {
    $sno = $_GET['delete'];
    $sql = "DELETE FROM `notes` WHERE `sno` = $sno";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        // redirect to avoid repeated delete alert
        header("Location: /crud/test.php?deleted=true");
        exit();
    }
}

// ================= POST Requests =================
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if (isset($_POST['snoEdit']) && $_POST['snoEdit'] != "") {
        // Update note
        $sno = $_POST["snoEdit"];
        $title = $_POST["titleEdit"];
        $description = $_POST["descriptionEdit"];

        $sql = "UPDATE `notes` SET `title`='$title', `description`='$description' WHERE `sno`='$sno'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // redirect after update to avoid form resubmit
            header("Location: /crud/test.php?updated=true");
            exit();
        } else {
            echo "Update Failed: " . mysqli_error($conn);
        }

    } else {
        // Insert note
        $title = $_POST["title"];
        $description = $_POST["description"];

        $sql = "INSERT INTO `notes` (`title`, `description`) VALUES ('$title', '$description')";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            // redirect after insert
            header("Location: /crud/test.php?inserted=true");
            exit();
        } else {
            echo "Error ---> " . mysqli_error($conn);
        }
    }
}

// ================= Alert Flags =================
if (isset($_GET['inserted'])) $insert = true;
if (isset($_GET['updated'])) $update = true;
if (isset($_GET['deleted'])) $delete = true;

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>iNotes</title>

    <!-- ✅ Bootstrap 5 (ONLY ONCE) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="//cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="//cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>

    <script>
        $(document).ready(function () {
            $('#myTable').DataTable();
        });
    </script>
    <style>

/* ===== Background ===== */
body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    font-family: 'Segoe UI', sans-serif;
}

/* ===== Container Cards ===== */
.container{
    background:white;
    padding:25px;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

/* ===== Headings ===== */
h2{
    font-weight:700;
    color:#444;
}

/* ===== Form Inputs ===== */
.form-control{
    border-radius:10px;
    border:1px solid #ddd;
    transition:all 0.3s ease;
}

.form-control:focus{
    border-color:#667eea;
    box-shadow:0 0 8px rgba(102,126,234,0.4);
}

/* ===== Buttons ===== */
.btn{
    border-radius:8px;
    transition:all 0.3s ease;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 5px 10px rgba(0,0,0,0.2);
}

/* ===== Table Styling ===== */
table{
    background:white;
    border-radius:10px;
    overflow:hidden;
}

thead{
    background:#667eea;
    color:white;
}

table tbody tr{
    transition:0.3s;
}

table tbody tr:hover{
    background:#f2f2ff;
    transform:scale(1.01);
}

/* ===== Action Buttons ===== */
.btn-primary{
    background:#667eea;
    border:none;
}

.btn-danger{
    background:#ff4b5c;
    border:none;
}

.btn-success{
    background:#00c896;
    border:none;
}

/* ===== Modal ===== */
.modal-content{
    border-radius:15px;
}

/* ===== Alert Animation ===== */
.alert{
    animation:fadeSlide 0.5s ease;
}

@keyframes fadeSlide{
    from{
        opacity:0;
        transform:translateY(-20px);
    }
    to{
        opacity:1;
        transform:translateY(0);
    }
}

</style>

</head>

<body>

<div class="container my-3">
    <?php
    if($insert){
        echo "<div class='alert alert-success alert-dismissible fade show auto-dismiss' role='alert'>
        <strong>Success!</strong> Note inserted successfully.
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    }

    if($update){
        echo "<div class='alert alert-info alert-dismissible fade show auto-dismiss' role='alert'>
        <strong>Updated!</strong> Record updated successfully.
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    }

    if($delete){
        echo "<div class='alert alert-warning alert-dismissible fade show auto-dismiss' role='alert'>
        <strong>Deleted!</strong> Record deleted successfully.
        <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
        </div>";
    }
    ?>
</div>

    <!-- =================== EDIT MODAL =================== -->
    <div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content shadow-lg">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">✏ Edit Note</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <form action="" method="post">
                   
                    <div class="modal-body">

                        <!-- Hidden ID (future update ke liye useful) -->
                        <input type="hidden" name="snoEdit" id="snoEdit">

                        <!-- Title -->
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="titleEdit" name="titleEdit" placeholder="Title"
                                required>
                            <label for="titleEdit">Note Title</label>
                        </div>

                        <!-- Description -->
                        <div class="form-floating">
                            <textarea class="form-control" placeholder="Description" id="descriptionEdit"
                                name="descriptionEdit" style="height: 120px" required></textarea>
                            <label for="descriptionEdit">Note Description</label>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="submit" class="btn btn-success">
                            💾 Save Changes
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!-- =================== ADD NOTE =================== -->
    <div class="container my-5">
        <h2>Add a Note</h2>
        <form action="" method="post">
            <div class="mb-3">
                <input type="text" class="form-control" name="title" placeholder="Note Title" required>
            </div>

            <div class="mb-3">
                <textarea class="form-control" name="description" placeholder="Note Description" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Add Note</button>
        </form>
    </div>
    <!-- =================== TABLE =================== -->
    <div class="container my-4">
        <table class="table" id="myTable">
            <thead>
                <tr>
                    <th>S.No</th>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php
$sql = "SELECT * FROM `notes`";
$result = mysqli_query($conn, $sql);
$sno = 0;

while($row = mysqli_fetch_assoc($result)){
  $sno++;
  echo "<tr>
    <td>$sno</td>
    <td>".$row['title']."</td>
    <td>".$row['description']."</td>
    <td><button class='edit btn btn-sm btn-primary' id='".$row['sno']."'>Edit</button>
<button class='delete btn btn-sm btn-danger' id='".$row['sno']."'>Delete</button></td>
  </tr>";
}
?>

            </tbody>
        </table>
    </div>
    <!-- =============================================== -->

<script>
let edits = document.getElementsByClassName('edit');

Array.from(edits).forEach((element) => {
    element.addEventListener("click", (e) => {

        let tr = e.target.closest("tr");

        let title = tr.getElementsByTagName("td")[1].innerText;
        let description = tr.getElementsByTagName("td")[2].innerText;

        document.getElementById("titleEdit").value = title;
        document.getElementById("descriptionEdit").value = description;

        document.getElementById("snoEdit").value = e.target.id;

        var myModal = new bootstrap.Modal(document.getElementById('editModal'));
        myModal.show();

    });
});


let deletes = document.getElementsByClassName('delete');

Array.from(deletes).forEach((element) => {
    element.addEventListener("click", (e) => {

        let sno = e.target.id;

        if(confirm("Are you sure you want to delete this note?")){
            window.location = `/crud/test.php?delete=${sno}`;
        }

    });
});

</script>
<script>
    // Auto-dismiss alerts after 3 seconds (3000 ms)
    window.setTimeout(function() {
        let alerts = document.getElementsByClassName('auto-dismiss');
        Array.from(alerts).forEach(function(alert) {
            let bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 2000);
    // Remove query parameters after page load
if (window.history.replaceState) {
    let url = window.location.href.split('?')[0];
    window.history.replaceState({}, document.title, url);
}
</script>


</body>

</html>