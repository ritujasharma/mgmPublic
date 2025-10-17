<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
$setSql = "SELECT `CfCoId`,`EmName`,`EmCoCode`,`CfBrId`,`EmCode` FROM `Exams`";  
$setRec = fexecute($setSql);   
  
 header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Exam_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");   
 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th>Sr. No.</th><th>Super Faculty Code</th><th>Super Faculty Name</th><th>".$FacTitle." Code</th><th>".$FacTitle." Name</th><th>".$CourseCaption." Code</th><th>".$CourseCaption." Name</th><th style='text-align:left'>Branch Code</th>
	<th>Branch Name</th><th style='text-align:left'>Exam Code</th><th style='text-align:left'>Exam Name</th></tr>"; 
while ($rec = farray_fetch($setRec)) 
{ 	
	extract($rec); 
	$facCode=get_val("SELECT CoFcCode FROM Courses where CfCoId='$CfCoId'","CoFcCode");
	$facName=get_val("SELECT FcDesc FROM Faculty where FcCode='$facCode'","FcDesc");
	$SfacCode=get_val("SELECT SFacCode FROM Faculty where FcCode='$facCode'","SFacCode");
	$SfacName=get_val("SELECT SFacName FROM CtSuperFaculty where SFacCode='$SfacCode'","SFacName");
	$branchCode=get_val("SELECT branch_code FROM branch where CfBrId='$CfBrId'","branch_code");
	$branchName=get_val("SELECT branch_name FROM branch where CfBrId='$CfBrId'","branch_name");
	$CoName=get_val("SELECT CoName FROM Courses where CoCode='$EmCoCode'","CoName");
	echo "<tr><td>".++$count."</td><td>".$SfacCode."</td><td>".$SfacName."</td><td>".$facCode."</td><td>".$facName."</td><td>".$EmCoCode."</td><td>".$CoName."</td><td>".$branchCode."</td><td>".$branchName."</td><td>".$EmCode."</td><td>".$EmName."</td></tr>";	  
}  
	echo "</table>";
?>
