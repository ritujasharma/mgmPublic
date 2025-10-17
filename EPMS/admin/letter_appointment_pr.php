<?
ob_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('utf-8', array(31,22));
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
extract($_POST);
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$auto_id=$_REQUEST['id'];
$sel_session=$_REQUEST['sel_session'];
$ExmId=$_REQUEST['ExmId'];
$sel_faculty=$_REQUEST['sel_faculty'];
$sel_course=$_REQUEST['sel_course'];
$EmId=$_REQUEST['EmId'];
$sel_subject=$_REQUEST['sel_subject'];
$Tlog=$_REQUEST['Tlog'];
$TeIdN=$_REQUEST['TeIdN'];
$TIdSession=$_SESSION['TId'];
if ($Tlog=='Tlog') 
{
	$cond="";
	$CondId="id='$auto_id'";
	$CondNotId=" and TeId!='$TIdSession'";
}
else
{
	$CondId="id='$auto_id'";
	$CondNotId="and TeId!='$TeIdN'";
	$cond="and SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and EmId='$EmId' and EsId='$sel_subject' and TeId='$TeIdN'";
}
$sql="SELECT * FROM CtAssignRole where $CondId and Centre_type='PR' and Batch='1' $cond order by id desc";
$res=fexecute($sql);
$rows=farray_fetch($res);
$session=$rows['SnNo'];
$FacId=$rows['FcId'];
$BrId=$rows['BrId'];
$centre_id=$rows['CntId'];
$centre_name=get_val("select CgName from Colleges where CgId='$centre_id'","CgName");
$centre_CgCode=get_val("select CgCode from Colleges where CgId='$centre_id'","CgCode");
$course_id=$rows['CoId'];
$course_name=get_val("SELECT CoName FROM Courses where CfCoId='$course_id'","CoName");
$exam_id=$rows['EmId'];
$TeId=$rows['TeId'];
$exam_name=get_val("select EmName from Exams where EmId='$exam_id'","EmName");
$subject_id=$rows['EsId'];
$subject_name=get_val("select EsName from ExamSub where EsId='$subject_id'","EsName");
$roleid = $rows['RoleId'];
$ExmId = $rows['ExmId'];
if ($roleid=='R10') 
{
	$HeadName="Convenior";
}
else
{
	$HeadName="External / Internal";
}
$role_name=get_val("select role_description from RoleMaster where role_id='$roleid'","role_description");
$start_date = $rows['from_date'];
$new_sdate = date("d/m/Y", strtotime($start_date));
$end_date = $rows['to_date'];
$new_edate = date("d/m/Y", strtotime($end_date));
$TeacherSql="select FullName,MiddleName,LastName,Mobile,EmailId,Initial,CgCode,CgId from TeacherProfile where TId='$TeId' and IsRelieved='0'";
$TeacherRes=fexecute($TeacherSql);
$TeacherData=farray_fetch($TeacherRes);
extract($TeacherData);
$CgName=get_val("select CgName from Colleges where CgId='$CgId'","CgName");
if ($sel_faculty=='') 
{
	$sel_faculty=$FacId;
}
if ($sel_course=='') 
{
	$sel_course=$course_id;
}
$IniName=get_val("select IniName from CtInitialMaster where IniId='$Initial' and EntryStat='E' limit 1","IniName");
$CfLevelId=get_val("select CfLevelId from Courses where CfFcId='$sel_faculty' and CfCoId='$sel_course' and EntryStat='1' limit 1","CfLevelId");
$ContactSql="select CMCPhoneNo,CMCEmailId from ContactMasterChild where CMCFacId='$sel_faculty' and CMCLevelId='$CfLevelId' and EntryStat='1'";
$ContactRes=fexecute($ContactSql);
$ContactData=farray_fetch($ContactRes);
$CMCPhoneNo=$ContactData['CMCPhoneNo'];
$CMCEmailId=$ContactData['CMCEmailId'];
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
}
</style>
</head>
<body>
	<table style="width: 100%;">
		<tr>
			<td width="10%">
				<img src="../shared/images/logo.png" height="75" width="100" class="img img-responsive">
			</td>
			<td align="left" colspan="0" width="90%">
				<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
				<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
				<div style="padding-top:05px !important;font-size:12px; align:left">Dindori Road, Mhasrul, Nashik - 422004 &nbsp;&nbsp;&nbsp;Tel: <? echo $CMCPhoneNo; ?></div>
				<div style="padding-top:05px !important;font-size:12px;" align="right">Email : <? echo $CMCEmailId; ?>  &nbsp;&nbsp;&nbsp; Website:www.muhs.ac.in</div>
			</td>
		</tr>
	</table>
	<!-- <div align="right"><b>Date:_ _ _ _ _ _ _ _ _ _ _ _ </b></div> -->
		<br>
	<div align="center">CONFIDENTIAL <br>(Appointment for <? echo $HeadName; ?>)<br> (Center no – <?echo $centre_CgCode;?>)</div>
<br>
<p>To,</p>
<p><b><? echo $IniName." ".$LastName." ".$FullName." ".$MiddleName;?> </b>(<? echo $Mobile.', '.$EmailId; ?>) Practical <? echo $role_name; ?> </p>

<p><? echo $centre_CgCode.':',' '.$centre_name;?></p>
<p><b>PRACTICAL EXAMINERS:</b> </p>
<?
	$SqlGetExIn="SELECT * FROM CtAssignRole where Centre_type='PR' and Batch='1' and SnNo='$session' and ExmId='$ExmId' and FcId='$FacId' and CoId='$course_id' and EmId='$exam_id' and EsId='$subject_id'  and CntId='$centre_id' $CondNotId order by id desc";
	$ResGetExIn=fexecute($SqlGetExIn);$SrNo=0;
	while ($GetData=farray_fetch($ResGetExIn)) 
	{
		extract($GetData);
		$Role_Name=get_val("select role_description from RoleMaster where role_id='$RoleId'","role_description");
		$TeacherSqlRole="select FullName,MiddleName,LastName,Mobile,EmailId,Initial,CgCode,CgId from TeacherProfile where TId='$TeId' and IsRelieved='0'";
		$TeacherResRole=fexecute($TeacherSqlRole);
		$TeacherDataRole=farray_fetch($TeacherResRole);
		extract($TeacherDataRole);

		$new_sdate1 = date("d/m/Y", strtotime($from_date));
		$new_edate1 = date("d/m/Y", strtotime($to_date));
		?>
		<p><b><? echo ++$SrNo." ".$IniName." ".$LastName." ".$FullName." ".$MiddleName;?></b> (<? echo $Mobile.', '.$EmailId; ?>) Practical <? echo $Role_Name;?> From Date : <?echo $new_sdate1; ?> To Date : <?echo $new_edate1;?></p>
		<?

	}
?>
<p>
Sub: Conduct of University Examination: Appointment of Practical Examiner and Assessment of  Theory Answer books
</p>
<p>Sir/Madam,</p>
<p>1. I am directed to inform you that Board of Examinations is pleased to appoint you as an ‘Convener/Examiner’ The details of your assignments are as below:-</p>

<table style="width:100%">
 <tr>
    <th>Name of the Centre</th>
    <th>Course</th> 
    <th>Subject</th> 
    <th>Date of Practical Exams</th>
    <th>Theory Assessment</th>
  </tr>

<tr>
	<td><?php echo $centre_name?></td>
	<td><?php echo $course_name,'-',$exam_name?></td>
	<td><?php echo $subject_name?></td>
	<td><?php echo $new_sdate,' ','to',' ',$new_edate;?></td>
	<td>As applicable</td>
</tr>
				
</table>
<p>2. This appointment is issued subject to the assumptions mentioned below. Please keep your appointment strictly confidential.</p>
<p>3. You are required to be in touch with the Principal and the Convener for further details. Kindly convey your acceptance or non.</p>
<p>4. Kindly also note that during the period of Practical Examination, you will be given a job of assessment of Theory Answer books and you will not be permitted to leave the Exam Centre without completion of the said task. Valuation of Theory Answer books is compulsory, if allotted (not applicable for examiners from out of State.) Kindly follow the ‘instruction for Practical Examiners’ and ‘Instructions for Theory Paper Assessment’ as enclosed with this appointment. Kindly go through the instructions mentioned in University Circular</p>
<p>5. Your reply should reach the University within Ten days from the receipt of the appointment by post/email/etc.; otherwise it will be treated as your non-acceptance for the same. Therefore, you shall ensure that your availability for assignment is communicated in the </p>
<p>6. Please note that the University examination work is mandatory as per the provisions of section-63 (g) of the MUHS, Act, 1998/ if it is </p>
<p>7. Please intimate this office, if you are holding any other appointment of the University, other than this appointment. </p>
<p>8. Your kind cooperation in smooth functioning of the examination is solicited. <br>
<pre>Thanking you.</pre>
</p>
<p align="center" style="margin-left: 70%;">Your's<br><br>
	For Controller of Examinations
</p>
<p align="left">Enclosures: As mentioned above</p>

<p>ASSUMPTIONS REFERRED TO IN PARA-2 OF THE ABOVE APPOINTMENT</p>
<p>i. That none of you has any relation of the following type appearing in the class and faculty for which your appointment is made, at this examination of the University:- wife husband, son, daughter, grand-son, grand-daughter, brother, sister, nephew, niece, uncle, grand-nephew, grand-niece, aunt, first cousin son-in-low, daughter-in-law, brother-in-law and sister-in-low. (Understand N.B. – Son, daughter, brother or sister will to include also step-son, step-daughter, step-brother or step-sister as the case may be.)</p>
<p>ii. That you are not a member of 31(5)(a) Committee/ Board of Examinations.</p>
<p>iii. That you are not undergoing Post Graduate examination of this University.</p>
<p>iv. That the subject for which the appointment is made has been taught by you since last 5 year/3 year as per the norms of the respective Central Council. </p>
<p>v. That you have not crossed age limit as per respective Central Council norms.</p>
<p>vi. That none of you have written any book as guides, annotations, digest, or catechisms or any book of solved examples for students with reference to this examination of the University. </p>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
//$mpdf=new mPDF();
// Define a page size/format by array - page will be 190mm wide x 236mm height
//$mpdf=new mPDF('utf-8', array(190,236));
$mpdf=new mPDF('utf-8', array(220,312));
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();
exit;
?>