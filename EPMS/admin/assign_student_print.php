<?
ob_start();
require_once("../shared/shared_files.php");
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('utf-8', array(34,22));
$mpdf=new mPDF('win-1252','A4','','',12,12,15,30,5,5);
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("form_post.php");
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    font-size: 13px;
    padding: 5px;
}
table tr td {font-size:12px;}
</style>
</head>
<body>
<? //include '../shared/pdf_header.php'; 

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';

$mpdf->SetHTMLFooter($footer);
$total_count=get_val("SELECT SUM(No_of_students) AS Totalstucount FROM ". TABLE_ASSIGN_STU ." where ExmId='$ExmId' and SnNo='$m_sel_session' and EntryStat='1' ","Totalstucount");
	?>
<br><br>
<p><b>Theory College Student Appearing List(Total Students <? echo $total_count;?>)</b></p>
<table style="width:100%">
 <tr>		
	<th>Name Of Exam</th> 
	<th>College Code</th> 
	<th>College Name</th>
	<th>Course</th>
	<th>Session</th>
	<th>Exam</th>
	<th>Theory Center</th>
	<th>Theory Center No</th>
	<th>Number Of Students</th>
</tr>
<?	if ($EmId!='') 
	{
		$EmIdCond="and EmId='$EmId'";
	}else{$EmIdCond="";}
	$query="select * from CtAssign_student_th where ExmId='$ExmId' and SnNo='$m_sel_session' and EntryStat='1' $EmIdCond";
		$res=fexecute($query);
		while ($data=farray_fetch($res)) 
		{
			$session=$data['SnNo'];
			//$sn_name=get_val("select Concat(SnName,'-',SnYear) as SnName from " . TABLE_SESSION . " where SnNo='$session' ","SnName");
			$faculty=$data['FacId'];
			$ExmId1=$data['ExmId'];
			$BrId=$data['BrId'];
			$sn_name=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId1' ","ExmFullName");  
			$college=$data['CgId'];
			$college_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$college'","CgCode");
			$college_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$college'","CgName");
			$course=$data['CoId'];
			$course_name=get_val("select CoName from ". TABLE_COURSES ." where CfCoId='$course'","CoName");
			$Exam=$data['EmId'];
			$Exam_name=get_val("select EmName from ". TABLE_EXAMS ." where EmId='$Exam'","EmName");
			$center=$data['CenterId'];
			$center_code=get_val("select th_sr_no from CtAssiColgThEx where CgId='$center' and Centre_type='TH' and ExmId='$ExmId1' and SnNo='$session' limit 1","th_sr_no");
			$center_name=get_val("select CgName from ". TABLE_COLLEGE ." where CgId='$center'","CgName");
			$stu_count=$data['No_of_students'];
			$session_id=get_val("select Time_sr_no from CtTimeTable where SnNo='$session' and ExmId='$ExmId1' and FcId='$faculty' and CoId='$course' and BrId='$BrId' and EmId='$Exam' ","Time_sr_no");
			$session_exm=get_val("select Exm_session from CtTimeMaster where SnNo='$session' and ExmId='$ExmId1' and SrNo='$session_id' ","Exm_session");
			$session_name=get_val("select CdDesc from codes where CdCode='$session_exm' and CdType='Exm_Sessn' ","CdDesc");

?>
 <tr>
	<td align="left"><? echo $sn_name;?></td>
	<td align="center"><?echo $college_code;?></td>
	<td align="left"><? echo $college_name;?></td>
	<td align="left"><? echo $course_name;?></td>
	<td align="center"><? echo $session_name;?></td>
	<td align="left"><? echo $Exam_name;?></td>
	<td align="left"><? echo $center_name;?></td>
	<td align="center"><? echo $center_code;?></td>
	<td align="center"><? echo $stu_count;?></td>
 </tr>
<? } ?>
</table><br>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean(); 
//$mpdf=new mPDF('utf-8', array(220,312));
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>