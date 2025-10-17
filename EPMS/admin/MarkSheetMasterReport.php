<?php
ob_start();
$Mode = $_GET['mode'];
if ($Mode == 'pdf') 
{
	require_once("../shared/shared_files.php");
	include('../MPDF/mpdf.php');
	$mpdf=new mPDF('win-1252','A4-L','','',10,10,50,20,5,5);
	$mpdf->SetDisplayMode('fullpage');
	$header='
	<table border="1" width="100%" style="border-collapse: collapse;">
	    <tbody>
	        
			<tr>
				<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
				<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3></td>
			</tr>
			<tr>
				<td colspan="3" align="center"><h3>Mark Sheet Configuration Report</h3></td>
			</tr>
	    </tbody>
	</table>
	';
	$mpdf->SetHTMLHeader($header);

	$footer='
	<table width="100%" style="border:0px !important;">
	    <tr>
			<td width="33.33%" align="left" style="font-size:12px !important; border:0px;"></td>
	        <td width="33.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
			<td width="33.33%" align="right" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
	    </tr>
	</table>
	';
	$mpdf->SetHTMLFooter($footer);
}
elseif ($Mode == 'excel') 
{
	$JqueryInclude='1'; 
	$JqueryInclude='1';
	require_once("../shared/shared_files.php");
	header("Content-type: application/octet-stream");  
	header("Content-Disposition: attachment; filename=MarksheetConfig.xls");  
	header("Pragma: no-cache");  
	header("Expires: 0");
}

date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');

/* ********* Marksheet Orientation Master ********* */
$SqlMarkSheetOrient = "SELECT CdId,CdDesc FROM `codes` WHERE `CdType` = 'ORIEN'";
$ResMarkSheetOrient=fexecute($SqlMarkSheetOrient);
while($GetMarkSheetOrient=farray_fetch($ResMarkSheetOrient))
{
	extract($GetMarkSheetOrient);
	$ArrOrientation[$CdId] = $CdDesc;
}
/* ********* Marksheet Master ********* */
$SqlMarkSheetMaster="SELECT MarkSheetId,MarkSheetName,MarkSheetOrient,MarkSheetRmk,MarkSheetShowValue FROM MarkSheetMaster WHERE MarkSheetStat='1'";
$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
while($GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster))
{
	extract($GetMarkSheetMaster);
	$ArrMarksheetIds[] = $MarkSheetId;
	$JsonArrOfMarkSheetShowValue=json_decode($MarkSheetShowValue);
    $MarksheetType=$JsonArrOfMarkSheetShowValue->MarksheetType;
    if($MarksheetType=='2'){ $MsType="Subject Group Wise Marksheet";}else{ $MsType="General Marksheet";}

	$ArrMarksheetMast[$MarkSheetId] = array("marksheetname"=>$MarkSheetName,"orientation"=>$ArrOrientation[$MarkSheetOrient],"remark"=>$MarkSheetRmk,"type"=>$MsType);
}
/* ********* Marksheet Assigned ********* */
$SqlAssignMarkSheet="SELECT * FROM `AssignMarkSheet` where EntryStat='1' AND MarkSheetId IN ( '" . implode($ArrMarksheetIds, "', '") . "' )";
$ResSqlAssignMarkSheet=fexecute($SqlAssignMarkSheet);
while($GetResAssignMarkSheet=farray_fetch($ResSqlAssignMarkSheet))
{
    extract($GetResAssignMarkSheet);
    $AssignedMarkSheetId[$MarkSheetId][] = array("session"=>$SnNo,"examination"=>$ExmId,"exam"=>$EmId);
    $ArrExamIds[$EmId] = $EmId;
    $ArrExaminationIds[$ExmId] = $ExmId;
    $ArrSessionIds[$SnNo] = $SnNo;
}
/* ********* Exam Master ********* */
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where EmId IN ( '" . implode($ArrExamIds, "', '") . "' ) and EntryStat='1'";
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfEmId[]=$EmId;
    $ArrOfEmIdCourse[]=$CfCoId;
    $ArrExamMast[$EmId] = array("examName"=>$EmName,"branch"=>$CfBrId,"course"=>$CfCoId);
}
/* ********* Branch Master ********* */
$SqlBranchMaster="select CfBrId, branch_code, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfEmIdCourse, "', '") . "' ) and EntryStat='1'";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrMast[$CfBrId] = array("BrName"=>$branch_name,"BrCode"=>$branch_code,"PattName"=>$pattern_name);
}
/* ********* Course Master ********* */
$SqlCourseMaster="select CfCoId, CoName from Courses where CfCoId IN ( '" . implode($ArrOfEmIdCourse, "', '") . "' ) and EntryStat='1' $CourseComboCondition";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $ArrOfCoMast[$CfCoId] = array("CourseName"=>$CoName);
}
/* ********* Examination Master ********* */
foreach ($ArrExaminationIds as $ExmIdIndex => $SingleExmId) 
{
	$ArrExmName[$SingleExmId] = GetExmName($SingleExmId);
}
/* ********* Session Master ********* */
foreach ($ArrSessionIds as $SnIdIndex => $SingleSnId) 
{
	$ArrSnName[$SingleSnId] = GetSnName($SingleSnId);
}
// echo "<pre>"; print_r($ArrMarksheetMast); print_r($AssignedMarkSheetId);
?>

<!DOCTYPE html>
<html>
<head>
	<title></title>
	<style>
	    table thead th {
	        font-size:12px;
	        padding:5px !important;
	    }
	    table tbody td {
	        font-size:12px;
	        padding:4px !important;
	    }
		.text-center{text-align: center;}
		.text-left{ text-align: left; }
	</style>
</head>
<body>
<table  border="1" style="border-collapse: collapse; width: 100%">
    <thead>
        <tr>
            <th class="text-center">Sr. No.</th>
            <th class="text-left">Mark Sheet Name</th>
            <th class="text-left">Mark Sheet Orientation</th>
            <th class="text-left">Mark Sheet Type</th>
            <th class="text-center" colspan="3">Assigned To</th>
        </tr>
        <tr>
        	<th colspan="4"></th>
        	<th>Course</th>
        	<th>Branch</th>
        	<th>Exam</th>
        </tr>
	</thead>
    <tbody>
	  	<?php
	  	$MsCnt = 0;
	  	foreach ($AssignedMarkSheetId as $IndexMsId => $MsAssignedArray) 
	  	{
	  		?>
	  		<tr>
	  			<td class="text-center"><?php echo ++$MsCnt; ?></td>
	  			<td class="text-left"><?php echo $ArrMarksheetMast[$IndexMsId]['marksheetname']; ?></td>
	  			<td class="text-left"><?php echo $ArrMarksheetMast[$IndexMsId]['orientation']; ?></td>
	  			<td class="text-left" colspan="3"><?php echo $ArrMarksheetMast[$IndexMsId]['type']; ?>
	  			</td>
	  		</tr>
	  		<?php
	  		foreach ($MsAssignedArray as $AssignedIndex => $SingleMastVal) 
	  		{
	  			$SingleExamId = $SingleMastVal['exam'];
	  			$SingleCourseId = $ArrExamMast[$SingleExamId]['course'];
	  			$SingleBranchId = $ArrExamMast[$SingleExamId]['branch'];
	  			?>
	  			<tr>
	  				<td colspan="4"></td>
	  				<td><?php echo $ArrOfCoMast[$SingleCourseId]['CourseName']; ?></td>
	  				<td><?php echo $ArrOfBrMast[$SingleBranchId]['BrName']; ?></td>
	  				<td><?php echo $ArrExamMast[$SingleExamId]['examName']; ?></td>
	  			</tr>
	  			<?php
	  		}
	  	}
	  	?>
    </tbody>
</table>
</body>
</html>
<?php
if ($Mode == 'pdf') 
{
	$html=ob_get_contents();
	ob_end_clean();
	$mpdf->WriteHTML($html);
	$mpdf->Output();
}
exit;
?>
<table  border="1" style="border-collapse: collapse; width: 100%">
    <thead>
        <tr>
            <th class="text-center">Sr. No.</th>
            <th class="text-center" colspan="3">Marksheet Assigned To</th>
        </tr>
        <tr>
        	<th></th>
        	<th>Course</th>
        	<th>Branch</th>
        	<th>Exam</th>
        </tr>
	</thead>
    <tbody>
	  	<?php
	  	$MsCnt = 0;
	  	foreach ($AssignedMarkSheetId as $IndexMsId => $MsAssignedArray) 
	  	{
	  		?>
	  		<tr>
	  			<td class="text-center"><?php echo ++$MsCnt; ?></td>
	  			<th class="text-left" colspan="3">
	  				Mark Sheet Name: <?php echo $ArrMarksheetMast[$IndexMsId]['marksheetname']; ?><br>
	  				Mark Sheet Orientation: <?php echo $ArrMarksheetMast[$IndexMsId]['orientation']; ?>
	  				<br>
	  				Mark Sheet Type: <?php echo $ArrMarksheetMast[$IndexMsId]['type']; ?>
	  			</th>
	  		</tr>
	  		<?php
	  		foreach ($MsAssignedArray as $AssignedIndex => $SingleMastVal) 
	  		{
	  			$SingleExamId = $SingleMastVal['exam'];
	  			$SingleCourseId = $ArrExamMast[$SingleExamId]['course'];
	  			$SingleBranchId = $ArrExamMast[$SingleExamId]['branch'];
	  			?>
	  			<tr>
	  				<td></td>
	  				<td><?php echo $ArrOfCoMast[$SingleCourseId]['CourseName']; ?></td>
	  				<td><?php echo $ArrOfBrMast[$SingleBranchId]['BrName']; ?></td>
	  				<td><?php echo $ArrExamMast[$SingleExamId]['examName']; ?></td>
	  			</tr>
	  			<?php
	  		}
	  	}
	  	?>
    </tbody>
</table>
