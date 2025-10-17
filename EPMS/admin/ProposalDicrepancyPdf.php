<?
require_once("../MPDF/mpdf.php");
$mpdf=new mPDF('win-1252','A4','','',5,5,60,15,5,5);
$mpdf->SetDisplayMode('fullpage');
ob_start();
require_once("../shared/shared_files.php");
extract($_POST);
$sel_session=base64_decode($_REQUEST['C']);
$sel_course=base64_decode($_REQUEST['A']);
$sel_faculty=base64_decode($_REQUEST['B']);
$sel_college=base64_decode($_REQUEST['D']);
$sel_level=base64_decode($_REQUEST['E']);
$Session_SrNo=GetSnSrNo($sel_session);
$faculty_code=get_val("select FcCode from Faculty where CfFacId='$sel_faculty'","FcCode");
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");

$course_code=get_val("select CoCode from Courses where CfCoId='$sel_course'","CoCode");
$course_name=get_val("select CoName from Courses where CfCoId='$sel_course'","CoName");

$session_year=get_val("select SnYear from Sessions where SnNo='$sel_session'","SnYear");
$session_name=get_val("select SnName from Sessions where SnNo='$sel_session'","SnName");

$college_code=get_val("select CgId from Colleges where CgId='$sel_college'","CgId");
$college_name=get_val("select CgName from Colleges where CgId='$sel_college'","CgName");

date_default_timezone_set("Asia/Kolkata"); 
$date=date("d-m-y h:i:s A");

$header = '<table style="width: 100%;">
			<tr>
				<td width="10%">
						<img src="../shared/images/logo.png" height="75" width="100" class="img" class="img-responsive">
				</td>
				<td align="left" colspan="0" width="90%">
						<div style="padding-bottom:05px !important;font-size:21px;font-family: mangal;">महाराष्ट्र आरोग्य विज्ञान विद्यापीठ, नाशिक</div>
						<div style="padding-bottom:05px !important;font-size:18x;">MAHARASHTRA UNIVERSITY OF HEALTH SCIENCES, NASHIK</div>
						<div style="padding-bottom:05px !important;font-size:13px;font-family: mangal;">दिंडोरी रोड,म्हसरूळ, नाशिक ४२२००४</div>
						<div style="padding-top:05px !important;font-size:12px;">Dindori Road, Mhasrul, Nashik - 422004</div>
				</td>
			</tr>
		</table> <br>
		<table border="1" style=" border-collapse: collapse; width: 100%;">
		<tr>
			<td style="text-align: center;font-size:14px"><b> List of Students Admitted (PG) for the Academic Year '. $session_year .' (Proposal Dicrepancy Report)</b></td>
		</tr>
		<tr>
			<td style="text-align: center;font-size:12px"><b>Name of Colleges : </b>'. $college_name .'</td>
		</tr>
</table>';
$footer = '<table width="100%" style="border:0px !important;"><tr><td width="33.33%" align="left" style="font-size:11px !important; border:0px;">Print Date:'.$date.'</td><td width="33.33%"  style="font-size:11px; border:0px !important; text-align:center;">Page {PAGENO} of {nb}</td><td width="33.33%" style="font-size:11px; border:0px !important;"></td></tr></table>';

$mpdf->SetHTMLHeader($header);
$mpdf->SetHTMLFooter($footer);
?>
<html>
<head>
<style>
table, th, td {
    border: 1px solid black;
    border-collapse: collapse;
    padding: 5px;	
}
table,td
{font-size:12px;}
.tbl
{text-align:center;}
</style>
</head>
<body>
	<!-- <div style="margin-top:10px;margin-bottom:10px;"><b>College: <? echo $college_name; ?></b></div> -->
	 <table  width="100%">
		<tr>
			<th>Sr. No.</th>
			<th >Name of the Students as per the Last Qualifying Degree</th>
			<th>Course</th>
			<th>Required Original Documents</th>
		</tr>
		<?
		echo $sql="select Name,Father,CfLastName, CfCoId from icrregnforms where BatchNo='$sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CfCoId in(select CfCoId from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level') and CgId='$sel_college'";
			$result=fexecute($sql);
			$i=1;
			while($fetch=farray_fetch($result))
			{
						extract($fetch);
						$Courses=get_val("select CoName from Courses where CfCoId='$CfCoId'","CoName");
						$sqldoc="select FormNo from icrregnforms where  BatchNo='$sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CgId='$sel_college' and CfCoId='$CfCoId'";
						$Docid=get_val("select DocId from doc_upload  where FormNo in(select FormNo from icrregnforms where  BatchNo='$sel_session' and CfSnSrNo='$Session_SrNo' and CfFcId='$sel_faculty' and CgId='$sel_college' and CfCoId='$CfCoId') limit 1 " ,"DocId");
						$DocName=get_val("select DocName from  CtListDoc where DocId='$Docid' limit 1","DocName");
						$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$CfCoId' And CfCgId='$sel_college'","Intake");
						$Admitd_stud=get_val("select count(*) As num from icrregnforms where BatchNo='$sel_session' AND CfFcId='$sel_faculty' AND CfCoId='$CfCoId' AND CgId='$sel_college' AND CfApprovStat='H'","num");	
					?>	
					<tr>
					<td><?php echo $i++;?></td>
					<td><?php echo $CfLastName.' '. $Name .' '.$Father. ' '.$CfCoId; ?></td>
					<td><?php echo $Courses; ?></td>	
					<td><?php echo $DocName; ?></td>	
					</tr>
					<? } ?>		
	</table>
	<br> 
	 <table class="tbl" width="100%" >
	 	<tr>
			<td><?echo"<b>Total College Intake:</b> " .$intake;?></td>
			<td><? echo"<b>Total College Admitted Student: </b>" .$Admitd_stud; ?></td>
			<td><? echo"<b>Total Vacant Seat:</b>" .$vacant=($intake - $Admitd_stud);?></td>
		</tr>
	 </table>
</body>
<?
$html = ob_get_contents();
ob_end_clean(); 
$mpdf->WriteHTML($html);
$mpdf->SetDisplayMode('fullpage');
$mpdf->Output();  
exit; 
?>
