<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
if ($sel_faculty!="" and $CfLevelId=="") 
{
	$condtion=" where CfFcId='$sel_faculty'";
}elseif ($sel_faculty!="" and $CfLevelId!="") 
{
	$condtion=" where CfFcId='$sel_faculty' and CfLevelId='$CfLevelId'";
}else
{
	$condtion="";
}
$setSql = "SELECT * FROM `Courses` $condtion";
$setRec = fexecute($setSql);   
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=".$CourseCaption."_Master.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th>Sr. No.</th><th>Super Faculty Code </th><th>Super Faculty Name</th><th>".$FacTitle." Code </th><th>".$FacTitle." Name</th><th>".$CourseCaption." Code</th><th style='text-align:left'>".$CourseCaption." Name</th><th>".$CourseCaption." Short Name</th><th>Pattern</th><th>No. of Years</th><th>Max Years</th><th>Max Sessions</th><th>Carry Forward Marks</th><th>For Exam Department</th><th>For Academic Department</th><th>Is Active</th></tr>"; 
while ($rec = farray_fetch($setRec)) 
{ 
	extract($rec); 
	$SfacCode=get_val("SELECT SFacCode FROM Faculty where FcCode='$CoFcCode' ","SFacCode"); 
	$SFacName=get_val("select SFacName from CtSuperFaculty where SFacCode='$SfacCode' limit 1","SFacName"); 
	$FacName=get_val("select FcDesc from Faculty where SFacCode='$SfacCode' limit 1","FcDesc"); 
	
	if ($CoPattern=='Y'){$CoPattern="Yearly";}elseif ($CoPattern=='S') {$CoPattern="Semester";}

	if ($CfCaryFrwrd=='1') {$CfCaryFrwrd="Yes";}elseif ($CfCaryFrwrd=='0') {$CfCaryFrwrd="No";}

	if ($IsExamDept=='1') {$IsExamDept="Yes";}elseif ($IsExamDept=='0') {$IsExamDept="No";}

	if ($IsAcadDept=='1') {$IsAcadDept="Yes";}elseif ($IsAcadDept=='0') {$IsAcadDept="No";}

	if ($CoStat=='1') {$CoStat="Yes";}elseif ($CoStat=='0') {$CoStat="No";}

	echo "<tr><td>".++$count."</td><td>".$SfacCode."</td><td>".$SFacName."</td><td>".$CoFcCode."</td><td>".$FacName."</td><td>".$CoCode."</td><td>".$CoName."</td><td>".$CfCoShName."</td><td>".$CoPattern."</td><td style='text-align:center'>".$CoYears."</td><td style='text-align:center'>".$CoMaxYr."</td><td style='text-align:center'>".$CoMaxSn."</td><td>".$CfCaryFrwrd."</td><td>".$IsExamDept."</td><td>".$IsAcadDept."</td><td>".$CoStat."</td></tr>";	  
}  
	echo "</table>";
?>
