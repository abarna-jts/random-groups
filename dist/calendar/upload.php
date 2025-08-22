<?php include 'navbar/header.php';?>
<body>
<h4>Upload Holidays Report</h4>
    <form id="uploadForm" enctype="multipart/form-data">
        <input type="file" name="file" id="file">

        <button type="button" onclick="uploadFile()">Upload</button>
    </form>

    <br>
   
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
    <script src="script.js"></script>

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
include "../../connection.php"; // Include your database connection file

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_FILES['file'])&& $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {
        
        $holiday1 = basename($_FILES['file']['name']);
        $holi = $_FILES['file']['tmp_name'];
       $holiday="holidayfile.pdf";
        $holiday1 = "../calendar/files/$holiday";
    

        if (move_uploaded_file($holi, $holiday1)) {
            // File uploaded successfully, you can store additional data in the database
        
            // Example: Delete all records from a table
            $deleteQuery = "DELETE FROM calendar";
            $deleteResult = mysqli_query($db, $deleteQuery);
        
            if ($deleteResult) {
                // Example: Insert into a database table
                $sql = "INSERT INTO calendar(file_name, upload_date) VALUES ('$holiday', NOW())";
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
 <div id="result"></div>
<style>
    .calendar{
        display:none;
    }
    .birthday{
        display: none;
    }
    .holiday{
        display: block;

    }
    .events{
        display: none;
    }
</style>
