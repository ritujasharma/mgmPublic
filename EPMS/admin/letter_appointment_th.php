<?
ob_start();
require_once("../shared/config.php");
require_once("../shared/shared_files.php");
require_once("../shared/funclib/func_chklogs.php");
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('utf-8', array(34,22));
$mpdf=new mPDF('win-1252','A4','','',12,12,15,30,5,5);
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

require_once("form_post.php");

$TeId=$_REQUEST['id']; 
$Tlog=$_REQUEST['Tlog'];
$AutoId=$_REQUEST['AutoId'];
if ($Tlog=='Tlog') 
{
	$cond="";
}
else
{
	$cond="and SnNo='$sel_session' and ExmId='$ExmId' and id='$AutoId'";
}
$sql="SELECT * FROM `CtAssignRole` where TeId='$TeId' and Centre_type='TH' $cond and Batch='1' order by id desc";
$res=fexecute($sql);
$rows=farray_fetch($res);
$ExmId=$rows['ExmId'];
$exam_nm=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId'","ExmFullName");
$session=$rows['SnNo']; 
$session_name=get_val("select concat(SnName,'-',SnYear) as name from Sessions where SnNo='$session' ","name");
$course_id=$rows['CoId'];
$course_name=get_val("SELECT CoName FROM Courses where CfCoId='$course_id'","CoName");
$BrId=$rows['BrId'];
$centre_id=$rows['CntId'];
//$exam_id=get_val("select EmId from CtAssign_student_th where CenterId='$centre_id'","EmId");
//$exam_name=get_val("select EmName from Exams where EmId='$exam_id'","EmName");
$centre_name=get_val("select CgName from Colleges where CgId='$centre_id'","CgName");
$college_code=get_val("select CgCode from Colleges where CgId='$centre_id'","CgCode");
$roleid = $rows['RoleId'];
$role_name=get_val("select role_description from RoleMaster where role_id='$roleid' and role_type='EXSQUAD'","role_description"); 
$start_date = $rows['from_date'];
$new_sdate = date("d/m/Y", strtotime($start_date));
$end_date = $rows['to_date'];

$new_edate = date("d/m/Y", strtotime($end_date));

$sem_date = $rows['sem_date'];
$seminar_date = date("d/m/Y", strtotime($sem_date));
if ($seminar_date=='0000-00-00' or $seminar_date=='30/11/-0001') 
{
	$seminar_date="";
}
$sem_time=$rows['sem_time'];
$today_date=date("Y-m-d");
$today_date_C = date("d/m/Y", strtotime($today_date));

$tchr_id = $rows['TeId'];
$tchr_sql="select FullName,MiddleName,LastName,Mobile,EmailId from TeacherProfile where TId='$tchr_id'";
$restch=fexecute($tchr_sql);
$data_tch=farray_fetch($restch);
extract($data_tch);
$tchr_name=$FullName;
$t_mname=$MiddleName;
$t_lname=$LastName;
$mobile=$Mobile;
$mail=$EmailId;
$clgcode=get_val("select CgCode from TeacherProfile where TId='$tchr_id'","CgCode");

$clg_id=get_val("select CgId from TeacherProfile where TId='$tchr_id'","CgId"); 

$clg_name=get_val("select CgName from Colleges where CgId='$clg_id'","CgName"); 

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

</style>
</head>
<body>
	<table style="width: 100%;">
		<tr>
			<td width="10%">
				<img src="<? echo UNIVERSITY_LOGO;?>" height="75" width="100" class="img img-responsive">
			</td>
			<td align="left" colspan="0" width="90%">
				<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
				<div style="padding-bottom:05px !important;font-size:18x;"><? echo UNIVERSITY_NAME; ?></div>
				<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
				<div style="padding-top:05px !important;font-size:12px; align:left">Dindori Road, Mhasrul, Nashik - 422004 &nbsp;&nbsp;&nbsp;Tel: 0253-2539118/212/214/,6659118/212/214</div>
				<div style="padding-top:05px !important;font-size:12px;" align="right">Email : preexam@muhs.ac.in  &nbsp;&nbsp;&nbsp; Website:www.muhs.ac.in</div>
			</td>
		</tr>
	</table>
<?
//include('../shared/pdf_header.php');

$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLFooter($footer);

if($roleid=='R5' or $roleid=='R15' or $roleid=='R18' or $roleid=='R45' or $roleid=='R48' or $roleid=='R52') //Centre-In Charge
{
?>
<br>
<div align="center"><b>Confidential</b></div><div align="right" ><b>Date : </b><? echo $new_sdate;?></div>
<p>To,</p>

<p><?echo $tchr_name ." ".$t_mname." ".$t_lname." , ". $mobile .", ". $mail;?></p>
<p><b><?echo $role_name;?><b></p>

<p>Sub. :- Appointment as <b><?echo $role_name;?></b> for Theory Examinations to be held in <? echo $exam_nm; ?> Exam. </p>

<p>Ref. :- Direction given by Hon'ble Vice Chancellor.</p>

<p>Sir / Madam,</p>
<ul>
<li align="justify">I am directed to inform you that you have been appointed as a <b><? echo $role_name;?></b> for above mentioned Examinations as per details given below.</li><br>
<li align="justify">This appointment is issued on the *assumptions mentioned-below and after going through it, inform your acceptance immediately by telephone/email (contact details are mentioned overleaf) within three-days from date of receipt of this appointment, thereafter it will be treated as acceptance for above mentioned duties.</li><br>

<li align="justify">You are also requested to download Theory Time Table (UG+PG) from the University website (www.muhs.ac.in).</li><br>
<li align="justify">The duties, responsibilities and instructions are mentioned in the booklet "Rules for Conduct of Examination" (http://www.muhs.ac.in/upload/Rules_Conduct_of_Theory_Exam_Booklet_240412.pdf) which should be meticulously followed. The booklet is available at website and at Theory Examination Centre.You may download the Booklet from website.</li><br>
<!--<li align="justify">You are required to report to your college for regular teaching activities on non-examination days, who are appointed from same city.</li><br>
<li align="justify">The format of "Centre Observer Report" and "Internal Assessment Checking Report" are mentioned in the Booklet as Specimen No.2 and Specimen No.3 respectively, which are to be sent to the University within 7 days after conclusion of Examination.</li><br>
<li align="justify">You are also requested to conduct the meeting of the examination related staff one day before start of examination period (see Clause 1.13 of the Booklet) and send the "Report of First Day Meeting" as per Specimen No.12 (mentioned in the Booklet) on the same day of meeting by Email/Post.</li><br>-->
<li align="justify">*Please note that no person shall refuse to accept the assignment of examination work on casual ground, they have to produce necessary proof in this regard. They shall ensure that their availability for assignment is communicated in the prescribed time-limit.</li><br>
<li align="justify">I expect your full cooperation for the smooth conduct of the programme.</li><br>
<li align="justify">Date of Workshop at MUHS, Nashik: <? echo $seminar_date;?>, Time : <? echo $sem_time;?></li><br>

</ul><br>
<!--<p>Date of Seminar at MUHS, Nashik: 2018-05-02 11:00:00</p> -->
<table style="width:100%">
 <tr>		
	<th colspan="1"> Name Of Examination</th> 
	<th>Exam Centre</th> 
	<th colspan="2">Date of Appointment</th>
</tr>
<? 	/*$sql_exm="select ExmId, EmId from CtAssign_student_th where CenterId='$centre_id'";
 		$res_exm=fexecute($sql_exm);
 		while ($row_exm=farray_fetch($res_exm)) 
 		{
 			extract($row_exm);
 			$exam_id=$EmId;
 			$exam_name=get_val("select EmName from Exams where EmId='$exam_id'","EmName");
 			$exmId=$ExmId;
			$exam_nm=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$exmId'","ExmFullName");*/
 		
 	 ?>
 <tr>
 	
	<td rowspan="2" align="center"><? echo $exam_nm;?></td> 

	<td rowspan="2" align="center"><?echo $college_code." - ".$centre_name;?></td>
	<td align="center">From Date</td>
	<td align="center">To Date</td>
 </tr>
 <tr>
	<td align="center"><?echo $new_sdate;?></td>
	<td align="center"><? echo $new_edate;?></td>

</tr>
<!--<tr>
	<td colspan="4" align="center">Self <br>Controller OF Examination</td>
</tr>--> 
<? //} ?>
</table>
<p style="margin-left:82%">Self</p><p align="right" style="vertical-align:top">Controller OF Examination</p>
<table style="width:100%">
	<tr>
		<th>Role</th>
		<th>Name</th>
		<th>Mobile No</th>
		<th>Email Id</th>
	</tr>
	<?
		$sql="select TeId,RoleId from CtAssignRole where CntId='$centre_id' and TeId!='$TeId' and Centre_type='TH' and ExmId='$ExmId' and Batch='1'";
		$res=fexecute($sql);
		while ($info=farray_fetch($res)) 
		{
			$tchr_id = $info['TeId'];
			$tchr_sql="select FullName,MiddleName,LastName,Mobile,EmailId from TeacherProfile where TId='$tchr_id'";
			$restch=fexecute($tchr_sql);
			$data_tch=farray_fetch($restch);
			extract($data_tch);
			$tchr_name=$FullName;
			$t_mname=$MiddleName;
			$t_lname=$LastName;
			$mobile=$Mobile;
			$mail=$EmailId;
			$roleid = $info['RoleId'];
			$role_name1=get_val("select role_description from RoleMaster where role_id='$roleid' and role_type='EXSQUAD'","role_description"); 
			
		
	?>
	<tr>
		<td> <? echo $role_name1; ?></td>
		<td><? echo $tchr_name." ".$t_mname." ".$t_lname; ?></td>
		<td><? echo $mobile; ?></td>
		<td><? echo $mail; ?></td>
	</tr>
	<? } ?>
</table>

<p align="justify">1. Copy f.w. for information and guidence to: - The Dean / Principal, <?echo $centre_name;?><br>
He/she is requested to make available the copies of the timetable of the examination/s & the notifications issued, if any, to above-mentioned teacher when he/she would report for duty to work as <b><? echo $role_name;?></b> at the Exam Centre.</p>
<p align="justify">2.	Copy f.w. for information to :- The Dean / Principal, <?echo $clg_name;?><br>
He / she is requested to relieve above-mentioned teacher to work as <? echo $role_name;?> for the above said Exam Centre.</p>
<p align="justify"><b>*ASSUMPTIONS REFERRED TO IN PARA 3 OF THE APPOINTMENT<b></p>

<p>i)	That none of you has any relation of the following type appearing in the class and faculty for which your appointment is made, at this examination of the University: - wife, husband, son, daughter, grand-son, grand-daughter, brother, sister, nephew.</p>

<p>ii)	That none of you is debarred from examination work by the parent/any other University.</p>
<p>iii)That You are not a member of Board of Examinations.</p>

<p>iv)	That you are not undergoing Post Graduate examination of this University.</p>

<p align="center"><b><u>CONTACT INFORMATION</u></b></p>

<p align="center">Maharashtra University of Health Sciences, Dindori Road, Mhasrul, Nashik - 422 004</p>

<p align="center"><b><u>FOR ANY QUERIES REGARDING APPOINTMENT/ACCEPTANCE/NON-ACCEPTANCE </u></b></p>
 <p align="center">Incharge, Preexam Section:</p>
<p align="center">Tel.:- (0253) 2539212, 2539214,2539215 (Preexam)</p>

<p align="center">Email :- preexam@muhs.ac.in</p>

<p align="center"><u>FOR ANY PROBLEMS / DIFFICULTIES AT CENTRE</u></p>

<p align="center"><b>Controller of Examinations :</b></p>

<p>Tel. :- (0253) 2539219 (COE Office) Email :- preexam@muhs.ac.in, coe@muhs.ac.in</p> 



<?} elseif($roleid=='R7' or $roleid=='R17' or $roleid=='R20' or $roleid=='R46' or $roleid=='R49' or $roleid=='R53') //Internal Vigilance Squad
{?>
<br>
<div align="center"><b>Confidential</b></div><div align="right" ><b>Date : </b><? echo $today_date_C;?></div>
<p>To,</p>
<p><?echo $tchr_name." ".$t_mname." ".$t_lname.", ".$mobile.", ".$mail;?>.</p>
<p><b><?echo $role_name;?></b></p>
<!-- <p><? //echo $mobile;?></p>
<p><?//echo $mail;?></p> -->
<p>Sub. :- Appointment as<b> <?echo $role_name;?></b> for Theory Examinations to be held in <? echo $exam_nm; ?></p>

<!-- <p>Exam (Phase-I : PG Medical MD/MS/Diploma/M.Sc.Courses) .</p> -->

<p>Ref. :- Direction given by Hon'ble Vice Chancellor.</p>

<p>Sir / Madam,</p>

<ul>
<li align="justify">I am directed to inform you that you have been appointed as a <b> <?echo $role_name;?></b> for above mentioned Examinations as per details given below.</li><br>
<li align="justify">This appointment is issued on the *assumptions mentioned-below and after going through it, inform your acceptance immediately by telephone/email (contact details are mentioned overleaf) within three-days from date of receipt of this appointment, thereafter it will be treated as acceptance for above mentioned duties.</li><br>
<!--<li align="justify">You are also requested to download Theory Time Table (UG+PG) from the University website (www.muhs.ac.in).</li><br>-->
<li align="justify">The duties, responsibilities and instructions are mentioned in the booklet "Rules for Conduct of Examination" (http://www.muhs.ac.in/upload/Rules_Conduct_of_Theory_Exam_Booklet_240412.pdf) which should be meticulously followed. The booklet is available at website and at Theory Examination Centre.You may download the Booklet from website.</li><br>
<!--<li align="justify">You are required to report to your college for regular teaching activities on non-examination days, who are appointed from same city.</li><br>
<li align="justify">The format of "Centre Observer Report" and "Internal Assessment Checking Report" are mentioned in the Booklet as Specimen No.2 and Specimen No.3 respectively, which are to be sent to the University within 7 days after conclusion of Examination.</li><br>
-->
<li align="justify">You are also requested to conduct the meeting of the examination related staff one day before start of examination period (see Clause 1.13 of the Booklet) and send the "Report of First Day Meeting" as per Specimen No.12 (mentioned in the Booklet) on the same day of meeting by Email/Post.</li><br>
<li align="justify">*Please note that no person shall refuse to accept the assignment of examination work on casual ground, they have to produce necessary proof in this regard. They shall ensure that their availability for assignment is communicated in the prescribed time-limit.</li><br>
<li align="justify">I expect your full cooperation for the smooth conduct of the programme.</li><br>
<!-- <li align="justify">Date of Workshop at MUHS, Nashik: <? echo $seminar_date;?>, Time : <? echo $sem_time;?></li><br> -->

</ul>

<table style="width:100%">
 <tr>
			<th colspan="1">Name Of Examinitation</th>
			<th>Exam Centre</th> 
			<th colspan="2">Date of Appointment</th>
</tr>
 <tr>
		<td rowspan="2" align="center"><?echo $exam_nm;?></td>
		<td rowspan="2" align="center"><?echo $college_code." - ".$centre_name;?></td>
		<td align="center">From Date</td>
		<td align="center">To Date</td>
 </tr>
 <tr>
		 <td align="center"><?echo $new_sdate;?></td>
		 <td align="center"><? echo $new_edate;?></td>
</tr>
<!--<tr>
	<td colspan="4" align="center">Self <br>Controller OF Examination</td>
</tr>-->
</table>
<p style="margin-left:82%">Self</p><p align="right" style="vertical-align:top">Controller OF Examination</p>
<table style="width:100%">
	<tr>
		<th>Role</th>
		<th>Name</th>
		<th>Mobile No</th>
		<th>Email Id</th>
	</tr>
	<?
		$sql="select TeId,RoleId from CtAssignRole where CntId='$centre_id' and TeId!='$TeId' and Centre_type='TH' and ExmId='$ExmId' and Batch='1'";
		$res=fexecute($sql);
		while ($info=farray_fetch($res)) 
		{
			$tchr_id = $info['TeId'];
			$tchr_sql="select FullName,MiddleName,LastName,Mobile,EmailId from TeacherProfile where TId='$tchr_id'";
			$restch=fexecute($tchr_sql);
			$data_tch=farray_fetch($restch);
			extract($data_tch);
			$tchr_name=$FullName;
			$t_mname=$MiddleName;
			$t_lname=$LastName;
			$mobile=$Mobile;
			$mail=$EmailId;
			$roleid = $info['RoleId'];
			$role_name1=get_val("select role_description from RoleMaster where role_id='$roleid' and role_type='EXSQUAD'","role_description"); 
		
	?>
	<tr>
		<td> <? echo $role_name1; ?></td>
		<td><? echo $tchr_name." ".$t_mname." ".$t_lname; ?></td>
		<td><? echo $mobile; ?></td>
		<td><? echo $mail; ?></td>
	</tr>
	<? } ?>
</table>

<p>1. Copy f.w. for information and guidence to: - The Dean / Principal, <?echo $centre_name;?><br>
He/she is requested to make available the copies of the timetable of the examination/s & the notifications issued, if any, to above-mentioned teacher when he/she would report for duty to work as <? echo $role_name; ?> at the Exam Centre.</p>
<p>2.	Copy f.w. for information to :- The Dean / Principal, <?echo $clg_name;?><br>
He / she is requested to relieve above-mentioned teacher to work as <? echo $role_name; ?> for the above said Exam Centre.</p>
<p><b>*ASSUMPTIONS REFERRED TO IN PARA 3 OF THE APPOINTMENT<b></p>
<p>I)	If the class and the course of relative and the class and the course of Examiner are same, the concerned Examiner cannot conduct or undertake any University Examinations. (eg.: Class of relative is I-BDS Course and class of Examiner is I-BDS Course, the concerned Examiner cannot conduct any Examination of that particular University Examination).</p>
<p>II)	If relative of any Examiner under the same faculty is appearing in the University Examinations, the concerned Examiner cannot conduct any Examination at that particular centerirrespective of class of relative. (eg.: Class of relative is I-MBBS Course and the class of Examiner is II-MBBS course, the concerned Examiner cannot conduct any Examination at that Particular Centre).</p>
<p>III)	If class of relative and class of Examiner is different under the same faculty, and University Examinations are conducted or scheduled at different centers, the concerned Examiner can conduct the University Examinations. (eg.: Class of relative is I-B.Sc. Nursing and class of the Examiner is II-B.Sc. Nursing at different centers, the concerned Examiner can conduct the University Examinations).</p>
<p>IV) If the relative of any Examiner is appearing in the University Examinations under different faculty, the concerned Examiner can conduct the University Examinations. (eg.: Class of relative is I-BAMS and class of the Examiner is II-BHMS, the concerned Examiner can conduct the University Examinations).
</p>
<P>V) If relative of any Examiner under the same or different faculty is appearing in the University Examinations the concerned Examiner cannot conduct any Examination at that particular Center.</P>
<p align="center"><b><u>CONTACT INFORMATION</u></b></p>

<p align="center">Maharashtra University of Health Sciences Dindori Road, Mhasrul, Nashik - 422 004</p>

<p align="center"><b><u>FOR ANY QUERIES REGARDING APPOINTMENT/ACCEPTANCE/NON-ACCEPTANCE </u></b></p>
 <p align="center"><b>Incharge, Preexam Section:</b></p>
<p align="center">Tel.:- (0253) 2539212, 2539214,2539215 (Preexam)</p>

<p align="center">Email :- preexam@muhs.ac.in</p>

<p align="center"><b><u>FOR ANY PROBLEMS / DIFFICULTIES AT CENTRE</u></b></p>

<p align="center"><b>Controller of Examinations :</b></p>

<p align="center">Tel. :- (0253) 2539219 (COE Office) Email :- preexam@muhs.ac.in, coe@muhs.ac.in/p> 

<?}elseif($roleid=='R6' or $roleid=='R16' or $roleid=='R19' or $roleid=='R50' or $roleid=='R44' or $roleid=='R47') //Center Observers
{?>
<br>
<div align="center"><b>Confidential</b></div><div align="right" ><b>Date : </b><? echo $new_sdate;?></div>
<p>To,</p>
<p><? echo $tchr_name." ".$t_mname." ".$t_lname.", ".$mobile.", ".$mail;?></p>
<p><b><?echo $role_name;?></b></p>
<!-- <p><? //echo $mobile;?></p>
<p><? //echo $mail;?></p> -->
<!-- <p><? //echo $clgcode,':',' ',$clg_name;?></p> -->
<p>
Sub: Appointment as <b><?echo $role_name;?></b> for Theory Examinations to be held in <? echo $exam_nm; ?> Exam
</p>
<!-- <p>(Phase-I : PG Medical MD/MS/Diploma/M.Sc.Courses) .</p> -->
<p>Ref. :- Direction given by Hon'ble Vice Chancellor.</p>
<p>Sir/Madam,</p>
<ul>
<li align="justify">I am directed to inform you that you have been appointed as a <b><?echo $role_name;?></b> for above mentioned Examinations as per details given below.</li><br>
<li align="justify">This appointment is issued on the *assumptions mentioned-below and after going through it, inform your acceptance immediately by telephone/email (contact details are mentioned overleaf) within three-days from date of receipt of this appointment, thereafter it will be treated as acceptance for above mentioned duties.</li><br>
<li align="justify">You are also requested to download Theory Time Table (UG+PG) from the University website (www.muhs.ac.in).</li><br>
<li align="justify">The duties, responsibilities and instructions are mentioned in the booklet "Rules for Conduct of Examination" (http://www.muhs.ac.in/upload/Rules_Conduct_of_Theory_Exam_Booklet_240412.pdf) which should be meticulously followed. The booklet is available at website and at Theory Examination Centre.You may download the Booklet from website.</p>
<li align="justify">You are required to report to your college for regular teaching activities on non-examination days, who are appointed from same city.</li><br>
<li align="justify">The format of "Centre Observer Report" and "Internal Assessment Checking Report" are mentioned in the Booklet as Specimen No.2 and Specimen No.3 respectively, which are to be sent to the University within 7 days after conclusion of Examination.</li><br>
<li align="justify">You are also requested to conduct the meeting of the examination related staff one day before start of examination period (see Clause 1.13 of the Booklet) and send the "Report of First Day Meeting" as per Specimen No.12 (mentioned in the Booklet) on the same day of meeting by Email/Post.</li><br>

<li align="justify">*Please note that no person shall refuse to accept the assignment of examination work on casual ground, they have to produce necessary proof in this regard. They shall ensure that their availability for assignment is communicated in the prescribed time-limit.</li><br>
<li align="justify">I expect your full cooperation for the smooth conduct of the programme.</li><br>
<li align="justify">Date of Workshop at MUHS, Nashik: <? echo $seminar_date;?>, Time : <? echo $sem_time;?></li><br>
</ul>
<table style="width:100%">
 <tr>
			<th colspan="1">Name Examination</th>
			<th>Exam Centre</th> 
			<th colspan="2">Date of Appointment</th>
</tr>
 <tr>
		<td rowspan="2" align="center"><?echo $exam_nm;?></td>
		<td rowspan="2" align="center"><?echo $college_code." - ".$centre_name;?></td>
		 <td align="center">From Date</td>
		 <td align="center">To Date</td>
 </tr>
 <tr>
		 <td align="center"><?echo $new_sdate;?></td>
		 <td align="center"><? echo $new_edate;?></td>
</tr> 
</table>
<p style="margin-left:82%">Self</p><p align="right" style="vertical-align:top">Controller OF Examination</p>

<table style="width:100%">
	<tr>
		<th>Role</th>
		<th>Name</th>
		<th>Mobile No</th>
		<th>Email Id</th>
	</tr>
	<?
		$sql="select TeId,RoleId from CtAssignRole where CntId='$centre_id' and TeId!='$TeId' and Centre_type='TH' and ExmId='$ExmId' and Batch='1'";
		$res=fexecute($sql);
		while ($info=farray_fetch($res)) 
		{
			$tchr_id = $info['TeId'];
			$tchr_sql="select FullName,MiddleName,LastName,Mobile,EmailId from TeacherProfile where TId='$tchr_id'";
			$restch=fexecute($tchr_sql);
			$data_tch=farray_fetch($restch);
			extract($data_tch);
			$tchr_name=$FullName;
			$t_mname=$MiddleName;
			$t_lname=$LastName;
			$mobile=$Mobile;
			$mail=$EmailId;
			$roleid = $info['RoleId'];
			$role_name1=get_val("select role_description from RoleMaster where role_id='$roleid' and role_type='EXSQUAD'","role_description"); 
		
	?>
	<tr>
		<td> <? echo $role_name1; ?></td>
		<td><? echo $tchr_name.$t_mname.$t_lname; ?></td>
		<td><? echo $mobile; ?></td>
		<td><? echo $mail; ?></td>
	</tr>
	<? } ?>
</table>				
<p>1. Copy f.w. for information and guidence to: - The Dean / Principal, <?echo $centre_name;?>.
He/she is requested to make available the copies of the timetable of the examination/s & the notifications issued, if any, to above-mentioned teacher when he/she would report for duty to work as <? echo $role_name; ?> at the Exam Centre.</p>
<p>2.	Copy f.w. for information to :- The Dean / Principal, <?echo $clg_name;?><br>
He / she is requested to relieve above-mentioned teacher to work as <? echo $role_name; ?> for the above said Exam Centre.</p>
<p><b>*ASSUMPTIONS REFERRED TO IN PARA 3 OF THE APPOINTMENT<b></p>
<p>i)	That none of you has any relation of the following type appearing in the class and faculty for which your appointment is made, at this examination of the University: - wife, husband, son, daughter, grand-son, grand-daughter, brother, sister, nephew.</p>
<p>ii)	That none of you is debarred from examination work by the parent/any other University.</p>
<p>iii) That You are not a member of Board of Examinations.</p>
<p>iv)	That you are not undergoing Post Graduate examination of this University.</p>
<p align="center"><b><u>CONTACT INFORMATION</u></b></p>

<p align="center">Maharashtra University of Health Sciences, Dindori Road, Mhasrul, Nashik - 422 004</p>

<p align="center"><b><u>FOR ANY QUERIES REGARDING APPOINTMENT/ACCEPTANCE/NON-ACCEPTANCE </u></b></p>
 <p align="center"><b>Incharge, Preexam Section:</b></p>
<p align="center">Tel.:- (0253) 2539212, 2539214, 2539215 (Preexam)</p>

<p align="center">Email :- preexam@muhs.ac.in</p>

<p align="center"><u>FOR ANY PROBLEMS / DIFFICULTIES AT CENTRE</u></p>

<p align="center"><b>Controller of Examinations :</b></p>

<p align="center">Tel. :- (0253) 2539219 (COE Office) Email :- preexam@muhs.ac.in</p> 


<?}?>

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