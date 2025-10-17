<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");

$setSql = "SELECT `branch_code`,`branch_name`,`course_code`,`coname_tmp` FROM `branch` where EntryStat='1'";  
$setRec = fexecute($setSql);   
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Branch_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");   
 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th>Sr. No.</th><th>".$FacTitle." Code </th><th style='text-align:left'>".$FacTitle." Name</th><th>".$CourseCaption." Code </th><th style='text-align:left'>".$CourseCaption." Name</th><th>Branch Code</th><th>Branch Name</th></tr>"; 
while ($rec = farray_fetch($setRec)) 
{ 
	extract($rec); 
	$SfacCode=get_val("SELECT CoFcCode FROM Courses where CoCode='$course_code'","CoFcCode");
	$FacName=get_val("SELECT FcDesc FROM Faculty where FcCode='$SfacCode'","FcDesc");
	$CoName=get_val("SELECT CoName FROM Courses where CoCode='$course_code'","CoName");
	echo "<tr><td>".++$count."</td><td>".$SfacCode."</td><td>".$FacName."</td><td>".$course_code."</td><td>".$CoName."</td><td>".$branch_code."</td><td>".$branch_name."</td></tr>";	  
}  
	echo "</table>";
?>
