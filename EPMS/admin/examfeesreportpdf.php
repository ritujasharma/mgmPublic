<?
ob_start();
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$GetSnYear = GetSnName($sel_session);
$Faculty = GetMasterName('Faculty',$sel_faculty);
$Examination = GetExmName($ExmId);

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4','','',5,5,50,20,10,10);
$mpdf->SetDisplayMode('fullpage');
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
		<tr>
			<td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
			<td align="center" colspan="2"><h3 style="margin-bottom: 15px;">'.UNIVERSITY_NAME_HALLTICKET.'</h3>
			<h3>Exam Fees Count Report</h3>
			</td>
		</tr>
		<tr>
			<td><b>Academic Year: </b>'.$GetSnYear.'</td>
			<td><b>Examination: </b>'.$Examination.'</td>
			<td><b>Faculty: </b>'.$Faculty.'</td>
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
// For college login
if ($_SESSION['CgId'] != '') { $Condi = " and CfCgId = '".$_SESSION['CgId']."'"; }
$SqlCourseMaster="select CfCoId, CoName from Courses where CfFcId='$sel_faculty' and EntryStat='1'";
$ResCourseMaster=fexecute($SqlCourseMaster);
while($GetCourseMaster=farray_fetch($ResCourseMaster))
{
    extract($GetCourseMaster);
    $ArrOfCfCoId[]=$CfCoId;
    $ArrOfCoName[]=$CoName;
    $ArrOfCoIdCoName[$CfCoId]=$CoName;
}
$SqlBranchMaster="select CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1'";
$ResBranchMaster=fexecute($SqlBranchMaster);
while($GetBranchMaster=farray_fetch($ResBranchMaster))
{
    extract($GetBranchMaster);
    $ArrOfBrId[]=$CfBrId;
    $ArrOfBrName[]=$branch_name;
    $ArrOfBrIdBrName[$CfBrId]=$branch_name;
}
$SqlExamMaster="select EmId, EmName, CfBrId, CfCoId from Exams where CfBrId IN ( '" . implode($ArrOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrOfCfCoId, "', '") . "' ) and EntryStat='1'";
//  order by CfCoId,CfBrId,EmId
$ResExamMaster=fexecute($SqlExamMaster);
while($GetExamMaster=farray_fetch($ResExamMaster))
{
    extract($GetExamMaster);
    $ArrOfExamId[]=$EmId;
    $ArrOfEmName[$EmId]=$EmName;
    $ArrOfEmIdEmName[$EmId]=$EmName;
    $ArrOfEmIdBrName[$EmId]=$ArrOfBrIdBrName[$CfBrId];
    $ArrOfEmIdCoName[$EmId]=$ArrOfCoIdCoName[$CfCoId];

   $SqlCollegeMaster="select CfCgId from cocolleges where EntryStat='1' and SnNo='$sel_session' and CfCoId='$CfCoId' and CfBrId='$CfBrId' $Condi";
	$ResCollegeMaster=fexecute($SqlCollegeMaster);
	while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
	{
	    extract($GetCollegeMaster);
	    $ArrOfCgId[$CfCgId]=$CfCgId;
	    $ArrOfCoAssignClg[$CfCoId.'|'.$CfBrId.'|'.$EmId.'|'.$CfCgId]=$CfCgId;
	}
}
$SqlCollegeMaster="select CgId,CgCode, CgName from Colleges where EntryStat='1' AND CgId IN ( '" . implode($ArrOfCgId, "', '") . "' )";
$ResCollegeMaster=fexecute($SqlCollegeMaster);
while($GetCollegeMaster=farray_fetch($ResCollegeMaster))
{
    extract($GetCollegeMaster);
    $ArrOfCgIdCgName[$CgId]=$CgCode." - ".$CgName;
}
?>
<style>
	table thead th {
		font-size:12px;
		padding:5px !important;
	}
	table tbody td {
		font-size:12px;
		padding:3px !important;
	}
</style>
<table border="1" style="border-collapse: collapse;">
    <thead>
    <tr>
        <th style="text-align:center">No.</th>
        <th style="text-align:left">College Name</th>
        <th style="text-align:left">Course Name</th>
        <th style="text-align:left">Branch</th>
        <th style="text-align:left">Exam</th>
        <th style="text-align:center">Fail student count</th>
        <th style="text-align:center">Paid Student count</th>
        <th style="text-align:center">Unpaid student Count</th>
        <th style="text-align:center">Paid Amount</th>
    </tr>
    </thead>
<?php
$Counts=0;    
foreach($ArrOfCoAssignClg as $Combination => $SingleClgId)
{   
	$Data = explode('|', $Combination);
	$SingleCourse = $Data[0];
	$SingleBranch = $Data[1];
	$SingleExamId = $Data[2];
	$SingleCollege = $Data[3];

	if (in_array($SingleExamId, $ArrOfExamId))
	{
	    $CountFeesUnPaid=0;
	    $CountFeesPaid=0;

	    if ($ExmType == 'R') { $condi = "NOT IN"; }elseif ($ExmType == 'X') { $condi = "IN"; }
	    $SqlTotalExamForm ="SELECT COUNT(*) AS EmFormsCount FROM CtStuWrkFlwElgMaster WHERE ExmId=$ExmId AND CgId=$SingleClgId AND EmId=$SingleExamId AND WrkFlwId=3 AND RgNo $condi ( SELECT RgNo FROM CtStuWrkFlwElgMaster WHERE CgId=$SingleClgId AND EmId=$SingleExamId  AND WrkFlwId=3 AND ElgStat=1 AND ExmId < $ExmId AND FormStat = 1)";
	    $ResTotalExamForm=fexecute($SqlTotalExamForm);
	    $GetTotalExamForm=farray_fetch($ResTotalExamForm);extract($GetTotalExamForm);

	    $SqlExamForms="SELECT EfPayStat, EfCgId FROM ExamForms WHERE EfEmId='$SingleExamId' AND ExmId='$ExmId' AND SnNo='$sel_session' AND EfCate='$ExmType' AND EfCgId='$SingleClgId' order by EfCgId";
	    $ResExamForms=fexecute($SqlExamForms);
	   	$TotalExamForms=fnum_rows($ResExamForms);
	    while($GetExamForms=farray_fetch($ResExamForms))
	    {
	        extract($GetExamForms);
	        if($EfPayStat=='S' OR $EfPayStat=='E'){ $CountFeesPaid++; }
	    }
	    $CountFeesUnPaid = $EmFormsCount - $CountFeesPaid;
	    $EmFeesPaid = get_val("SELECT SUM(PaymentAmnt) AS EmFeeTotal FROM PaymentResponse WHERE Module='EF' AND SnNo='$sel_session' AND EmId='$SingleExamId' AND ExmId='$ExmId' AND CgId='$SingleClgId' AND StuCate='$ExmType' AND PaymentStat=1","EmFeeTotal");
	    ?>
	    <tbody>
	        <tr>
	            <td style="text-align:center"><?php echo ++$Counts;?></td>
	            <td style="text-align:left"><?php echo $ArrOfCgIdCgName[$SingleClgId]; ?></td>
	            <td style="text-align:left"><?php echo $ArrOfEmIdCoName[$SingleExamId]; ?></td>
	            <td style="text-align:left"><?php echo $ArrOfEmIdBrName[$SingleExamId]; ?></td>
	            <td style="text-align:left"><?php echo $ArrOfEmName[$SingleExamId]; ?></td>
	            <td style="text-align:center"><?php echo $EmFormsCount; ?></td>
	            <td style="text-align:center"><?php echo $CountFeesPaid; ?></td>
	            <td style="text-align:center"><?php echo $CountFeesUnPaid; ?></td>
	            <td style="text-align:center"><?php echo $EmFeesPaid; ?></td>
	        </tr>
	    </tbody>
	    <?php
	} // college loop
}
?>
</table>

</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>