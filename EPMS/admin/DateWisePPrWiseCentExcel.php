<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$CgId=$_SESSION['CgId'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=DateWisePaperWiseCent.xls");  
header("Pragma: no-cache");  
header("Expires: 0"); 
extract($_POST);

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

?>
<html>
<head>
<style type="text/css">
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
</style>
</head>
<body>
<?
if ($_SESSION['CgId']!='') 
{
	$sel_center=$CgId;
}
echo "<h4>Date Wise Center Wise Paper Report For $ExmName $SnName</h4>";
?>	

<table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
	<thead>
		<tr >
			<th width="7%">Sr. No.</th>
                <th width="10%">Center Name</th>
                <th width="14%">Venue Code</th>
                <th  width="25%" align="center">Venue Name</th>
                <th width="15%" align="center">Course</th>
                <th align="center">Paper Date</th>
                <th align="center">Paper Code </th>
                <th align="left">Paper Name</th>
                <th align="center">Student Count</th>
			
			
		</tr>
	</thead>
	<tbody>
	
	<?
	
$query="select a.EmId,a.No_of_students,a.CenterId,b.EmId,b.EsId,b.ExmDate from CtAssign_student_th  as a join CtExmTimeMaster as b  where b.ExmId='$ExmId' and b.SnNo='$sel_session' and b.EntryFlag='E' and a.CoId='$sel_course' and a.ExmId='$ExmId' and a.SnNo='$sel_session' and a.EntryStat='1' and b.ExmDate BETWEEN '$FromDate' AND '$ToDate' and a.EmId=b.EmId";
$Resquery=fexecute($query);
		$count=0;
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
	
		<tr>
			<td style="text-align:center;"><? echo ++$count; ?></td>
			<td style="text-align:center;"><? echo $DsName; ?></td>
			<td style="text-align:center;"><? echo $CgCode; ?></td>
			<td style="text-align:center;"><? echo $GetCenterName; ?></td>
			<td style="text-align:center;"><? echo $CourseName; ?></td>
			<td style="text-align:center;"><? echo date("d/m/Y", strtotime($ExmDate));?></td>
			<td style="text-align:center;"><? echo $EsCode; ?></td>
			<td style="text-align:left;"><? echo $EsName; ?></td>
			<td style="text-align:center;"><? echo $StuCount; ?></td>
		</tr>
	
<? }?>
</tbody>
</table>
</body>
</html>

