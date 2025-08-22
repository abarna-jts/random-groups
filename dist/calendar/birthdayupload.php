<?php include 'navbar/header.php';?>
<body>
<h4>Upload Birthday Reports</h4>
    <form id="uploadForm" enctype="multipart/form-data">
        <input type="file" name="file" id="file">

        <button type="button" onclick="uploadFile()">Upload</button>
    </form>

    <div id="result"></div>
    <br>

    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>4
    <script src="script.js"></script>

<script>
    function uploadFile() {
    var formData = new FormData($('#uploadForm')[0]);

    $.ajax({
        url: 'birthdayupload.php',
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
include "../../connection.php"; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['file'])&& $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
        
        $holiday = basename($_FILES['file']['name']);
        $holi = $_FILES['file']['tmp_name'];
       $birthday="birthdayfile.pdf";
        $holiday1 = "../calendar/files/$birthday";
    

        if (move_uploaded_file($holi, $holiday1)) {
            // File uploaded successfully, you can store additional data in the database
        
            // Example: Delete all records from a table
            $deleteQuery = "DELETE FROM birthday";
            $deleteResult = mysqli_query($db, $deleteQuery);
        
            if ($deleteResult) {
                // Example: Insert into a database table
                $sql = "INSERT INTO birthday(file_name, uploaddate) VALUES ('$birthday', NOW())";
                // Execute your database query here
                $result = mysqli_query($db, $sql);
        
                if ($result) {
                    echo 'File uploaded successfully.';
                } else {
                    echo 'Error inserting data into the database.';
                }
            } else {
                echo 'Error deleting records from the database.';
            }
        } else {
            echo 'Error uploading file.';
        }
}} else {
    // echo 'Invalid request.';
}

?>
<style>
    .calendar{
        display:none;
    }
    .birthday{
        display: block;
    }
    .holiday{
        display: none;

    }
    .events{
        display: none;
    }
</style>
