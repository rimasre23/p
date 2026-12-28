<?php
$xml = simplexml_load_file("trainees.xml");
$message = "";

$tab = "list";
if (isset($_GET['tab'])) {
    $tab = $_GET['tab'];
}

if (isset($_POST['add_btn'])) {
    $newTrainee = $xml->addChild("trainee");
    $newTrainee->addChild("name", $_POST['name']);
    $newTrainee->addChild("email", $_POST['email']);
    $newTrainee->addChild("course", $_POST['course']);
    $newTrainee->addChild("code", $_POST['code']);
    
    $xml->asXML("trainees.xml");
    $message = "Trainee added successfully!";
    $tab = "list";
}

if (isset($_POST['delete_btn'])) {
    $deleteEmail = $_POST['delete_email'];
    $i = 0;
    foreach ($xml->trainee as $t) {
        if ($t->email == $deleteEmail) {
            unset($xml->trainee[$i]);
            $message = "Trainee deleted successfully!";
            break;
        }
        $i++;
    }
    $xml->asXML("trainees.xml");
    $tab = "list";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enrolled Trainees Options</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #d9d9d9;
            display: flex;
            justify-content: center;
            padding-top: 40px;
        }
        .panel {
            background-color: #e6e6e6;
            width: 650px;
            padding: 30px;
            border-radius: 8px;
            text-align: center;
        }
        .btn-group {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-bottom: 25px;
        }
        .btn {
            padding: 10px 18px;
            border: none;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-add { background-color: #2e5a27; color: white; }
        .btn-delete { background-color: #8b2635; color: white; }
        .btn-list { background-color: #ffffff; color: #222; border: 1px solid #ccc; }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #999;
            padding: 10px;
            font-size: 14px;
            text-align: center;
        }
        th { background-color: #f2f2f2; }
        .form-box {
            background: white;
            padding: 20px;
            border-radius: 5px;
            border: 1px solid #bbb;
            text-align: left;
        }
        .form-box input {
            width: 95%;
            padding: 8px;
            margin: 6px 0 14px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .msg { color: green; font-weight: bold; margin-bottom: 15px; }
        .back-link { display: inline-block; margin-top: 20px; color: #333; font-size: 13px; }
    </style>
</head>
<body>

<div class="panel">
    <h2>Enrolled Trainees Options</h2>

    <div class="btn-group">
        <a href="xml_menu.php?tab=add" class="btn btn-add">1. Add New Trainee</a>
        <a href="xml_menu.php?tab=delete" class="btn btn-delete">2. Delete Trainee</a>
        <a href="xml_menu.php?tab=list" class="btn btn-list">3. List Enrolled Trainees</a>
    </div>

    <?php
    if ($message != "") {
        echo "<div class='msg'>$message</div>";
    }
    ?>


    <?php if ($tab == "add") { ?>
        <div class="form-box">
            <h3>Add New Trainee</h3>
            <form method="POST" action="xml_menu.php">
                <label>Name:</label>
                <input type="text" name="name" required>
                
                <label>Email:</label>
                <input type="email" name="email" required>
                
                <label>Course:</label>
                <input type="text" name="course" required>
                
                <label>Code:</label>
                <input type="text" name="code" required>
                
                <button type="submit" name="add_btn" class="btn btn-add">Save Trainee</button>
            </form>
        </div>
    <?php } ?>

    <?php if ($tab == "delete") { ?>
        <div class="form-box">
            <h3>Delete Trainee</h3>
            <form method="POST" action="xml_menu.php">
                <label>Enter Trainee Email to Delete:</label>
                <input type="email" name="delete_email" required>
                
                <button type="submit" name="delete_btn" class="btn btn-delete">Confirm Delete</button>
            </form>
        </div>
    <?php } ?>

    <?php if ($tab == "list") { ?>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
                <th>Code</th>
            </tr>
            <?php foreach ($xml->trainee as $t) { ?>
            <tr>
                <td><?php echo $t->name; ?></td>
                <td><?php echo $t->email; ?></td>
                <td><?php echo $t->course; ?></td>
                <td><?php echo $t->code; ?></td>
            </tr>
            <?php } ?>
        </table>
    <?php } ?>

    <a href="index.html" class="back-link">← Back to Website Home</a>
</div>

</body>
</html>