<style type="text/css">
    table thead tr {
		background-color:#d8d6d4;
	}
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
<?php
$SqlFfd="select CdId, CdDesc from codes where CdType='FFD' order by CdSeq";
$ResFfd=fexecute($SqlFfd);
while($DataFfd=farray_fetch($ResFfd))
{
    extract($DataFfd);
    $ArrayCdDesc[]=$CdDesc;
    $ArrayCdId[]=$CdId;
    ?>
    <input type="hidden" name="HidArrayOfCdId[]" id="HidArrayOfCdId[]" value="<? echo $CdId; ?>">
    <?php
}
if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
{
    $Cond=" where CfFcId='$sel_faculty' $condition";
}
elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
{
    $FacultyArray=array_filter(explode("|",$sel_faculty));
    $Cond=" where CfFcId IN ( '" . implode($FacultyArray, "', '") . "' ) $condition";
}

$sql_course="select CfCoId, CoName from " . TABLE_COURSES . "  $Cond and CfLevelId='$CourseLevel' and EntryStat='1' ORDER BY CoName REGEXP '^[A-Za-z]+$' ,CAST(CoName as SIGNED INTEGER) ,CAST(REPLACE(CoName,'-','')AS SIGNED INTEGER) ,CoName";
$ResCourse=fexecute($sql_course);
$TotalRows = fnum_rows($ResCourse);
if ($TotalRows == 0) { ?><script>$("#BtnSave").prop('disabled',true);</script><?php exit; }
else { ?><script>$("#BtnSave").prop('disabled',false);</script><?php }
unset($ArrCoWiseBrId);unset($ArrCoWiseBrName);unset($ArrCoWiseEmId);unset($ArrCoWiseEmName);
while($GetCourse=farray_fetch($ResCourse))
{
    extract($GetCourse);
    $ArrCfCoId[]=$CfCoId;
    $ArrCfCoName[$CfCoId]=$CoName;
}
$SqlBranch="select CfCoId, CfBrId, branch_name, pattern_name from branch where CfCoId IN ( '" . implode($ArrCfCoId, "', '") . "' ) and EntryStat='1'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    $ArrayOfBrId[]=$CfBrId;
    $ArrayOfBrName[$CfBrId]=$branch_name." - ".$pattern_name;
}

$SqlExams="select CfCoId, CfBrId, EmId, EmName, EmSrNo from Exams where CfBrId IN ( '" . implode($ArrayOfBrId, "', '") . "' ) and CfCoId IN ( '" . implode($ArrCfCoId, "', '") . "' ) $condi and EntryStat='1' order by CfBrId,CfCoId";
$ResExams=fexecute($SqlExams);
while($GetExams=farray_fetch($ResExams))
{
    extract($GetExams);
    // if($EmSrNo % 2==0 )
    if(($EmSrNo % 2==0  && $SnCalendar=="42") || ($SnCalendar!="42"))
    {
        $ArrayOfEmId[]=$EmId;
        $ArrExamDetail[$CfCoId][$EmId] = $EmName;
        $ArrOfEmIdBrName[$EmId] = $ArrayOfBrName[$CfBrId];
        $ArrOfEmIdCourseName[] = $ArrCfCoName[$CfCoId];
        ?>
        <input type="hidden" name="HidArrayOfEmId[]" id="HidArrayOfEmId[]" value="<? echo $EmId; ?>"> 
        <?php
    }
}
?>

<div class="row">
    <div class="col-md-12">
        <?php 
        foreach ($ArrExamDetail as $IndexCoId => $ArrOfEmIds)
        {
            ?>
            <h4>Course : <?echo $ArrCfCoName[$IndexCoId];?></h4>
            <table id="myTable" class="table table-hover">
                <thead>
                    <tr>
                        <th widht="20%" rowspan='2' class="text-center text-middle">Branch -  Pattern</th>
                        <th width="20%" rowspan='2' class="text-center text-middle">Exam</th>
                        <?php 
                        foreach($ArrayCdDesc as $SingleCdDesc)
                        {
                            ?>
                            <th width="20%" colspan='2' width="10%" class="text-center text-middle">
                                <?php echo $SingleCdDesc; ?>
                            </th>
                            <?php 
                        } 
                        ?>
                        <tr>
                            <th class="text-center text-middle">Start Date</th>
                            <th class="text-center text-middle">End Date</th>
                            <th class="text-center text-middle">Start Date</th>
                            <th class="text-center text-middle">End Date</th>
                            <th class="text-center text-middle">Start Date</th>
                            <th class="text-center text-middle">End Date</th>
                        </tr>
                    </tr>
                </thead>
                <tbody>
                <?php 
                foreach ($ArrOfEmIds as $IndexEmId => $ExamName)
                {
                    ?>
                    <tr>
                        <td class="text-middle"><?php echo $ArrOfEmIdBrName[$IndexEmId]; ?></td>
                        <td class="text-middle"><?php echo $ExamName; ?></td>
                        <?php
                        foreach($ArrayCdId as $CdId)
                        {    
                            ?>
                            <td class="text-center text-middle">
                                <input type='Date' name="<? echo "SD_".$IndexEmId."_".$CdId; ?>" id="<? echo "SD_".$IndexEmId."_".$CdId; ?>" value="<? echo $GetStartDate;?>" class="Cts Cls<?echo $IndexEmId;?>">
                            </td>
                            <td class="text-center text-middle">
                                <input type='Date' name="<? echo "ED_".$IndexEmId."_".$CdId; ?>" id="<? echo "ED_".$IndexEmId."_".$CdId; ?>" value="<? echo $GetEndDate;?>" class="Cts Cls<?echo $IndexEmId;?>" >
                            </td>
                            <?php 
                        } ?>
                    </tr>
                    <?php
                }
                ?>
                </tbody>
            </table>
            <?php
        } // course foreach end
        ?>
    </div>
</div>
<?php
foreach ($ArrayCdId as $Index => $SingCgId) 
{
    $SqlSnCalMast = "SELECT EmId,StartDate,EndDate FROM CtSessionCalendar WHERE SnNo = '$sel_session' AND ExmId = '$ExmId' AND SnCalType='$SnCalendar' AND SnDtType = '$SingCgId' AND EntryStat = 1";
    $ResSnCalMast=fexecute($SqlSnCalMast);
    while($GetSnCalMast=farray_fetch($ResSnCalMast))
    {
        extract($GetSnCalMast);
        $ArrSnCalSD['SD_'.$EmId.'_'.$SingCgId] = $StartDate;
        $ArrSnCalED['ED_'.$EmId.'_'.$SingCgId] = $EndDate;
    }
}
foreach ($ArrSnCalSD as $IndexCombo => $SingleStartDate) 
{
    ?>
    <script>$("#<?php echo $IndexCombo; ?>").val("<?php echo $SingleStartDate; ?>");</script>
    <?php
}
foreach ($ArrSnCalED as $IndexCombo => $SingleEndDate) 
{
    ?>
    <script>$("#<?php echo $IndexCombo; ?>").val("<?php echo $SingleEndDate; ?>");</script>
    <?php
}
?>