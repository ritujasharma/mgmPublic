<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$RgNo = $_GET['PRN'];
?>
<html>
<head>

<style type="text/css">
 table thead tr {
    background-color:#d8d6d4;
}
table thead th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:12px;
    padding:2px !important;
    padding-left:10px !important;
    
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

</head>
<body>			

<?php 

echo $ExamForm = "SELECT * FROM ExamForms WHERE EfRgId='$RgNo' ORDER BY EfId ASC";
$QryExamForm = fexecute($ExamForm);
$TotalRecord = fnum_rows($QryExamForm);

if ($TotalRecord == 0) {
	echo "<p style='color:red;'>PRN Not Found...!</p>";
}else{
	while ($Fetch = farray_fetch($QryExamForm)) {
	extract($Fetch);
	?>
	<a href="ApprovMarkStatementBulk.php?A=<?echo base64_encode($EfId);?>" target="_blank" >
		<i class="fa fa-file-pdf-o" aria-hidden="true" title="New Marksheet" 
		style="color:red; height: 15px; font-size: 18px; float: center;"></i>
	</a>
	<?
	}
}


 ?>
</body>
</html>