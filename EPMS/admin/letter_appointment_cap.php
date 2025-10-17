<?
ob_start();
require("../shared/shared_files.php");
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('utf-8', array(34,22));
$mpdf=new mPDF('win-1252','A4','','',12,12,15,30,5,5);
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];


$TeId=$_REQUEST['id']; 
$sel_session=$_REQUEST['sel_session']; 
$ExmId=$_REQUEST['ExmId']; 
if ($sel_session!='' and $ExmId!='') 
{
 	$CondCap="and SnNo='$sel_session' and ExmId='$ExmId'";
} 
$sql="SELECT * FROM `CtAssignRole` where TeId='$TeId' and Centre_type='CAP' $CondCap and Batch='1' order by id desc";
$res=fexecute($sql);
$rows=farray_fetch($res);

$session=$rows['SnNo']; 
$session_name=get_val("select concat(SnName,'-',SnYear) as name from Sessions where SnNo='$session' ","name");
$ExmId=$rows['ExmId'];
$exam_nm=get_val("select ExmFullName from " . TABLE_DEFINE_EXM . " where ExmId='$ExmId'","ExmFullName");

$course_id=$rows['CoId'];
$course_name=get_val("SELECT CoName FROM Courses where CfCoId='$course_id'","CoName");
$BrId=$rows['BrId'];
$centre_id=$rows['CntId'];
//$exam_id=get_val("select EmId from CtAssign_student_th where CenterId='$centre_id'","EmId");
//$exam_name=get_val("select EmName from Exams where EmId='$exam_id'","EmName");
$centre_name=get_val("select CgName from Colleges where CgId='$centre_id'","CgName");
$college_code=get_val("select CgCode from Colleges where CgId='$centre_id'","CgCode");
$roleid = $rows['RoleId'];
$role_name=get_val("select role_description from RoleMaster where role_id='$roleid' and role_type='CAP'","role_description"); 
$start_date = $rows['from_date'];
$new_sdate = date("d/m/Y", strtotime($start_date));
$end_date = $rows['to_date'];
$new_edate = date("d/m/Y", strtotime($end_date));

$sem_date = $rows['sem_date'];
$seminar_date = date("d/m/Y", strtotime($sem_date));
$sem_time=$rows['sem_time'];
$today_date=date("Y-m-d");
$today_date_C = date("d/m/Y", strtotime($today_date));
$tchr_id = $rows['TeId'];
$SqlTech="select FullName,MiddleName,LastName,Mobile,EmailId,CgCode,CgId from TeacherProfile WHERE TId='$tchr_id' AND IsRelieved='0'";
$ResTech=fexecute($SqlTech);
$TechData=farray_fetch($ResTech);
extract($TechData);

$tchr_name=$FullName." ".$MiddleName." ".$LastName;
$mobile=$Mobile;
$mail=$EmailId;
$clgcode=$CgCode;
$clg_id=$CgId; 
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
	<? //include '../shared/pdf_header.php'; 
	$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';

	$mpdf->SetHTMLFooter($footer);
	?>
<?/*if($roleid=='R11') //CAP Custodian
{*/
?>
<!--<p><b>Email : </b>preexam@muhs.ac.in , drexam@muhs.ac.in </p>

<p>Website:www.muhs.ac.in </p>--><br>
<div align="center"><b>Confidential</b></div><div align="right" ><b>Date : </b><? echo $new_sdate;?></div>
<p>To,</p>

<p><?echo $tchr_name .", ". $mobile .", ". $mail;?></p>
<p><b><?echo strtoupper ("$role_name");?></b></p>

<p>Sub. :- Appointment as <b><?echo strtoupper ("$role_name") ;?> </b> for Theory Examinations to be held in <? echo $exam_nm; ?> Exam. </p>

<p>Ref. :- Direction given by Hon'ble Vice Chancellor.</p>

<p>Sir / Madam,</p>
<ul>
<li align="justify">I am directed to inform you that you have been appointed as a <b><?echo strtoupper ("$role_name");?> </b> for above mentioned Examinations as per details given below.</li><br>
<li align="justify">This appointment is issued on the *assumptions mentioned-below and after going through it, inform your acceptance immediately by telephone/email (contact details are mentioned overleaf) within three-days from date of receipt of this appointment, thereafter it will be treated as acceptance for above mentioned duties.</li><br>

<li align="justify">Your appointment is from the date of receiving of answerbooks from MUHS representative to the date of returning these to MUHS representative.</li><br>
<li align="justify">You are also requested to complete the programme on or before the date mentioned below positively.</li><br>
<li align="justify">The University will inform you date and time of handing-over/taking-over of answerbooks and other necessary materials separately.</li><br>
<li align="justify">*Please note that no person shall refuse to accept the assignment of examination work on casual ground, they have to produce necessary proof in this regard. They shall ensure that their availability for assignment is communicated in the prescribed time-limit.</li><br>
<li align="justify">I expect your full cooperation for the smooth conduct of the programme.</li><br>
<li align="justify">Date of Seminar at MUHS, Nashik: <? echo $seminar_date;?>, Time : <? echo $sem_time;?></li><br>

</ul><br>
<!--<p>Date of Seminar at MUHS, Nashik: 2018-05-02 11:00:00</p> -->
<table style="width:100%">
 <tr>		
	<th colspan="1"> Name Of Examination</th> 
	<th>Exam Centre</th> 
	<th colspan="2">Date of Appointment</th>
</tr>
<?  	/*$sql_exm="select EmId from CtAssign_student_th where CenterId='$centre_id'";
 		$res_exm=fexecute($sql_exm);
 		while ($row_exm=farray_fetch($res_exm)) 
 		{
 			extract($row_exm);
 			$exam_id=$EmId;
 			$exam_name=get_val("select EmName from Exams where EmId='$exam_id'","EmName");
 		*/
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

<!-- <table style="width:100%">
	<tr>
		<th>Role</th>
		<th>Name</th>
		<th>Mobile No</th>
		<th>Email Id</th>
	</tr>
	<?
		/* $sql="select TeId,RoleId from CtAssignRole where CntId='$centre_id' and TeId!='$TeId' and Centre_type='TH'";
		$res=fexecute($sql);
		while ($info=farray_fetch($res)) 
		{
			$tchr_id = $info['TeId'];
			$tchr_name=get_val("select FullName from TeacherProfile where TId='$tchr_id'","FullName");
			$mobile=get_val("select Mobile from TeacherProfile where TId='$tchr_id'","Mobile");
			$mail=get_val("select EmailId from TeacherProfile where TId='$tchr_id'","EmailId");
			$roleid = $info['RoleId'];
			$role_name=get_val("select role_description from RoleMaster where role_id='$roleid'","role_description");  */
		
	?>
	<tr>
		<td> <? //echo $role_name; ?></td>
		<td><?// echo $tchr_name; ?></td>
		<td><? //echo $mobile; ?></td>
		<td><? //echo $mail; ?></td>
	</tr>
	<? //} ?>
</table> -->

<!--<p align="justify">1. Copy f.w. for information and necessary actions to: - The Dean / Principal, <?echo $centre_name;?><br>
He/she is requested to make available the copies of the timetable of the examination/s & the notifications issued, if any, to above-mentioned teacher when he/she shall report for duty to work as <?echo $role_name;?> (1) at the Exam Centre.</p>
--><p align="justify">1.	Copy f.w. for information to :- The Dean / Principal, <?echo $clg_name;?><br>
He / she is requested to relieve above-mentioned teacher to work as <?echo $role_name;?>  for the above said Exam Centre.</p>
<p align="justify"><b>*ASSUMPTIONS REFERRED TO IN PARA 3 OF THE APPOINTMENT<b></p>

<p>i)	That none of you has any relation of the following type appearing in the class and faculty for which your appointment is made, at this examination of the University: - wife, husband, son, daughter, grand-son, grand-daughter, brother, sister, nephew.</p>

<p>ii)	That none of you is debarred from examination work by the parent/any other University.</p>

<p>iii)	That you are not undergoing Post Graduate examination of this University.</p>
<!--<p>iv) That you are not undergoing Post Graduate examination of this University</p>-->

<p align="center"><u><b>CONTACT INFORMATION</b></u></p>

<p align="center">Maharashtra University of Health Sciences, Dindori Road, Mhasrul, Nashik - 422 004</p>

<p align="center"><u><b>FOR ANY QUERIES REGARDING APPOINTMENT/ACCEPTANCE/NON-ACCEPTANCE </b></u></p>
 <p align="center"><b>Incharge, Preexam Section:</b></p>
<p align="center">Tel.:- (0253) 2539212, 2539214 (Preexam) Fax :- (0253) 2539215 (Preexam), 2539223, 2539222 (COE Office)</p>

<p align="center">Email :- preexam@muhs.ac.in, drexam@muhs.ac.in (mailto:drexam@muhs.ac.in)</p>

<p align="center"><u><b>FOR ANY PROBLEMS / DIFFICULTIES AT CENTRE</b></u></p>

<p align="center"><b>Controller of Examinations :</b></p>

<p align="center">Tel. :- (0253) 2539219 (COE Office) Email :- preexam@muhs.ac.in, coe@muhs.ac.in, drexam@muhs.ac.in</p> 
<center><p><b>DUTIES & RESPONSIBILITIES OF CENTRAL ASSESSMENT PROGRAMME CUSTODIAN</b></p></center>

<p align="justify">1. NEW PROCEDURE OF DOUBLE EVALUATION (EVALUATION & RE-EVALUATION) SYSTEM IS
PRESCRIBED BY THE UNIVERSITY UNDER ORDINANCE NO.01/2014
(http://muhs.ac.in/upload/Ordinance_No_01_14_Unfair_Means_280916.PDF) . YOU ARE REQUESTED TO
DOWNLOAD A COPY OF THE SAID ORDINANCE FROM THE UNIVERSITY WEBSITE AND CARRY OUT
ASSESSMENT PROGRAMME AS PER PRESCRIBED PROCEDURE.</p>
<p align="justify">2. The 'Assessment Programme Custodians' appointed by the University will be overall Incharge of the Assessment Programme at the respective CAP Centre.</p>
<p align="justify">3. The answerbook evaluation is a vital part of post-examination process, therefore, the Custodian' shall maintain
high standard of confidentiality & strict vigilance during the entire programme. The gravity of confidentiality of work
should be brought to the notice of the examiners and the staff participating in assessment programme.</p>
<p align="justify">4. The Custodian shall make adequate arrangements to receive, count and store the answerbooks at secured
place. If any discrepancy is observed, please report it to the Controller of Examinations immediately on telephone
on receiving of answer books itself.</p>
<p align="justify">5. The assessment of Answerbooks procedure is as follows:-<br>
&nbsp;&nbsp;&nbsp;a. Arrange for a separate room for assessment programme where answerbooks will be arranged in a &nbsp;&nbsp;&nbsp;yearwise,subjectwise & paperwise manner.<br>
&nbsp;&nbsp;&nbsp;b. Arrange for Issue/Receipt counter for staff & seating arrangement for examiners.<br>&nbsp;&nbsp;&nbsp;c. Open one register and record the attendance of the staff and Examiners.<br>
&nbsp;&nbsp;&nbsp;d. Maintain record of Issue/Receipt of answer books separately in the ledger provided to you for next paragraph. e. Issue form No. 5, 6, 8 & 20 to Examiners as applicable. Collect all these forms after necessary action.
</p>
<p align="justify">6. The Custodian can also conduct the assessment programme with the help of the Practical Examiners during
practical examination at the respective centre. For certain subject of some faculty, Practical Examinations are not
prescribed. In such cases, list of Examiners in CD is provided to you alongwith answerbooks. The Custodian will
contact these examiners & carry out assessment of Answerbooks.</p>
<p align="justify">7. It is the sole responsibility of the Custodian of assessment programme to make alternative arrangement of
examiners (in case of non acceptance of examiners) for assessment of answerbooks (as per the panel of
examiners provided) within the stipulated time period given by the University. The panel of examiners will be
provided by respective Faculties/Sections contact numbers of which are mentioned in <?echo $role_name;?> Instructions
Manual.</p>
<p align="justify">8. For Assessment of Answerbooks the Internal Examiners, External Examiners (if available), teachers within the
college, teachers of another colleges located near to the centre may be appointed, as per norms laid down by
respective councils by MUHS.)</p>
<p align="justify">9. Assessment of Answerbook must be done with ‘RED’ ink ball point pen.</p>
<p align="justify">10. The alternative arrangements of examiners will be made after prior permission from the University.</p>
<p align="justify">11. The <?echo $role_name;?> shall tear off mark slip of answer book assessed by the First examiner and keep all of
them in appropriate order.</p>
<p align="justify">12. The <?echo $role_name;?> shall keep all Mark Slips of Answer book(s) on which First Examiner have allotted the
marks and Mark List in one envelope marked as “Packet A”.</p>
<p align="justify">13. The <?echo $role_name;?> shall arrange for Re-Evaluation of all the answer book(s) by the second examiner as
directed by the University.</p>
<p align="justify">14. The <?echo $role_name;?> shall keep all Mark Slips of Answer books on which Second Examiner have allotted the
marks and Mark List in one envelope marked as “Packet B”.</p>
<p align="justify">15. The <?echo $role_name;?> shall complete Online Marks Entries as per prescribed guidelines.</p>
<p align="justify">16. The <?echo $role_name;?> shall submit the <?echo $role_name;?> REPORT OF ANSWER BOOK ASSESSMENT by the
E-mail on Prescribed email Id.</p>
<p align="justify">17. The <?echo $role_name;?> shall forward the Unfair Means Cases reported by the Examiners to the Controller of
Examinations (Through MUHS representative) with his observation in a sealed envelope marked as 'Suspected
Unfair Means Cases'.</p>
<p align="justify">18. After completion of assessment programme, the Custodian shall handover all the evaluated answerbooks to
the MUHS representative as per the list provided along with sealed packet 'A' & 'B' and suspected unfair means
cases (if any).</p>
<p align="justify">19. Payment of entitled Local Conveyance/T.A./D.A./Remuneration etc. to the concerned staff shall be paid as per
MUHS Notifications.</p>
<p align="justify">20. The <?echo $role_name;?> shall make sure that all the expenditure incurred against remuneration for examiners and
honorarium to the staff are audited jointly with the practical examinations expenditure and the audited account &
utilization certificate are sent to MUHS within one month from completion of the programme.</p>

<?//}?>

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