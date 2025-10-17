<?php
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
<table id="myTable" class="table table-hover abc" style="margin-top:-19px;">
    <thead>
    <tr>
        <th style="text-align:center">No.</th>
        <th style="text-align:left">College Name</th>
        <th style="text-align:left">Course Name</th>
        <th style="text-align:left">Branch</th>
        <th style="text-align:left">Exam</th>
        <th style="text-align:center">student count</th>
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
