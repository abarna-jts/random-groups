<?php include 'navbar/header.php'; 

include '../../connection.php';
$sql = "SELECT file_name FROM calendar WHERE id = (SELECT MAX(id) FROM calendar);";
$result = $db->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $maxid = $row['file_name'];
//    echo $maxid;
} else {
    echo "No records found in the calendar table.";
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
        display: none;
    }
    .holiday{
        display: block;

    }
    .events{
        display: none;
    }
</style>