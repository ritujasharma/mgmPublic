<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
ob_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
//$mpdf=new mPDF('utf-8', array(31,22));
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$sel_center=$_REQUEST['sel_center'];
$ExmId=$_REQUEST['ExmId'];
$center_name=get_val("select CgName from ".TABLE_COLLEGE." where CgId='$sel_center'","CgName");

include('../shared/pdf_header.php');   // execute the file
$header = ob_get_contents();
		
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLHeader($header,'E');
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;
}
table tr td{font-size:12px;}
</style>
</head>
<body>
<br>
	<h4>Centerwise Sessionwise Student Count</h4>
<table width="100%">
 <tr>
 	<th>Sr. No</th>
 	 <th>Theory Center</th>
 	<th>Session</th>
    <th>Course</th>
    <th>Exam</th>
    <th>Parent College</th> 
    <th>No Of Students</th>
</tr>
<?
	$sql="select DISTINCT SnNo,CoId,CgId,EmId,No_of_students,ExmId,FacId,CenterId from ".TABLE_ASSIGN_STU." where CenterId='$sel_center'";
	$res=fexecute($sql);
	$sr_no=1;
	while ($data=farray_fetch($res)) 
	{
		$CoId=$data['CoId'];
		$course_name=get_val("SELECT CoName FROM ".TABLE_COURSES." where CfCoId='$CoId'","CoName");
		$CgId=$data['CgId'];
		$CgName=get_val("SELECT CgName FROM ".TABLE_COLLEGE." where CgId='$CgId'","CgName");
		$Cgcode=get_val("SELECT CgCode FROM ".TABLE_COLLEGE." where CgId='$CgId'","CgCode");
		$SnNo=$data['SnNo'];
		//$session_name=get_val("select SnName from " . TABLE_SESSION . " where SnNo='$SnNo'","SnName");
		$session_year=get_val("select SnYear from " . TABLE_SESSION . " where SnNo='$SnNo'","SnYear");
		//$stu_count=get_val("select count(*) as num from ExamForms where CFCentTh='$sel_center' and EfCgCode='$Cgcode'","num");
		$stu_count=$data['No_of_students'];
		$FacId=$data['FacId'];
		$EmId=$data['EmId'];
		$Exam=get_val("select EmName from " . TABLE_EXAMS . " where EmId='$EmId'","EmName");
		$ExmId1=$data['ExmId'];
		$sn_name=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId1' ","ExmFullName"); 

		$session_id=get_val("select Time_sr_no from CtTimeTable where SnNo='$SnNo' and ExmId='$ExmId1' and FcId='$FacId' and CoId='$CoId' ","Time_sr_no");
		$session_exm=get_val("select Exm_session from CtTimeMaster where SnNo='$SnNo' and ExmId='$ExmId1' and SrNo='$session_id' ","Exm_session");
		$session_name=get_val("select CdDesc from codes where CdCode='$session_exm' and CdType='Exm_Sessn' ","CdDesc");
?>
<tr>
	<td><? echo $sr_no++;?></td>
	<td><? echo $center_name;?></td>
	<td ><? echo $session_name;?></td>
	<td><? echo $course_name;?></td>
	<td><? echo $sn_name;?></td>
	<td><? echo $CgName;?></td>
	<td><? echo $stu_count;?></td>
</tr>
<? } ?>
</table>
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