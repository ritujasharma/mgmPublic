<?php  
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$CoName=GetMasterName("Courses",$sel_course);
if ($_SESSION['CgId']!='') 
{
	$sel_college=$CgId;
}
$sqlstud="select EfRollNo,EfRgId,EfCent,EfEmId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCgId='$sel_college' order by EfRollNo";
$res=fexecute($sqlstud);  
  
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=CourseWise_Student_Report.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  
 
echo "<table border='1' style=' border-collapse: collapse;'>";
echo "<tr><th colspan='8' align='center'> ".$CoName." Student Report</th></tr>
<tr><th>Sr. No.</th><th align='left' >Student Name</th><th>Mobile</th><th>Email</th><th align='left' >Exam Name</th> <th align='left' >Gender</th><th align='left'>Category</th><th align='center' >Student PR No</th><th align='center' >Student Seat No</th><th style='text-align:left'>Center Name</th></tr>"; 
$count=0;
while ($data = farray_fetch($res)) 
{ 
	$EfRollNo=$data['EfRollNo'];
	$EfRgId=$data['EfRgId'];
	$EfCent=$data['EfCent'];
	$EfEmId=$data['EfEmId'];
	$EmName=GetEmName($EfEmId);
	$CenterName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1","CgName"); 
	$SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as StudName,Sex,Caste,Mobile,EMail,FullName from icrregnforms where RgNo='$EfRgId' limit 1";
	$ResIcr=fexecute($SqlIcr);
	$DataIcr=farray_fetch($ResIcr);
	extract($DataIcr);

	$CatCode=get_val("select CatCode from CtCatMaster where CatId='$Caste' and IsActive='1' limit 1","CatCode");
	if ($Sex=='M') 
	{
		$Gen="Male";
	}
	elseif ($Sex=='F') 
	{
		$Gen="Female";
	}elseif ($Sex=='T') 
	{
		$Gen="TransGender";
	}
	if(PARAM_CONFIG_MODE=='SSUHS'){  $StudName=$FullName; }else{  $StudName;}
	echo "<tr><td>".++$count."</td><td>".$StudName."</td><td>".$Mobile."</td><td>".$EMail."</td><td align='left' >".$EmName."</td><td align='center'>".$Gen."</td><td>".$CatCode."</td><td style='text-align:center'>".$EfRgId."</td><td style='text-align:center'>".$EfRollNo."</td><td>".$CenterName."</td></tr>";	  
} 
echo "</table>";
?>
