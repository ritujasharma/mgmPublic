<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',15,15,50,25,15,10);
$mpdf->SetDisplayMode('fullpage');
//$mpdf->setFooter("||Print Date: $TimeStamp");


$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']!="")
{
    $sel_center=$CgId;  
}
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
//$CenterName=get_val("select CgName from Colleges where CgId='$sel_center' limit 1","CgName");
$CollegeSql="select CfPinCod,DsName,CfAdd1,CfAdd2,CgName,TnCode,TnName from Colleges where CgId='$sel_center'";
$ResCollege=fexecute($CollegeSql);
$CollData=farray_fetch($ResCollege);
extract($CollData);
$CenterName=$CgName;
$SubjectName="";
if($sel_subject!="")
{
    $EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
}

$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center" colspan=""><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3>
    '.UNIVERSITY_ADDRESS.'<br>
    </td>
</tr>
<tr>
    <td colspan="2" align="center" ><h4>Date Wise Center Wise Paper Report For '.$ExmName.' '.$SnName.' </h4>
    </td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);
$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
        
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

?>
<html>
<head>
<style type="text/css">
table thead tr {
        background-color:#d8d6d4;
    }
    table thead tr th {
        font-size:10px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody tr td {
   		font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
	

</style>
</head>
<body>
<?
if ($_SESSION['CgId']!='') 
{
	$sel_center=$CgId;
}

$query="select a.EmId,a.No_of_students,a.CenterId,b.EmId,b.EsId,b.ExmDate from CtAssign_student_th  as a join CtExmTimeMaster as b  where b.ExmId='$ExmId' and b.SnNo='$sel_session' and b.EntryFlag='E' and a.CoId='$sel_course' and a.ExmId='$ExmId' and a.SnNo='$sel_session' and a.EntryStat='1' and b.ExmDate BETWEEN '$FromDate' AND '$ToDate' and a.EmId=b.EmId";
$Resquery=fexecute($query);
?>	 
<table border="1"  style="margin-bottom:0px;width: 100%;border-collapse: collapse;">
	<thead>
		<tr style="color: Black;font-family:arial;">
			<th width="10%" style="text-align:center;">Sr.No</th>
			<th width="" style="text-align:left;">Center Name</th>
			<th width="" style="text-align:center;">Venue Code</th>
			<th width="" style="text-align:left;">Venue Name</th>
			<th width="" style="text-align:left;">Course</th>
			<th width="" style="text-align:left;">Paper Date </th>
			<th width="" style="text-align:left;">Paper Code </th>
			<th width="" style="text-align:left;">Paper Name </th>
			<th width="" style="text-align:center;">Student Count </th>
		</tr>
	</thead>
	<? $count=0;
	while ($dataq=farray_fetch($Resquery)) 
	{
		extract($dataq);
		$CourseName=get_val("select CoName from Courses where CfCoId='$sel_course' and CoStat='1'","CoName");
		$SubSql="select EsName,EsCode from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsId='$EsId'";
		$SubRes=fexecute($SubSql);
		$SubData=farray_fetch($SubRes);
		$EsName=$SubData['EsName'];
		$EsCode=$SubData['EsCode'];
		$StuCount=get_val("select count(EfAprEsId) as cnt from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCent='$CenterId' and EfAprEsId like '%|$EsId|%' and EfPayStat='E'","cnt");
		$GetCenterName=get_val("select CgName from Colleges where CgId='$CenterId' and EntryStat='1' limit 1","CgName");
		$CgCode=get_val("select CgCode from Colleges where CgId='$CenterId' and EntryStat='1' limit 1","CgCode");
		$CfDsId=get_val("select CfDsId from Colleges where CgId='$CenterId' and EntryStat='1' limit 1","CfDsId");
		$DsName=get_val("select DsName from Districts where CfDsId='$CfDsId' and EntryStat='E' limit 1","DsName");
	?>
	<tbody>
		<tr>
			<td style="text-align:center;"><? echo ++$count; ?></td>
			<td style="text-align:left;"><? echo $DsName; ?></td>
			<td style="text-align:center;"><? echo $CgCode; ?></td>
			<td style="text-align:left;"><? echo $GetCenterName; ?></td>
			<td style="text-align:left;"><? echo $CourseName; ?></td>
			<td style="text-align:center;"><? echo date("d/m/Y", strtotime($ExmDate));?></td>
			<td style="text-align:left;"><? echo $EsCode; ?></td>
			<td style="text-align:left;"><? echo $EsName; ?></td>
			<td style="text-align:center;"><? echo $StuCount; ?></td>
		</tr>
	</tbody>
<? }?>
</table>
</body>
</html>
<?

$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
/*$blankpage = $mpdf->page + 1;
$mpdf->DeletePages($blankpage);*/
$mpdf->Output();
?>
