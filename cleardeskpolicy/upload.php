<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clear Desk Policy</title>
</head>
<body>
<h4>Upload Clear Desk Policy</h4>
    <form id="uploadForm" enctype="multipart/form-data">
        <input type="file" name="file" id="file">

        <button type="button" onclick="uploadFile()">Upload</button>
    </form>

    <div id="result"></div>
    <br>
<a href="index.php">Back</a>
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
<script>
    function uploadFile() {
    var formData = new FormData($('#uploadForm')[0]);

    $.ajax({
        url: 'upload.php',
        type: 'POST',
        data: formData,
        contentType: false,
        processData: false,
        success: function(response) {
            $('#result').html(response);
        }
    });
}

</script>
<?php
include "../../conection.php"; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['file'])&& $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
        
        $holiday = basename($_FILES['file']['name']);
        $holi = $_FILES['file']['tmp_name'];
       
        $holiday1 = "../../home/cleardeskpolicy/$holiday";
    

        if (move_uploaded_file($holi, $holiday1)) {
            // File uploaded successfully, you can store additional data in the database

            // Example: Insert into a database table
            $sql = "INSERT INTO cleardeskpolicy(name, upload_date) VALUES ('$holiday', NOW())";
            // Execute your database query here
            $result = mysqli_query($db, $sql);
            if($result){
                echo 'File uploaded successfully.';
            }
       
        } else {
            echo 'Error uploading file.';
        }
    } else {
        echo 'File not found.';
    }
} else {
    // echo 'Invalid request.';
}

?>