<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$setSql = "SELECT * FROM `ExamSub` where EsType='s' and EntryStat='1' order by EsEmId";  
$setRec = fexecute($setSql);   
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Subject_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th>Sr. No.</th><th>Faculty Code</th><th style='text-align:left'>Faculty Name</th><th style='text-align:left'>Course Code</th><th style='text-align:left'>Course Name</th><th style='text-align:left'> Branch Code</th><th>Branch Name</th><th style='text-align:left'> Exam Code</th><th style='text-align:left'>Exam Name</th><th style='text-align:left'> Subject Code</th><th style='text-align:left'>OMR Code</th><th style='text-align:left'>Subject Name</th></tr>"; 
while ($rec = farray_fetch($setRec)) 
{ 	
	extract($rec); 
	$Course_Code=get_val("SELECT EmCoCode FROM Exams where EmId='$EsEmId'","EmCoCode");
	$CoName=get_val("SELECT CoName FROM Courses where CfCoId in (select CfCoId from Exams where EmId='$EsEmId')","CoName");
	//echo "SELECT EmCoCode FROM Courses where EmId='$EsEmId'"; die();
	$Faculty_Code=get_val("SELECT CoFcCode FROM Courses where CfCoId in (select CfCoId from Exams where EmId='$EsEmId')","CoFcCode");
	$Faculty_Name=get_val("SELECT FcDesc FROM Faculty where FcCode='$Faculty_Code'","FcDesc");
	$branchCode=get_val("SELECT branch_code FROM branch where CfBrId='$EsStrId'","branch_code");
	$branch_name=get_val("SELECT branch_name FROM branch where CfBrId='$EsStrId'","branch_name");
	$Exam_code=get_val("SELECT EmCode FROM Exams where EmId='$EsEmId'","EmCode");
	$EmName=get_val("SELECT EmName FROM Exams where EmId='$EsEmId'","EmName");
	echo "<tr><td>".++$count."</td><td>".$Faculty_Code."</td><td>".$Faculty_Name."</td><td>".$Course_Code."</td><td>".$CoName."</td><td>".$branchCode."</td><td>".$branch_name."</td><td>".$Exam_code."</td><td>".$EmName."</td><td>".$EsCode."</td><td>".$EsOmrCode."</td><td>".$EsName."</td></tr>";	  
}  
	echo "</table>";
?>
