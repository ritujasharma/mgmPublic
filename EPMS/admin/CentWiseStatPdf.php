<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,50,6,6);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);

if ($_SESSION['CgId']!='') 
{
	$CgId=$_SESSION['CgId'];
	$sel_center=$CgId;
}
if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
{
	$NoOfBlockId=get_val("SELECT id,IntekCp,NoOfBlock FROM `CtAssiColgThEx` where SnNo='$sel_session' and CgId='$sel_center' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' and CoId like '%|$sel_course|%' limit 1","id");
}
elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
{
	$NoOfBlockId=get_val("SELECT id,IntekCp,NoOfBlock FROM `CtAssiColgThEx` where SnNo='$sel_session' and FcId='$sel_faculty' and CgId='$sel_center' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1' limit 1","id");
}
$SqlCtAssiColgThExChild="SELECT * FROM `CtAssiColgThExChild` where CtAssignId='$NoOfBlockId' and EntryStat='1' and EntryFlag='E' and CoId='$sel_course' ";
$resCtAssiColgThExChild=fexecute($SqlCtAssiColgThExChild);
unset($ArrBolckCapacity); unset($ArrBlockName);
while ($dataAssiColgThEx=farray_fetch($resCtAssiColgThExChild)) 
{
	//$ArrBlockId=$dataAssiColgThEx['Id'];
	$ArrBolckCapacity=array_filter(explode("|",$dataAssiColgThEx['BolckCapacity']));
	$ArrBlockId=$ArrBlockName=array_filter(explode("|",$dataAssiColgThEx['BlockName']));
}

$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
//$header=file_get_contents("../shared/pdf_header.php");

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>CenterWise Statistics</h4></td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>
</tr>

<tr>
    <td colspan="4" ><b>Exam : </b>'.$EmName.'</td>
</tr>
</tbody>
</table>
';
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
{
	font-size:12px;
}
</style>
</head>
<body>
<?
$SqlCent="select CgId,No_of_students,CenterId from CtAssign_student_th where SnNo='$sel_session' and ExmId='$ExmId' and FacId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and EntryStat='1'";
$Res=fexecute($SqlCent);unset($ArrCenterId);unset($ArrNoOfStudent);
while ($Data=farray_fetch($Res)) 
{
	extract($Data);
	$ArrNoOfStudent[]=$No_of_students;
	$ArrCenterId[]=$CenterId;
	$ArrCgId[]=$CgId;
}
$GetSnSrNo=GetSnSrNo($sel_session);
?>			
			<table width="100%">
				<thead>
				<tr>
					<th style="text-align: left;">Center</th>
					<th style="text-align: center;" colspan="2">Seat Nos.</th>
					<th></th>
				</tr>
				</thead>
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th style="text-align:center;width: 30%;"></th>
						<th style="text-align:center;width: 10%;">From</th>
						<th style="text-align:center;width: 10%;">To</th>
						<th style="text-align:center;width: 10%;">Total</th>
					</tr>
				
				<tbody>
					<?
					$count=0;
					foreach ($ArrCenterId as $key => $value) 
					{
						$count++;
						$ExamSub="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$ArrCgId[$key]' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'";
						$ResExamSub=fexecute($ExamSub);unset($ArrId);
						while ($DataExamSub=farray_fetch($ResExamSub)) 
						{
							$ArrId[]=$DataExamSub['RgNo'];
						}
						$tot=$ArrNoOfStudent[$key];
						$CenterName=get_val("select concat(CgCode,' ',CgName) as CollegeName from Colleges where CgId='$value' limit 1","CollegeName");
						$EfRgIdUp="select EfRollNo from  ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId in ( '" . implode($ArrId, "', '") . "' ) and EfCent='$value' order by EfRollNo ASC";
						
						$ResUp=fexecute($EfRgIdUp);unset($ArrEfRollNo);
						while($DataRoll=farray_fetch($ResUp))
						{
							extract($DataRoll);
							$ArrEfRollNo[]=$EfRollNo;
						}
						
					?>
					<tr>
						<td style="width: 30%"><? echo $CenterName; ?></td>
						<td style="width: 10%;text-align: center;"><? echo $ArrEfRollNo[0]; ?></td>
						<td style="width: 10%;text-align: center;"><? echo end($ArrEfRollNo); ?></td>
						<td style="width: 10%;text-align: center;"><? echo $tot; ?></td>
					</tr>	
				<?	}if($count==0){?>
					<tr>
						<td colspan="3" style="color: red;text-align: center;"><p>No Record Found..!</p></td>
					</tr>
					<? }?>		
				</tbody>
			</table>
		
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
/*$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);*/
$mpdf->Output(); 
exit;
?>