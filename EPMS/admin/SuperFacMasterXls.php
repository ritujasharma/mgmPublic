<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
$setSql = "SELECT `SFacId`,`SFacCode`,`SFacName` FROM `CtSuperFaculty`";  
$setRec = fexecute($setSql);   
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Super_Faculty_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th style='text-align:left'>Sr. No.</th><th style='text-align:left'>Super Faculty Code</th><th style='text-align:left'>Super Faculty Name</th></tr>"; 
while ($rec = farray_fetch($setRec)) 
{ 
	extract($rec);  
	echo "<tr><td style='text-align:left'>".++$count."</td><td style='text-align:left'>".$SFacCode."</td><td style='text-align:left'>".$SFacName."</td></tr>";	  
}  
	echo "</table>";
?>
