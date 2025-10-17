<?
ob_start();
require_once("../shared/shared_files.php");
extract($_REQUEST);
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',10,10,55,20,10,10);
$mpdf->SetDisplayMode('fullpage');
$SessionName=GetSnName($sel_session);
$ExaminationName=GetExmName($ExmId);
$FacultyName=GetMasterName("Faculty",$sel_faculty);
$CourseName=GetMasterName("Courses",$sel_course);
$BranchName=GetMasterName("branch",$sel_branch);
$ExamName=GetEmName($EmId);
if(!empty($_SESSION['CgId'])) { $sel_college=$_SESSION['CgId']; $CgId=$_SESSION['CgId']; }
$CollegeName=GetMasterName("Colleges",$sel_college);
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center" width="30%"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center" colspan="3">
				<h2>'.UNIVERSITY_NAME_HALLTICKET.'</h2>
				<h3>Marksheet Blank Report</h3>
			</td>
        </tr>
    </tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;margin-top:10px;">
    <tbody>
        <tr> 
        	<td><b>Academic Year : </b>'.$SessionName.'</td>
        	<td colspan="3"><b>Name of Examination : </b>'.$ExaminationName.'</td>
        </tr>
	    <tr> 
	    	<td><b>Faculty : </b>'.$FacultyName.'</td> 
	    	<td colspan="3"><b>Course : </b>'.$CourseName.'</td>
	    </tr> 
	    <tr> 
	    	<td ><b>Branch : </b>'.$BranchName.'</td> 
	    	<td colspan="3"><b>Exam : </b>'.$ExamName.'</td>
	    </tr> 
	    <tr> 
	    	<td colspan="4"><b>College : </b>'.$CollegeName.'</td>
	    </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
		<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
        <td width="33.33%"  style="font-size:10px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
		<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);
?>

<!DOCTYPE html>
<html>
<head>
	<style type="text/css">
    table thead tr { background-color:#d8d6d4; }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
    .text-center{ text-align: center; }
    .text-left{ text-align: left; }
	</style>
</head>
<body>
	<table border="1" style="border-collapse: collapse; width: 100%;">
		<thead>
			
			<tr>
				<th width="5%">No.</th>
				<th width="15%">PR No.</th>
				<th width="40%" class="text-left">Student Name</th>
				<th width="20%">Marksheet No.</th>
				<th width="20%">Student Signature</th>
				<th width="10%">Date</th>
			</tr>
		</thead>
		<tbody>
		<?php
		if(empty($_SESSION['CgId'])) { $ColgCondi="and EfCgId='$sel_college'"; }
		else{ $ColgCondi="and EfCgId='$CgId' ";/*show only approve marksheet and EfSemeResult='P'*/ }

		$SqlCtStuRevalRequest="SELECT RgNo FROM `CtStuRevalRequest` where SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' and CgId='$sel_college' and EntryFlag='E'";
		$ResCtStuRevalRequest=fexecute($SqlCtStuRevalRequest);
		unset($ArrRevalReqRgNo);
		while($DataCtStuRevalRequest=farray_fetch($ResCtStuRevalRequest))
		{
			$ArrRevalReqRgNo[]=$DataCtStuRevalRequest['RgNo'];
		}
		$SqlExmForm="SELECT EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction,ResProStat,EfResDeclDt,EfExmHeldDt from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' $ColgCondi  and EfStatus='E' ORDER BY EfRollNo";
		$ResExmForm=fexecute($SqlExmForm);
		$count=0;
		while($DataExmForm=farray_fetch($ResExmForm))
		{
			extract($DataExmForm);
			$Queryicrregnforms="SELECT concat(CfLastName,' ',Name,' ',Father) as FullName,CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
			$ResQueryicrregnforms=fexecute($Queryicrregnforms);
			$DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
			extract($DataQueryicrregnforms);
			$PROV_PRN_IDENTIFIER='';
			
			if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y') { $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER; }
			?>
				<tr>
					<td class="text-center"><? echo ++$count; ?></td>
					<td class="text-center"><? echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
					<td><? echo $FullName; ?></td>
					<td></td>
					<td></td>
					<td></td>
				</tr>
			<?php
		}
		?>
		</tbody>
	</table>
</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
// $mpdf->WriteHTML($html);
$mpdf->WriteHTML(utf8_encode($html));
$mpdf->Output();
?>