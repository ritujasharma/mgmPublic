<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$date=date("d-m-y h:i:s A");
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',10,10,55,15,5,10);
$mpdf->SetDisplayMode('fullpage');
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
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
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$CfFcId' limit 1","FcDesc");
$branch_name=get_val("SELECT branch_name FROM `branch` where CfBrId='$EsStrId' limit 1","branch_name");
$CenterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");

$br_name=get_val("select branch_name from branch where CfBrId='$sel_branch' limit 1", "branch_name");
$footer = '<table width="100%" style="border:0px !important;margin-top:15%;">
<tr>
<td width="90%" align="left" style="font-size:11px !important; border:0px !important;">Print Date:'.$TimeStamp.'</td>
<td  style="font-size:11px !important; border:0px !important;">Page {PAGENO} of {nb}</td>

</tr>
</table>';
//$header=file_get_contents("../shared/pdf_header.php");
if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>Block Assignment List</h4></td>
</tr>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$SnName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
    <td width="40%" ><b>Course: </b>'.$CoName.'</td>
    <td width="10%" ><b>Branch: </b>'.$BrName.'</td>
</tr>

<tr>
    <td colspan="2" ><b>Exam : </b>'.$EmName.'</td>
	<td  colspan="2"><b>Center Name : </b>'.$CenterName.'</td>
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
   if(STUDENT_CENTER_ASSIGN_TH=='MFACULTY')
	{
		$sqlCtAssignBlock="select RgNo from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
	}
	elseif(STUDENT_CENTER_ASSIGN_TH=='SFACULTY')
	{
		$sqlCtAssignBlock="select RgNo from CtAssignBlock where SnNo='$sel_session' and ExmId='$ExmId' and FcId='$sel_faculty' and CoId='$sel_course' and BrId='$sel_branch' and EmId='$EmId' and CentreId='$sel_center'";
	}

	$resCtAssignBlock=fexecute($sqlCtAssignBlock);
	while ($data1=farray_fetch($resCtAssignBlock)) 
	{
		$RgNo[]=$data1['RgNo'];	
	}
	
	$sqlstud="select EfRollNo,EfRgId from ExamForms where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId' and EfCent='$sel_center' and EfRgId in ( '" . implode($RgNo, "', '") . "' ) and EfRollNo!='' and EfPayStat in('E','S') order by EfRollNo";
	$res=fexecute($sqlstud);
	$res_count=fnum_rows($res);
	$cnt=0;
	while ($data=farray_fetch($res)) 
	{
		$EfRollNo[]=$data['EfRollNo'];
		$EfRgId[]=$data['EfRgId'];
	}
if (PARAM_CONFIG_MODE=="BATU") 
{
    $TableHeadName="Unique No";
}
else
{
    $TableHeadName="Student Seat No";
}
	$CapacityCounter=0;
	foreach ($ArrBlockId as $key => $value) 
		{
			$BlockCapacity1=$ArrBolckCapacity[$key];
			$BlockName1=$ArrBlockName[$key];
			?> 
			<table width="100%">
				<tr>
					<td colspan="5"><b>Block Name : </b><? echo $value; ?>&nbsp;&nbsp;&nbsp;<b>Block Capacity : </b><?echo $BlockCapacity1; ?></td>
				</tr>
				<thead>
				<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
					<th width="10%" style="text-align:center;">Sr.No</th>
					<th width="50%" style="text-align:left;">Student Name</th>
					<th width="15%" style="text-align:center;">Student PR No</th>
					<th width="15%" style="text-align:center;"><?echo $TableHeadName;?></th>
					<th width="10%" style="text-align:center;">Status</th>
				</tr>
				</thead>
				<tbody>
				<?$count=1;
				for ($i=0; $i < $BlockCapacity1; $i++) 
				{ 
					unset($StudName);
					$Roll_No=$EfRollNo[$CapacityCounter];
					$PRN_No=$EfRgId[$CapacityCounter];
					$StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$EfRgId[$CapacityCounter]' and CfCoId='$sel_course' limit 1","FullName");
					$EntryFlag=get_val("select EntryFlag from CtAssignBlock where RgNo='$PRN_No' and SnNo='$sel_session' and ExmId='$ExmId' and EmId='$EmId' limit 1","EntryFlag");
					if ($EntryFlag=='E') 
					{
						$AssignStatus="Assigned";
						$color="green";
					}
					elseif ($EntryFlag=='') 
					{
						$AssignStatus="Not Assigned";
						$color="red";

					}
					if($Roll_No!="") 
					{
						?>
						<tr>
						<td style="text-align:center;"><? echo $count++; ?></td>
						<td style="text-align:left;"><? echo $StudName; ?></td>
						<td style="text-align:center;"><? echo $PRN_No; ?></td>
						<input type="hidden" name="HidPrNo[]" value="<? echo $PRN_No; ?>">
						<input type="hidden" name="HidBlockId[]" value="<? echo $value; ?>">
						<td style="text-align:center;"><? echo $Roll_No; ?></td>
						<input type="hidden" name="HidRollNo[]" value="<? echo $Roll_No; ?>">
						<td style="text-align:center;"><span style="color:<? echo $color; ?> "><? echo $AssignStatus; ?></span></td>
						</tr>
						<?
					}
					?> 
				</tbody>
				<?
				$CapacityCounter++;
			}
			?> </table><pagebreak> <?
		}

	?>
</body>
</html>
<?
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);
$mpdf->Output(); 
exit;
?>