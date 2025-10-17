<?php
require_once('process/dbh.php');
session_start();

// Validate and sanitize GET parameters
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$pid = isset($_GET['pid']) ? intval($_GET['pid']) : 0;

if ($id > 0 && $pid > 0) {
    // Fetch project and employee data
    $sql = "SELECT pid, project.eid, pname, duedate, subdate, mark, points, firstName, lastName, base, bonus, total 
            FROM `project`, `rank`, `employee`, `salary`  
            WHERE project.eid = $id 
              AND project.pid = $pid 
              AND project.eid = rank.eid 
              AND salary.id = project.eid 
              AND employee.id = project.eid 
              AND employee.id = rank.eid";

    $result = mysqli_query($conn, $sql);

    if (!$result || mysqli_num_rows($result) == 0) {
        die("No matching project or employee found.");
    }

    $res = mysqli_fetch_assoc($result);
    $pname = $res['pname'];
    $duedate = $res['duedate'];
    $subdate = $res['subdate'];
    $firstName = $res['firstName'];
    $lastName = $res['lastName'];
    $mark = $res['mark'];
    $points = $res['points'];
    $base = $res['base'];
    $bonus = $res['bonus'];
    $total = $res['total'];

} else {
    die("Invalid employee ID or project ID.");
}

// Handle POST submission
if (isset($_POST['update'])) {
    $eid = intval($_POST['eid']);
    $pid = intval($_POST['pid']);
    $mark = floatval($_POST['mark']);
    $points = floatval($_POST['points']);
    $base = floatval($_POST['base']);
    $bonus = floatval($_POST['bonus']);

    $upPoint = $points + $mark;
    $upBonus = $bonus + $mark;
    $upSalary = $base + ($upBonus * $base) / 100;

    // Update queries
    $update1 = mysqli_query($conn, "UPDATE `project` SET `mark`='$mark' WHERE eid=$eid AND pid=$pid");
    $update2 = mysqli_query($conn, "UPDATE `rank` SET `points`='$upPoint' WHERE eid=$eid");
    $update3 = mysqli_query($conn, "UPDATE `salary` SET `bonus`='$upBonus', `total`='$upSalary' WHERE id=$eid");

    if ($update1 && $update2 && $update3) {
        echo "<script>alert('Mark updated successfully!'); window.location.href='assignproject.php';</script>";
        exit();
    } else {
        echo "<script>alert('Failed to update record.');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Project Mark | Employee Management System</title>
    <link href="vendor/mdi-font/css/material-design-iconic-font.min.css" rel="stylesheet" media="all">
    <link href="vendor/font-awesome-4.7/css/font-awesome.min.css" rel="stylesheet" media="all">
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,700" rel="stylesheet">
    <link href="vendor/select2/select2.min.css" rel="stylesheet" media="all">
    <link href="vendor/datepicker/daterangepicker.css" rel="stylesheet" media="all">
    <link href="css/main.css" rel="stylesheet" media="all">
</head>
<body>
<header>
    <nav>
        <h1>EMS</h1>
        <ul id="navli">
            <li><a class="homeblack" href="aloginwel.php">HOME</a></li>
            <li><a class="homeblack" href="addemp.php">Add Employee</a></li>
            <li><a class="homeblack" href="viewemp.php">View Employee</a></li>
            <li><a class="homeblack" href="assign.php">Assign Project</a></li>
            <li><a class="homered" href="assignproject.php">Project Status</a></li>
            <li><a class="homeblack" href="salaryemp.php">Salary Table</a></li>
            <li><a class="homeblack" href="empleave.php">Employee Leave</a></li>
            <li><a class="homeblack" href="alogin.html">Log Out</a></li>
        </ul>
    </nav>
</header>

<div class="divider"></div>

<div class="page-wrapper bg-blue p-t-100 p-b-100 font-robo">
    <div class="wrapper wrapper--w680">
        <div class="card card-1">
            <div class="card-heading"></div>
            <div class="card-body">
                <h2 class="title">Project Mark</h2>
                <form action="" method="POST">

                    <div class="input-group">
                        <p>Project Name</p>
                        <input class="input--style-1" type="text" name="pname" value="<?= $pname ?>" readonly>
                    </div>

                    <div class="input-group">
                        <p>Employee Name</p>
                        <input class="input--style-1" type="text" name="firstName" value="<?= $firstName . " " . $lastName ?>" readonly>
                    </div>

                    <div class="row row-space">
                        <div class="col-2">
                            <div class="input-group">
                                <p>Due Date</p>
                                <input class="input--style-1" type="text" name="duedate" value="<?= $duedate ?>" readonly>
                            </div>
                        </div>
                        <div class="col-2">
                            <div class="input-group">
                                <p>Submission Date</p>
                                <input class="input--style-1" type="text" name="subdate" value="<?= $subdate ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <div class="input-group">
                        <p>Assign Mark</p>
                        <input class="input--style-1" type="number" name="mark" value="<?= $mark ?>" required>
                    </div>

                    <!-- Hidden Fields -->
                    <input type="hidden" name="eid" value="<?= $id ?>">
                    <input type="hidden" name="pid" value="<?= $pid ?>">
                    <input type="hidden" name="points" value="<?= $points ?>">
                    <input type="hidden" name="base" value="<?= $base ?>">
                    <input type="hidden" name="bonus" value="<?= $bonus ?>">
                    <input type="hidden" name="total" value="<?= $total ?>">

                    <div class="p-t-20">
                        <button class="btn btn--radius btn--green" type="submit" name="update">Assign Mark</button>
                    </div>
                </form>
                <br>
            </div>
        </div>
    </div>
</div>
</body>
</html>
