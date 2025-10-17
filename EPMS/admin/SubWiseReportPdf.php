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
    <td align="center" colspan="3"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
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
$SubjectName="select EsId,EsName,EsCode from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsStrId='$sel_branch' and EsParent='0' and EsThPr='S' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')";
$SqlExamSub1="select EsId, EsPSubId, EsType from ExamSub where EsEmId='$EmId' and CfIsExam='1' and EntryStat='1' and EsPSubId IN (select EsId from ExamSub where EsType='S' and EsEmId='$EmId' and EntryStat='1')";
$ResSubj=fexecute($SqlExamSub1);unset($ArrEsName);unset($ArrEsCode);unset($EsPSubId);
while($SubData=farray_fetch($ResSubj))
{
	extract($SubData);
	$EsPSubName="";
    if($EsType=='S' and $EsPSubId==0)
    {
        $EsPSubId=$EsId;
    }
    elseif($EsType!='S')
    {
        //$EsPSubName=get_val("select EsName from ExamSub where EsId='$EsPSubId' limit 1","EsName");
        //$EsPSubName=$EsPSubName." - ";
    }
	$ArrEsId[]=$EsId;
	$ArrChildEsId[]=$ChildEsId=GetChildEsId($EsId);
    $CaptionArray=GetHeaderName($ChildEsId,'0','1');
    $ArrEsName[]=$EsPSubName."".implode(" - ",$CaptionArray);
	$ArrPSubEsId[]=$EsPSubId;
}

$SqlCtExmTimeMaster="select ExmDate,ExmFrmTime,ExmToTime from CtExmTimeMaster where ExmId='$ExmId' and EmId='$EmId' and SnNo='$m_sel_session' order by EsId ASC "; // and EsId in ( '" . implode($Extra1, "', '") . "' )
$ResCtExmTimeMaster=fexecute($SqlCtExmTimeMaster);unset($ArrExmDate);unset($ArrExmFrmTime);unset($ArrExmToTime);
while($DateTimeData=farray_fetch($ResCtExmTimeMaster))
{
	extract($DateTimeData);

	$ArrExmDate[]=$ExmDate;
	$ArrExmFrmTime[]=$ExmFrmTime;
	$ArrExmToTime[]=$ExmToTime;
}
?>
<div class="container-fluid abc">
	<div class="col-md-12">
		<div class="row">			
			<table  id="myTable" class="table table-hover" style="margin-bottom:0px;width: 100%;">
				<tr>
					<td colspan="3"><b><? echo $EmName."  ".$ExmName." <br>"." (DAILY - PASTING) SUBJECTWISE VENUEWISE FOR ".$CoName; ?></b>
					</td>
				</tr>

				<thead>
				<?
					$count=0;
					foreach ($ArrCenterId as $key => $value) 
					{
						$CenterName=get_val("select concat(CgCode,' ',CgName) as CollegeName from Colleges where CgId='$value' limit 1","CollegeName");
				?>
				<tr>
					<th colspan="" align="left"> From &nbsp;&nbsp;&nbsp;&nbsp; To </th>
					
					<th colspan="2"> Total Count </th>
					<!-- <th style="text-align: left;" colspan="2">Venue</th> -->
				</tr>
				</thead>
					
				<tr>
					<td colspan="3"><b>Center  : </b><? echo $CenterName; ?></td>
				</tr>
				<tbody>
					<?
					
						$count++;
						$ExamSub="select RgNo from CtAdmsnForm where EmId='$EmId' and CgId='$ArrCgId[$key]' and PassFailStat='0' and SnSrNo<='$GetSnSrNo'";
						$ResExamSub=fexecute($ExamSub);unset($ArrId);
						while ($DataExamSub=farray_fetch($ResExamSub)) 
						{
							$ArrId[]=$DataExamSub['RgNo'];
						}
						$tot=$ArrNoOfStudent[$key];
					?>
					
					<?
						foreach ($ArrPSubEsId as $Eskey => $SingleEsId) 
						{
							$EfRgIdUp="select EfRollNo from  ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfRgId in ( '" . implode($ArrId, "', '") . "' ) and EfCent='$value' and EfAprEsId like '%|$SingleEsId|%' and EfPayStat='E' order by EfRollNo ASC";//and EfAprEsId like '%|$sel_subject|%' and EfPayStat='E'	
						
							$ResUp=fexecute($EfRgIdUp);unset($ArrEfRollNo);
							$TotalCount=fnum_rows($ResUp);
							while($DataRoll=farray_fetch($ResUp))
							{
								extract($DataRoll);
								$ArrEfRollNo[]=$EfRollNo;
							}
						$GetSubCode=get_val("select EsCode from ExamSub where EsId='$SingleEsId'  limit 1","EsCode");
					?>
					<tr>
						<td>Subject : &nbsp;&nbsp;&nbsp;&nbsp;<? echo $ArrEsName[$Eskey]; ?></td>
						<td colspan="2">PAPER_CODE : &nbsp;&nbsp;&nbsp;&nbsp;<? echo $GetSubCode; ?> </td>
					</tr>
					<? 
						
					?>
					<tr>
						<td>Date : <?
							if ($ArrExmDate[$Eskey]!='') 
							{
								echo date("d/m/Y", strtotime($ArrExmDate[$Eskey]));
							}else{echo "";}
							 ?></td>
						<td colspan="2">Time : <?
							if ($ArrExmFrmTime[$Eskey]!='' and $ArrExmToTime[$Eskey]!='') 
							{
							 	echo $ArrExmFrmTime[$Eskey]." To ".$ArrExmToTime[$Eskey];
							}else{echo "";}
							?>	
						</td>
					</tr>
					<tr>
						<td><? echo $ArrEfRollNo[0]."- &nbsp;&nbsp;&nbsp;&nbsp;".end($ArrEfRollNo); ?> </td>
						
						<td colspan="2" align="left"><? echo $TotalCount; ?> </td>
					</tr>	
				<?	}
				}if($count==0){?>
					<tr>
						<td colspan="3" style="color: red;text-align: center;"><p>No Record Found..!</p></td>
					</tr>
					<? }?>		
				</tbody>
			</table>
		</div>
	</div>
</div>
	

</body>
</html>


<?
// die();
$html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
/*$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);*/
$mpdf->Output(); 
exit;
?>