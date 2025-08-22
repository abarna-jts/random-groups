<?php include 'navbar/header.php'; 

include '../../connection.php';
$sql = "SELECT file_name FROM birthday WHERE id = (SELECT MAX(id) FROM birthday);";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $maxid = $row['file_name'];
//    echo $maxid;
} else {
    echo "No records found in the birthday table.";
}


?>
<div style="margin:-20px 5px 0px 5px !important;">
<embed type="application/pdf" src="./files/<?php echo $maxid; ?>"width="1275" height="655">
</div>
<?php
//  include "navbar/footer.php"; 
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




