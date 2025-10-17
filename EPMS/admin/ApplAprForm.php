<?
require_once("../MPDF/mpdf.php");
//$mpdf=new mPDF('win-1252','A4','','',8,8,30,60,5,5);
$mpdf=new mPDF('win-1252','A4','','',8,8,15,30,5,5);
ob_start();
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
date_default_timezone_set("Asia/Kolkata"); $date=date("d-m-y h:i:s A");
//$mpdf=new mPDF('utf-8', array(31,22));
//$mpdf->setFooter("|Page {PAGENO} of {nb}|Print Date: $date");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$Tid=base64_decode($_REQUEST['y']);
require_once("../shared/funclib/func_fetch.php");

require_once("../shared/table_config.php");
/*require_once("../shared/combo.php");*/
require_once("form_post.php");
$CgId=$_SESSION['CgId']; // FOR COLLEGE LOGIN
//$center_name=get_val("select CgName from ".TABLE_COLLEGE." where CgId='$sel_center'","CgName");
$form_type=$_REQUEST['form_type'];

$Sql="select * from ". TABLE_TPROFILE . " where TId='$Tid'";
	$sql_res=fexecute($Sql);
	$data=farray_fetch($sql_res);
	extract($data);	
	$Dob=date("d-m-Y", strtotime($Dob));
	$Faculty=get_val("select FcDesc from Faculty where CfFacId='$CfFacId' limit 1","FcDesc");
	$deptid=get_val("select AppointDept from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointDept");
	$DeptName=get_val("select DeptName from CtDeptMaster where DeptId='$deptid' limit 1","DeptName");
	$CurrAcadTeachSub=get_val("select CurrAcadTeachSub from TeacherAcad where TeacherId='$TeacherId' limit 1","CurrAcadTeachSub");
	$EsName=get_val("select EsName from CtAcadSub where Id='$CurrAcadTeachSub' limit 1","EsName");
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
.tb1 tr th, .tb1 tr td{

    border: 0px solid black;
    border-collapse: collapse;
    padding: 5px;

}
</style>
</head>
<body>
	<table style="width: 100%;">
		<tr>
			<td width="10%">
				<img src="../shared/images/Muhs_Logo.png" height="75" width="100" class="img img-responsive">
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
<? //include('../shared/pdf_header.php'); 
	$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px !important; border:0px !important; text-align: center">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px !important; border:0px !important;"></td></tr></table>';
$mpdf->SetHTMLFooter($footer);
$mpdf->SetHTMLFooter($footerE,'E');
 ?>
<br>
<? if ($form_type=='PG') 
{?>

<h4 align="center">Postgraduate Teacher Recognition Format </h4>

<table width="100%" class="tb1" style="border: none !important;">
		<tr>
			<th>Faculty</th>
			<td><? echo $Faculty; ?></td>
			<th>Department</th>
			<td><? echo $DeptName; ?></td>
			<th>Subject</th>
			<td><? echo $EsName; ?></td>
		</tr>
</table><br>
<table width="100%">
	<tr>
	    <th align="left" width="10%">A</th>
	    <th width="90%" align="center">TEACHER’S INFORMATION</th>
	</tr>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
	    <tr>
	 		<th align="left">Teacher Name : </th>
	 		<td colspan="4"><? echo $FullName." ". $MiddleName." ". $LastName;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">DOB</th>
	 		<td colspan="4"><? echo $Dob;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Mobile No</th>
	 		<td colspan="4"><? echo $Mobile;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Gender</th>
	 		<? $Gender=get_val("select CdDesc from codes where CdCode='$Gender' and CdType='SX' limit 1","CdDesc"); ?>
	 		<td colspan="4"><? echo $Gender;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Email Id</th>
	 		<td colspan="4"><? echo $EmailId;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Category</th>
	 		<? $Category=get_val("select CatName from CtCatMaster where CatId='$Category' limit 1","CatName"); ?>
			<td colspan="4"><? echo $Category;?></td>
		</tr>
		<tr>
	 		<th align="left">Current Working College</th>
	 		<? $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName"); ?>
	 		<td colspan="4"><? echo $CgName;?></td>
	 	</tr>
 		<tr>
	 		<th align="left">Current Designation</th>
	 		<? $CrntDesig=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='3' and CgId='$CgId' order by Id DESC limit 1","DesigId"); 
	 			$CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$CrntDesig' limit 1","DesName");
	 		?>
	 		<td colspan="4"><? echo $CrntDesigname;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Type of Appointment</th>
	 		<? $AppointStat=get_val("select AppointStat from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointStat"); 
	 			$AptName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");
	 		?>
	 		<td colspan="4"><? echo $AptName;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Name Change Document</th>
	 		<td colspan="4"><? ?></td>
	 	</tr>
	</thead>
</table>
<table width="100%">
	<tr>
	   <th align="left" width="10%">B</th><th width="90%" align="center">QUALIFICATION DETAILS</th>
	</tr>
</table>
<table>
	<thead>
	    <tr>
	    	<th align="left">Qualifications (Diploma, Graduate, Postgraduate, Superspeciality)</th>
	    	<th align="left">Qualification</th>
	    	<th align="left">University Name </th>
	    	<th align="left">Year</th>
	    	<th align="left"> Documents uploaded in OTD (Yes / No)</th>
	    </tr>
	    <? 	$qli_sql="select * from TeacherQual where TeacherId='$TeacherId' order by Id DESC";
	    	$qli_res=fexecute($qli_sql);
	    	while($qli_data=farray_fetch($qli_res))
	    	{
	    	extract($qli_data);
	     ?>
	    <tr>
	    	<td>
	    	<?
	    		$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$QualType' limit 1","LevelDesc");
	    		echo $LevelDesc;
	    	?>
	    	</td>
	    	<td>
	    		<? $Qual=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName");
	    		echo $Qual; 
	    		?>
	    	</td>
	    	<td> <? echo $QualUniv; ?> </td>
	    	<td><? echo $QualPasYr; ?></td>
	    	<td></td>
	    </tr><? } ?>
	</thead></table>
	<table width="100%">
	<tr>
	   <th align="left" width="10%">C</th><th width="90%" align="center">State Council Registration / Central Council Registration Details (if applicable)</th>
	</tr>
</table>
	<table>
		<thead>
	    <tr>
	    	<th colspan="4" style="font-weight: normal;">It is certified that my UG & PG qualifications is registered with Central Council/ State Council and relevant documents have been uploaded in OTD.</th>
	    </tr>
	 		<?
	    		$oth_sql="select * from TeacherOthEdu where TeacherId='$TeacherId'";
	    		$oth_res=fexecute($oth_sql);
	    		$oth_data=farray_fetch($oth_res);
	    		extract($oth_data);
	    	?>
	    <tr>
	    	<th align="left">State Council Registration Number</th>
	    	<td> <? echo $StCouncilRg; ?></td>
	    	
	    	<td colspan="2"><?if($StCouncilDate!="" and $StCouncilDate!="0000-00-00") {echo $StCouncilDate=date("d-m-Y", strtotime($StCouncilDate));}else{echo "";} ?></td>
	    </tr>
	    <tr>
	    	<th align="left">Central Council Registration Number</th>
	    	<td> <?$CtCouncilRg;?> </td>
	    	
	    	<td colspan="2"><? if ($CtCouncilDate!="" and $CtCouncilDate!="0000-00-00") {echo $CtCouncilDate=date("d-m-Y", strtotime($CtCouncilDate)); }else{echo "";}?></td>
	    </tr> 
	</thead> 
</table>
	<table width="100%">
	<tr>
	   <th align="left" width="10%">D</th><th width="90%" align="center">Current Academic Experience Details</th>
	</tr>
</table>
<table  border="1" width="100%">
    <tr>
    	<th align="left">Course</th>
    	<th align="left">Designation</th>
    	<th align="left">From</th>
    	<th align="center">Approved</th>
    </tr>
    <?
    	$exp_sql="select * from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='3' and CgId='$CgId' order by Id DESC limit 1";
    	$exp_res=fexecute($exp_sql);
    	$exp_data=farray_fetch($exp_res);
    	extract($exp_data);
    	$AcadCourse=get_val("select AcadCourse from TeacherAcad where TeacherId='$TeacherId' ","AcadCourse");
    	$ExpLvl=get_val("select CoName from Courses where CfCoId='$AcadCourse' limit 1","CoName");
    	$ExpDesig=get_val("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
    	$PgApprov=get_val("select PgApprov from TeacherAcad where TeacherId='$TeacherId' limit 1","PgApprov");
    	if ($PgApprov==1) {
    		$PgApprov="Yes";
    	}else{
    		$PgApprov="No";
    	}
    ?>
    <tr>
    	<td align="left"><? echo $ExpLvl; ?> </td>
    	<td align="left"><? echo $ExpDesig; ?></td>
    	<td align="left"><? echo $DtOfJoin=date("d-m-Y", strtotime($DtOfJoin)); ?></td>
    	<td align="center"><? echo $PgApprov; ?></td>
    </tr>
	<tr>
		<td colspan="3">I have uploaded relevant Experience Certificate documents in OTD</td>
	</tr>
</table><pagebreak><br>
<table width="100%">
	<tr>
	   <th align="left" width="10%">E</th><th width="90%" align="center">Research Article Publications</th>
	</tr>
</table>
<table  border="1" width="100%" style="border-collapse: collapse;">
	<tr>
		<th colspan="4" style="font-weight: normal;">I hereby certify that my publications meets criteria prescribed by the Central Council/ University and details of publications are as under:</th>
	</tr>
    <tr>
    	<th colspan="2" align="left">Designation</th>
    	<th align="left">National</th>
    	<th align="left">International</th>
    	
    </tr>
    <?
    	
	    $sum=get_val("SELECT count(*) AS Total FROM TeacherRsrch where TeacherId='$TeacherId'","Total");
    	$rch_sql="select distinct(ResPubDesig) from TeacherRsrch where TeacherId='$TeacherId'";
    	$rch_res=fexecute($rch_sql);
    	while($rch_data=farray_fetch($rch_res))
    	{
    		
	    	extract($rch_data);
			$in_count=get_val("select count(ResPubType) as cnt from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='I' and ResPubDesig='$ResPubDesig'","cnt");
	    	$na_count=get_val("select count(*) as cnt from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='N' and ResPubDesig='$ResPubDesig'","cnt");
	   		$ResPubDesig=get_val("select DesName from CtDesigMaster where DesId='$ResPubDesig' limit 1 ","DesName");

    ?>
    <tr>
    	<td colspan="2" align="left"><? echo $ResPubDesig; ?> </td>
    	<td align="left"><? echo $na_count; ?></td>
    	<td align="left"><? echo $in_count; ?></td>
    </tr>
     <? } ?>
    <tr>
    	<th colspan="2" align="left">No. Of Publications</th>
    	<td colspan="2" align="left"><? echo $sum; ?></td>
    </tr>
	
	<tr>
		<td colspan="4">NOTE:“*” It is mandatory to upload these documents in OTD.</td>
	</tr>
</table>
<table width="100%">
	<tr>
	   <th align="left" width="10%">F</th><th width="90%" align="center">List of Documents:</th>
	</tr>
</table>
<table width="100%">
	<tr>
		<th>Sr. No.</th>
		<th align="left">Documents to be uploaded in OTD</th>
		<th>Verification by College Yes / No </th>
		<th>Verification by MUHS Yes / No </th>
	</tr>
	<tr>
		<td align="center">01</td>
		<td>UG Degree Certificate </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">02</td>
		<td>PG Degree Certificate </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">03</td>
		<td>Name Change Certificate (Gazette Copy / Affidavit / Marriage Certificate) </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">04</td>
		<td>Date of Birth Certificate </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">05</td>
		<td>Latest Appointment order </td>
		<td></td>
		<td></td>
	</tr>	 
	<tr>
		<td align="center">06</td>
		<td>Joining Report by Teacher </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">07</td>
		<td>Experience certificate</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">08</td>
		<td>Resignation Letter</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">9</td>
		<td>Relieving order/ Letter</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">10</td>
		<td>Caste Certificate, if applicable</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">11</td>
		<td>Caste Validity Certificate, if applicable</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">12</td>
		<td>Non-creamy layer Certificate, if applicable</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">13</td>
		<td>MUHS UG approval letter</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">14</td>
		<td>MUHS PG Teacher Recognition letter</td>
		<td></td>
		<td></td>
	</tr>
</table>
<table width="100%">
	<tr>
	   <th align="left" width="10%">G</th><th width="90%" align="center">Undertaking of the Teacher</th>
	</tr>
</table>
<table  border="1" width="100%" style="border-collapse: collapse;">

	<tr>
		<td colspan="2"><p>•	I have uploaded my qualification, experience, registration details in Academic online Teachers Database. </p>
		<p>•	I hereby submit that information furnished by me is true and authentic & if any information or document is found false or forged at any time, the University has right to initiate action against me.</p><br>
			<p> Place:- </p><br>
			<p>Date:-</p>
			
		</td><br>
	</tr>
</table>
<table width="100%">
	<tr>
		<td align="right">Name and Signature of the Teacher</td>
	</tr>
</table>

	<table width="100%">
	<tr>
	   <th align="left" width="10%">H</th><th width="90%" align="center">Undertaking of the Dean/Principal</th>
	</tr>
</table>
<table  border="1" width="100%" >
	<tr>
		<td colspan="2"><p>• It is submitted that educational documents, experience and publication documents of the aforesaid teacher have been verified and it is certified that, aforesaid teacher fulfills eligibility criteria as prescribed by the Central Council & University for current designation. </p>
		<p>• It is also certified that aforesaid teacher have uploaded relevant documents viz. Qualifications, Experience & Publication documents in Academic Online Teachers Database. In case if any document(s) is found false / forge then Dean / Principal shall initiated suitable against such Teacher. </p>
		<P>• I certify that information furnished is true & correct.</P>
		<br>
			<p> Place:- </p><br>
			<p>Date:-</p><br>
		</td>
<br><br><br>
	</tr>
</table>
<table width="100%">
	<tr>
		<td align="center" width="50%">Seal & Stamp</td>
		<td align="right" width="50%">Signature & Stamp of Dean/Principal Name of College</td>
	</tr>
</table>
<br>
<table width="100%" style="border: none !important;" class="tb1">
	<tr>
		<td colspan="2"><b>For Office use only:</b><br>
		On scrutiny of proposal, it is observed as under:<br>
		1. Eligible to grant “Approval” as per University norms.<br>
		2. Not Eligible.  Kindly specify reasons: ………………………………………………………………………………………………………………………………………………………………………………………………………………….<br>
		</td>
	</tr>
	<tr>
		<th align="left">
			<b>Clerk</b>
		</th>
		<th align="Right">
			<b>Faculty In charge</b>
		</th>
	</tr>
</table>
<? }elseif ($form_type=='UG') { ?>
<h4 align="center">Teacher Approval Application Format </h4>
<table width="100%" class="tb1" style="border: none !important;">
		<tr>
			<th>Faculty</th>
			<td><? echo $Faculty; ?></td>
			<th>Department</th>
			<td><? echo $DeptName; ?></td>
			<th>Subject</th>
			<td><? echo $EsName; ?></td>
		</tr>
</table><br>
<table width="100%">
	<tr>
	    <th align="left" width="10%">A</th>
	    <th width="90%" align="center">TEACHER’S INFORMATION</th>
	</tr>
</table>
<table width="100%">
	<tr>
	 		<th align="left">Teacher Name : </th>
	 		<td colspan="4"><? echo $FullName." ". $MiddleName." ". $LastName;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">DOB</th>
	 		<td colspan="4"><? echo $Dob;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Mobile No</th>
	 		<td colspan="4"><? echo $Mobile;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Gender</th>
	 		<? $Gender=get_val("select CdDesc from codes where CdCode='$Gender' and CdType='SX' limit 1","CdDesc"); ?>
	 		<td colspan="4"><? echo $Gender;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Email Id</th>
	 		<td colspan="4"><? echo $EmailId;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Category</th>
	 		<? $Category=get_val("select CatName from CtCatMaster where CatId='$Category' limit 1","CatName"); ?>
			<td colspan="4"><? echo $Category;?></td>
		</tr>
		<tr>
	 		<th align="left">Current Working College</th>
	 		<? $CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName"); ?>
	 		<td colspan="4"><? echo $CgName;?></td>
	 	</tr>
 		<tr>
	 		<th align="left">Current Designation</th>
	 		<? $CrntDesig=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='2' and CgId='$CgId' order by Id DESC limit 1","DesigId"); 
	 			$CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$CrntDesig' limit 1","DesName");
	 		?>
	 		<td colspan="4"><? echo $CrntDesigname;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Type of Appointment</th>
	 		<? $AppointStat=get_val("select AppointStat from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointStat"); 
	 			$AptName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");
	 		?>
	 		<td colspan="4"><? echo $AptName;?></td>
	 	</tr>
	 	<tr>
	 		<th align="left">Name Change Document</th>
	 		<td colspan="4"><? ?></td>
	 	</tr>
</table>
<table width="100%">
	<tr>
	    <th align="left" width="10%">B</th>
	    <th width="90%" align="center">QUALIFICATION DETAILS</th>
	</tr>
</table>
<table width="100%">
	<tr>
	    	<th align="left">Qualifications (Diploma, Graduate, Postgraduate, Superspeciality)</th>
	    	<th align="left">Qualification </th>
	    	<th align="left">University Name </th>
	    	<th align="left">Year</th>
	    	<th align="left">Documents uploaded in OTD (Yes / No)</th>
	    </tr>
	    <? 	$qli_sql="select * from TeacherQual where TeacherId='$TeacherId' order by Id DESC";
	    	$qli_res=fexecute($qli_sql);
	    	while($qli_data=farray_fetch($qli_res))
	    	{
	    	extract($qli_data);
	     ?>
	    <tr>
	    	<td>
	    	<?
	    		$LevelDesc=get_val("select LevelDesc from CtCourseLevel where LevelId='$QualType' limit 1","LevelDesc");
	    		echo $LevelDesc;
	    	?>
	    	</td>
	    	<td>
	    		<? echo $Qual=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName"); ?>
	    	</td>
	    	<td> <? echo $QualUniv; ?> </td>
	    	<td><? echo $QualPasYr; ?></td>
	    	<td></td>
	    </tr><? } ?>
</table>
<table width="100%">
	<tr>
		<th align="left" width="10%">C</th>
		<th colspan="4" align="center">State Council Registration / Central Council Registration Details (if applicable)</th>
	</tr>
</table>
<table>
	    <tr>
	    	<th colspan="4" style="font-weight: normal;" >It is certified that my UG & PG qualifications registered with Central Council/ State Council and relevant documents have been uploaded in OTD.</th>
	    </tr>
	 		<?
	    		$oth_sql="select * from TeacherOthEdu where TeacherId='$TeacherId'";
	    		$oth_res=fexecute($oth_sql);
	    		$oth_data=farray_fetch($oth_res);
	    		extract($oth_data);
	    	?>
	    <tr>
	    	<th align="left">State Council Registration Number</th>
	    	<td> <? echo $StCouncilRg; ?></td>
	    	<td colspan="2">
	    		<?if($StCouncilDate!="" and $StCouncilDate!="0000-00-00") {echo $StCouncilDate=date("d-m-Y", strtotime($StCouncilDate));}else{echo "";} ?>
	    	</td>
	    </tr>
	    <tr>
	    	<th align="left">Central Council Registration Number</th>
	    	<td> <? echo $CtCouncilRg; ?> </td>
	    	<td colspan="2"><? if($CtCouncilDate!="" and $CtCouncilDate!="0000-00-00"){$CtCouncilDate=date("d-m-Y", strtotime($CtCouncilDate));}
	    	 else{echo "";} ?></td>
	    </tr>  
</table><pagebreak><br>
	<table width="100%">
	<tr>
		<th align="left" width="10%">D</th>
		<th colspan="4" align="center">Current Academic Experience Details</th>
	</tr>
</table>
<table width="100%">
	<tr>
    	<th align="left">Course</th>
    	<th align="left">Designation</th>
    	<th align="left">From</th>
    	<th align="center">Approved</th>
    </tr>
    <?
    	$exp_sql="select * from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='2' and CgId='$CgId' order by Id DESC limit 1";
    	$exp_res=fexecute($exp_sql);
    	$exp_data=farray_fetch($exp_res);
    	extract($exp_data);
    	$AcadCourse=get_val("select AcadCourse from TeacherAcad where TeacherId='$TeacherId' ","AcadCourse");
    	$ExpLvl=get_val("select CoName from Courses where CfCoId='$AcadCourse' limit 1","CoName");
    	$UgApprov=get_val("select UgApprov from TeacherAcad where TeacherId='$TeacherId' limit 1","UgApprov");
    	$ExpDesig=get_val("select DesName from CtDesigMaster where DesId='$DesigId' limit 1","DesName");
    	if ($UgApprov==1) {
    		$UgApprov="Yes";
    	}else{
    		$UgApprov="No";
    	}

    ?>
    <tr>
    	<td align="left"><? echo $ExpLvl; ?> </td>
    	<td align="left"><? echo $ExpDesig; ?></td>
    	<td align="left"><? echo $DtOfJoin=date("d-m-Y", strtotime($DtOfJoin)); ?></td>
    	<td align="center"><? echo $UgApprov; ?></td>
    </tr>
	<tr>
		<td colspan="4">I have uploaded relevant Experience Certificate documents in OTD</td>
	</tr>
</table>
<table  width="100%">
	<tr>
		<th align="left" width="10%">E</th>
		<th width="90%" align="center">Research Article Publications</th>
	</tr>
</table>
<table width="100%">
	<tr>
		<th colspan="4" style="font-weight: normal;">I hereby certify that my publications meets criteria prescribed by the Central Council/ University and details of publications are as under:</th>
	</tr>
    <tr>
    	<th colspan="2" align="left">Designation</th>
    	<th align="left">National</th>
    	<th align="left">International</th>
    </tr>
    <?
    	$sum=get_val("SELECT count(*) AS Total FROM TeacherRsrch where TeacherId='$TeacherId'","Total");
    	$rch_sql="select distinct(ResPubDesig) from TeacherRsrch where TeacherId='$TeacherId'";
    	$rch_res=fexecute($rch_sql);
    	while($rch_data=farray_fetch($rch_res))
    	{
    		
	    	extract($rch_data);
			$in_count=get_val("select count(ResPubType) as cnt from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='I' and ResPubDesig='$ResPubDesig'","cnt");
	    	$na_count=get_val("select count(*) as cnt from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='N' and ResPubDesig='$ResPubDesig'","cnt");
	   		$ResPubDesig=get_val("select DesName from CtDesigMaster where DesId='$ResPubDesig' limit 1 ","DesName");

    ?>
    <tr>
    	<td colspan="2" align="left"><? echo $ResPubDesig; ?> </td>
    	<td align="left"><? echo $na_count; ?></td>
    	<td align="left"><? echo $in_count; ?></td>
    </tr>
     <? } ?>
    <tr>
    	<th colspan="2" align="left">No. Of Publications</th>
    	<td colspan="2" align="left"><? echo $sum; ?></td>
    </tr>
	<tr>
		<td colspan="4">NOTE:“*” It is mandatory to upload these documents in OTD.</td>
	</tr>
</table>
<table width="100%">
	<tr>
	   <th align="left" width="10%">F</th><th width="90%" align="center">List of Documents:</th>
	</tr>
</table>
<table width="100%">
	<tr>
		<th>Sr. No.</th>
		<th align="left">Documents to be uploaded in OTD</th>
		<th>Verification by College Yes / No </th>
		<th>Verification by MUHS Yes / No </th>
	</tr>
	<tr>
		<td align="center">01</td>
		<td>UG Degree Certificate </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">02</td>
		<td>PG Degree Certificate </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">03</td>
		<td>Name Change Certificate (Gazette Copy / Affidavit / Marriage Certificate) </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">04</td>
		<td>Date of Birth Certificate </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">05</td>
		<td>Latest Appointment order </td>
		<td></td>
		<td></td>
	</tr>	 
	<tr>
		<td align="center">06</td>
		<td>Joining Report by Teacher </td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">07</td>
		<td>Experience certificate</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">08</td>
		<td>Resignation Letter</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">9</td>
		<td>Relieving order/ Letter</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">10</td>
		<td>Caste Certificate, if applicable</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">11</td>
		<td>Caste Validity Certificate, if applicable</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">12</td>
		<td>Non-creamy layer Certificate, if applicable</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">13</td>
		<td>MUHS UG approval letter</td>
		<td></td>
		<td></td>
	</tr>
	<tr>
		<td align="center">14</td>
		<td>MUHS PG Teacher Recognition letter</td>
		<td></td>
		<td></td>
	</tr>
</table>
<table  width="100%">
	
	<tr><th align="left" width="10%">G</th>
	    <th align="center" width="90%">Undertaking of the Teacher</th>
	</tr>
</table>
<table width="100%">
	<tr>
		<td colspan="2"><p>• I have uploaded my qualification, experience, registration details in Academic online Teachers Database. </p>
		<p>•	I hereby submit that information furnished by me is true and authentic & if any information or document is found false or forged at any time, the University has right to initiate action against me.</p><br>
			<p> Place:- </p><br>
			<p>Date:-</p>
			
		</td><br>
	</tr>
</table>
<table width="100%">
	<tr>
		<td align="right">Name and Signature of the Teacher</td>
	</tr>
</table>
<table  width="100%">
<tr>
	<th align="left" width="10%">H</th>
    <th align="center" width="90%" >Undertaking of the Dean/Principal</th>
</tr>
</table>
<table>
	<tr>
		<td ><p>• It is submitted that educational documents, experience and publication documents of the aforesaid teacher have been verified and it is certified that, aforesaid teacher fulfills eligibility criteria as prescribed by the Central Council & University for current designation. </p>
		<p>• It is also certified that aforesaid teacher have uploaded relevant documents viz. Qualifications, Experience & Publication documents in Academic Online Teachers Database. In case if any document(s) is found false / forge then Dean / Principal shall initiated suitable against such Teacher. </p>
		<P>• I certify that information furnished is true & correct.</P>
		<br>
			<p> Place:- </p><br>
			<p>Date:-</p><br>
		</td>
<br><br><br>
	</tr>
</table>
<table width="100%">
	<tr>
		<td align="center" width="50%">Seal & Stamp Name of College</td>
		<td align="right" width="50%">Signature & Stamp of Dean/Principal </td>
	</tr>
</table>
<br>
<table width="100%" style="border: none !important;" class="tb1">
	<tr>
		<td colspan="2"><b>For Office use only:</b><br>
		On scrutiny of proposal, it is observed as under:<br>
		1. Eligible to grant “Approval” as per University norms.<br>
		2. Not Eligible.  Kindly specify reasons: ………………………………………………………………………………………………………………………………………………………………………………………………………………….<br>
		</td>
	</tr>
	<tr>
		<th align="left">
			<b>Clerk</b>
		</th>
		<th align="Right">
			<b>Faculty In charge</b>
		</th>
	</tr>
</table>
<? } ?>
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