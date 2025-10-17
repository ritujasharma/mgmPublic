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
<?
$SqlBranch="select CfBrId, branch_name, pattern_name from branch where CfCoId='$sel_course'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    $SqlExams="select EmId, EmName from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId'";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);
        $ArrayOfBrId[]=$CfBrId;
        $ArrayOfBrName[]=$branch_name."-".$pattern_name;
        $ArrayOfEmId[]=$EmId;
        $ArrayOfEmName[]=$EmName;
        ?>
        <input type="hidden" name="HidArrayOfEmId[]" id="HidArrayOfEmId[]" value="<? echo $EmId; ?>">
        <?
    }
}
?>
<div class="container-fluid" id="abc">
    <div class="row">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">No.</th>
                    <th>Branch - Pattern</th>
                    <th>Exam</th>
                    <th>Conditional Exam</th>
                    <th>Condition</th>
                    <th>Condition Operator</th>
                    <th style="text-align:left">Condition Value</th>
                    <th style="text-align:center">Action</th>
                </tr>
            </thead>
            <tbody>
            <?
            foreach($ArrayOfEmId as $TblIndex => $TblEmId)
            {
                //code to stop delete and save button if eligibility is already executed
                $GetId=get_val("select ElgId from CtStuWrkFlwElgMaster where ExmId='$ExmId' and EmId='$TblEmId' and WrkFlwId='$WrkFlwId' and ElgStat='1' limit 1","ElgId");

                $SqlSchdl="select Id, CondEmId, CondCriteria, CondValue, CondId from CtExmElgMaster where SnNo='$sel_session' and ExmId='$ExmId' and WrkFlwId='$WrkFlwId' and EmId='$TblEmId' and EntryStat='1'";
                $ResSchdl=fexecute($SqlSchdl);
                while($DataSchdl=farray_fetch($ResSchdl))
                {
                    $CondEmIdS=$DataSchdl['CondEmId'];
                    $ArrOfCondEmId=array_filter(explode("|",$CondEmIdS));
                    $CondCriteriaS=$DataSchdl['CondCriteria'];
                    $CondValueS=$DataSchdl['CondValue'];
                    $CondId=$DataSchdl['CondId'];
                    $Id=$DataSchdl['Id'];

                    unset($ArrOfCondValue);
                    unset($ArrOfCondCodes);
                    unset($ArrOfCondDescr);

                    if($CondId=='13')
                    {
                        $ArrOfCondValueCode13=explode("*",$CondValueS);
                        $ArrOfCondCodes=array_filter(explode("|",$ArrOfCondValueCode13[0]));
                        $ArrOfCondValue=array_filter(explode("|",$ArrOfCondValueCode13[1]));
                        $ArrOfCondDescr=array_filter(explode("|",$ArrOfCondValueCode13[2]));
                    }
                    
                    $ConditionName=get_val("select CondName from CtExmWrkFlwCond where CondId='$CondId' limit 1","CondName");
                    $ConditionDesc=get_val("select CdDesc from codes where CdId='$CondCriteriaS' and CdType='OPRTR' limit 1","CdDesc");
                    ?>
                    <tr>
                        <td style="text-align:center"><? echo ++$Counters; ?></td>
                        <td><? echo $ArrayOfBrName[$TblIndex]; ?></td>
                        <td><? echo $ArrayOfEmName[$TblIndex]; ?></td>
                        <td><? foreach($ArrOfCondEmId as $SingleCondEmId){echo GetMasterName('Exams',$SingleCondEmId); echo "<br>";} ?></td>
                        <td><? echo $ConditionName; ?></td>
                        <td><? echo $ConditionDesc; ?></td>
                        <td style="text-align:left">
                        <? 
                        if($CondId!='13')
                        {
                            echo $CondValueS; 
                        }
                        elseif($CondId=='13')
                        {
                            foreach($ArrOfCondCodes as $Index12 => $SingleCondCodes)
                            {   
                                $SingleCondValue=$ArrOfCondValue[$Index12];
                                if($ArrOfCondValue[$Index12]==''){ $SingleCondValue=0; }
                                echo "ATKT In Head ".$ArrOfCondDescr[$Index12]." Should Be ".$ConditionDesc." ".$SingleCondValue."<br>";
                            }
                        }
                        ?></td>
                        <td style="text-align:center">
                            <?php //if($GetId=='')
							{ ?>
                            <a href="#" onclick='ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#ShowList","",".body_overlay","DeleteRule",<? echo $Id; ?>);'><i class="fa fa-trash-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
                            <?php } ?>
                        </td>
                    </tr>
                    <?
                }
            }
            ?>
            </tbody>
        </table>
    </div>
</div>