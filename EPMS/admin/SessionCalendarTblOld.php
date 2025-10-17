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
    <?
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
    $ArrCfCoName[]=$CoName;
    $SqlBranch="select CfBrId, branch_name, pattern_name from branch where CfCoId='$CfCoId' and EntryStat='1'";
    $ResBranch=fexecute($SqlBranch);
    unset($ArrayOfBrId);unset($ArrayOfBrName);unset($ArrayOfEmId);unset($ArrayOfEmName);
    while($GetBranch=farray_fetch($ResBranch))
    {
        extract($GetBranch);
        $SqlExams="select EmId, EmName from Exams where CfCoId='$CfCoId' and CfBrId='$CfBrId' and EntryStat='1'";
        $ResExams=fexecute($SqlExams);
        while($GetExams=farray_fetch($ResExams))
        {
            extract($GetExams);
            $ArrayOfBrId[]=$CfBrId;
            $ArrayOfBrName[]=$branch_name." - ".$pattern_name;
            $ArrayOfEmId[]=$EmId;
            $ArrayOfEmName[]=$EmName;
            ?>
            <input type="hidden" name="HidArrayOfEmId[]" id="HidArrayOfEmId[]" value="<? echo $EmId; ?>"> 
            <?
        }
    }
    $ArrCoWiseBrId[]=$ArrayOfBrId;
    $ArrCoWiseBrName[]=$ArrayOfBrName;
    $ArrCoWiseEmId[]=$ArrayOfEmId;
    $ArrCoWiseEmName[]=$ArrayOfEmName;

}
?>
<div id="abc">
    <div class="col-md-12 col-md-offset-0">
        
    <?
    foreach($ArrCfCoId as $Index => $CfCoId)
    {
        $ArrOfEmName=$ArrCoWiseEmName[$Index];
        $ArrOfEmId=$ArrCoWiseEmId[$Index];
        $ArrOfBrId=$ArrCoWiseBrId[$Index];
        $ArrOfBrName=$ArrCoWiseBrName[$Index];
        ?><h4>Course : <?echo $ArrCfCoName[$Index];?></h4>
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th widht="20%" rowspan='2' style="text-align:left;vertical-align:middle;">Branch -  Pattern</th>
                    <th width="20%" rowspan='2' style="text-align:left;vertical-align:middle;">Exam</th>
                    <? foreach($ArrayCdDesc as $SingleCdDesc){?>
                    <th width="20%" colspan='2' width="10%" style="text-align:center"><? echo $SingleCdDesc; ?></th>
                    <? } ?>
                </tr>
                <tr>
                    
                    <th style="text-align:center">Start Date</th>
                    <th style="text-align:center">End Date</th>
                    <th style="text-align:center">Start Date</th>
                    <th style="text-align:center">End Date</th>
                    <th style="text-align:center">Start Date</th>
                    <th style="text-align:center">End Date</th>
                </tr>
            </thead>
            <tbody><?
                $ArrOfEmName=$ArrCoWiseEmName[$Index];
                $ArrOfEmId=$ArrCoWiseEmId[$Index];
                $ArrOfBrId=$ArrCoWiseBrId[$Index];
                $ArrOfBrName=$ArrCoWiseBrName[$Index];
                foreach($ArrOfEmName as $Index1 => $STblEmName)
                {
                    $STblBrName=$ArrOfBrName[$Index1];
                    $STblEmId=$ArrOfEmId[$Index1];?>
                    <tr>
                        <td style="text-align:left"><? echo $STblBrName; ?></td>
                        <td style="text-align:left"><? echo $STblEmName; ?></td>
                        <? 
                        foreach($ArrayCdId as $CdId)
                        {
                            $GetStartDate='';
                            $GetEndDate='';
                            $GetStartDate=get_val("select StartDate from CtSessionCalendar where ExmId='$ExmId' and EmId='$STblEmId' and SnCalType='$SnCalendar' and SnDtType='$CdId' and EntryStat='1' order by Id desc limit 1","StartDate");
                            $GetEndDate=get_val("select EndDate from CtSessionCalendar where ExmId='$ExmId' and EmId='$STblEmId' and SnCalType='$SnCalendar' and SnDtType='$CdId' and EntryStat='1' order by Id desc limit 1","EndDate");    
                        ?>
                            <td style="text-align:center"><input type='Date' name="<? echo "SD_".$STblEmId."_".$CdId; ?>" id="<? echo "SD_".$STblEmId."_".$CdId; ?>" value="<? echo $GetStartDate;?>" class="Cls<?echo $STblEmId;?>"></td>
                            <td style="text-align:center"><input type='Date' name="<? echo "ED_".$STblEmId."_".$CdId; ?>" id="<? echo "ED_".$STblEmId."_".$CdId; ?>" value="<? echo $GetEndDate;?>" class="Cls<?echo $STblEmId;?>" ></td>
                        <? } ?>
                    </tr><?
                }
            ?>

            </tbody>
        </table>   
                <?
    }  ?>
            
    </div>
</div>