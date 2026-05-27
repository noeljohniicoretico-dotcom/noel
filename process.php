<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $objective = $_POST['objective'];
    $education = $_POST['education'];
    $skills = $_POST['skills'];

    // File Upload
    $targetDir = "uploads/";
    $fileName = basename($_FILES["photo"]["name"]);
    $targetFile = $targetDir . $fileName;

    move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your CV</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="cv">
    <img src="<?php echo $targetFile; ?>" class="profile">

    <h1><?php echo $name; ?></h1>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Phone:</strong> <?php echo $phone; ?></p>

    <h3>Objective</h3>
    <p><?php echo $objective; ?></p>

    <h3>Education</h3>
    <p><?php echo $education; ?></p>

    <h3>Skills</h3>
    <p><?php echo $skills; ?></p>
</div>

</body>
</html>