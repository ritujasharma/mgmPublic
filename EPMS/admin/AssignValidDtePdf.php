<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$StuUniqId=$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,40,10,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
            <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><br><h4>Assign Validity Date</h4></td>
        </tr>
    </tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td style="font-size:12px; border:0px !important; text-align:center; padding-top:15px;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);


$SnNo=$sel_session;
$SnName=GetSnName($sel_session);
$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
$GetEntryLvl=get_val("select CdDesc from codes where cdId='$Entrylvl' and CdType='FEESLVL' limit 1","CdDesc");


?>
<html>
<head>
<style type="text/css">
table thead tr {
	
}
table thead th {
	font-size:12px;
	padding:10px !important;
	
}
table tbody td {
	font-size:12px;
	padding:2px !important;
	padding-left:05px !important;
}
</style>
</head>
<body>
<table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
<tr>
<td><b>Academic Year :</b> <?echo $SnName;?></td>
<td><b>Entry Level :</b> <?echo $GetEntryLvl;?></td>
</tr>
</table>
<table width="100%" style="margin-top:10px; margin-bottom:10px;border-collapse: collapse;" border="1" >
<thead>
    <tr>
        <th>Sr.No.</th>
        <th align="left">Faculty</th>
        <th align="left">Course Level</th>
        <th align="left">Field Name</th>
		<th>Start Date</th>
		<th>End Date</th>
		
    </tr>
</thead>
<tbody>
<?
	$Count=0;
	$PipedCoId= "|".implode("|" , $sel_course)."|";
    $PipedLvl= "|".implode("|" , $sel_level)."|";
	if($Entrylvl=='2')
	{
		$WhereCondi=" and CfCoId like '%$PipedCoId%'";	
	}
	elseif($Entrylvl=='3')
	{
		$WhereCondi=" and CfCoId='0' ";	$sel_faculty=0;
	}
	
	$SqlIcrValidDate="select * from IcrValidDtMaster where SnNo='$sel_session' and CfFcId='$sel_faculty' and EntryLvl='$Entrylvl' and CfLevelId = '$PipedLvl' and EntryStat='1' $WhereCondi";
	$ResIcrValidDate=fexecute($SqlIcrValidDate);
	
	while($GetRes=farray_fetch($ResIcrValidDate))
	{
		extract($GetRes);
		$faculty_name=get_val("select FcDesc from Faculty where CfFacId='$sel_faculty'","FcDesc");
		$ArrCfLevelId=array_filter(explode("|",$CfLevelId));
		$ImploadColvl =implode(", ",$ArrCfLevelId);
		$ArrSize= sizeof($ArrCfLevelId);
		$StartDate=date("d/m/Y", strtotime($StartValidDt));
		$EndDate=date("d/m/Y", strtotime($EndValidDt));
		$GetFieldName=get_val("select name from namespace where type='ValidDte' and id='$FieldId' limit 1","name");
		
		$SqlCoLvl="select LevelName from CtCourseLevel where LevelId IN ($ImploadColvl)";
		$ResCoLvl=fexecute($SqlCoLvl);
		unset($ArrLevelName);
		while($GetResCoLvl=farray_fetch($ResCoLvl))
		{
			extract($GetResCoLvl);
			$ArrLevelName[]=$LevelName;
		}?>
		<tr>
			<td align="center"><?echo ++$Count;?></td>
			<td><?echo $faculty_name;?></td>
			<td>
				<? foreach($ArrLevelName as $SingleLevelName){echo $SingleLevelName; /* if($ArrSize>1){echo "<hr>";}else{} */}?>
			</td>
			<td><?echo $GetFieldName;?></td>
			<td align="center"><?echo $StartDate;?></td>
			<td align="center"><?echo $EndDate;?></td>
		</tr>
		<?
	}

?>
</tbody>
</table>
</body>
</html>
<?
 $html = ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output(); 
exit;
?>