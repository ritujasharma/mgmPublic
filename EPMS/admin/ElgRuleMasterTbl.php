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
$SqlBranch="select CfBrId, branch_name, pattern_name from branch where CfCoId='$sel_course' and EntryStat='1'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    if($CondId=='11' or $CondId=='13' or $CondId=='14')
    {
        $CustomCond=" and EmSrNo!='1'";
    }

    $SqlExams="select EmId, EmName from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId' $CustomCond and EntryStat='1'";
    $ResExams=fexecute($SqlExams);
    while($GetExams=farray_fetch($ResExams))
    {
        extract($GetExams);

        //code to stop delete and save button if eligibility is already executed
        $GetId=get_val("select ElgId from CtStuWrkFlwElgMaster where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='$WrkFlwId' and RgNo!='' and ElgStat='1' limit 1","ElgId");
        if($GetId=='')
        {
            $ArrayOfBrId[]=$CfBrId;
            $ArrayOfBrName[]=$branch_name."-".$pattern_name;
            $ArrayOfEmId[]=$EmId;
            $ArrayOfEmName[]=$EmName;
            ?>
            <input type="hidden" name="HidArrayOfEmId[]"
             id="HidArrayOfEmId[]" value="<? echo $EmId; ?>">
            <?
        }
    }
}
?>
<div class="container-fluid" id="abc">
    <div class="row">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="5%" style="text-align:center">No.</th>
                    <th width="20%">Branch - Pattern</th>
                    <th width="20%">Exam</th>
                    <th width="20%" style="text-align:left">Conditional Exam</th>
                    <th width="15%" style="text-align:center">Condition Operator</th>
                    <th width="20%" style="text-align:left">Condition Value / Failed Subject Count</th>
                </tr>
            </thead>
            <tbody>
            <?
            foreach($ArrayOfEmId as $TblIndex => $TblEmId)
            { 
                $CfBrId=$ArrayOfBrId[$TblIndex];
                $DeleteId=$TblEmId;
                ?>
                <tr>
                    <td style="text-align:center"><? echo ++$TblCount; ?></td>
                    <td><? echo $ArrayOfBrName[$TblIndex]; ?></td>
                    <td><? echo $ArrayOfEmName[$TblIndex]; ?></td>
                    <td style="text-align:left">
                    <? 
                        $CondEmSrNo=GetEmSrNo($TblEmId);
                        if($CondId=='11' OR $CondId=='14')
                        {
                            $sql_sem="select EmName as CondEmName, EmId as CondEmId from " . TABLE_EXAMS . " where CfCoId='$m_sel_course' and CfBrId='$CfBrId'  and EmSrNo <'$CondEmSrNo' and EntryStat=1";
                            $res_sem=fexecute($sql_sem);
                            while($get_sem=farray_fetch($res_sem))
                            {
                                extract($get_sem);
                                ?><input type='checkbox' name='CondEmId_<? echo $TblEmId; ?>[]' id='CondEmId_<? echo $TblEmId; ?>[]' value='<? echo $CondEmId; ?>'><? echo $CondEmName."<br>";
                            }
                        }
                        elseif($CondId=='13')
                        {
                            $sql_sem="select EmName as CondEmName, EmId as CondEmId from " . TABLE_EXAMS . " where CfCoId='$m_sel_course' and CfBrId='$CfBrId'  and EmSrNo <'$CondEmSrNo' and EntryStat=1";
                            $res_sem=fexecute($sql_sem);
                            while($get_sem=farray_fetch($res_sem))
                            {
                                extract($get_sem);
                                ?><input type='checkbox' name='CondEmId_<? echo $TblEmId; ?>[]' id='CondEmId_<? echo $TblEmId; ?>[]' value='<? echo $CondEmId; ?>' onclick='ajax_combo3("ElgRuleMasterSave.php","#ElgRuleMaster","#TdCondValue_<? echo $TblEmId;?>","",".body_overlay","HeadLevelAtKt",<? echo $TblEmId."22.22".$CondEmId; ?>);'><? echo $CondEmName."<br>";
                            }
                        }
                        elseif($CondId!='11')
                        {   
                            $CondEmId="CondEmId_".$TblEmId;
                            $sql_sem="select EmName, EmId from " . TABLE_EXAMS . " where CfCoId='$m_sel_course' and CfBrId='$CfBrId'  and EmSrNo <='$CondEmSrNo' and EntryStat=1";
                            sel_property($CondEmId,$sql_sem,"EmId","EmName",$$CondEmId,$refresh,$required,'300',$m_bootstrap_css,$disabled,$onclick);
                        }
                        
                    ?>
                    </td>
                    <td style="text-align:center">
                    <?
                        if($CondId=='11' or $CondId=='13' or $CondId=='3')
                        {
                            $CustomCond2=" and CdId IN ('1','2')";
                        }
                        elseif ($CondId=='14') 
                        {
                            $CustomCond2=" and CdId IN ('3','4')";
                        }
                        else 
                        {
                            $CustomCond2=" and CdId IN ('6')";
                        }
                        $CondCriteria="CondCrit_".$TblEmId;
                        sel_property($CondCriteria,"select CdId, CdDesc from codes where CdType='OPRTR' $CustomCond2","CdId","CdDesc",$$CondCriteria,$refresh,$required,$size,$m_bootstrap_css,$disabled,$onclick);
                    ?>
                    </td>
                    <td style="text-align:left" id="TdCondValue_<? echo $TblEmId;?>">
                    <?php
                        if($CondId!='13')
                        {
                            $CondValue="CondVal_".$TblEmId;
                            ?>
                            <input type="number" name="<? echo $CondValue; ?>" id="<? echo $CondValue; ?>">
                            <?
                        }
                        elseif($CondId=='13')
                        {

                        }
                    ?>
                    </td>
                </tr>
                <?
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
<?
$GetCondType=get_val("select CondType from `CtExmWrkFlwCond` where CondId='$CondId' and CondStat='1' limit 1","CondType");
foreach($ArrayOfEmId as $TblIndex => $TblEmId)
{
    $HtmlCondCriteria="CondCrit_".$TblEmId;
    $HtmlCondValue="CondVal_".$TblEmId;
    $HtmlCondEmId="CondEmId_".$TblEmId;

    if($GetCondType!='1')
    {
        $CondCriteriaS='6';
        $CondValueS='0';
    }
    elseif($GetCondType=='1')
    {
        $CondCriteriaS='1';
        $CondValueS='0';
    }
    ?>
    <script>$("#<? echo $HtmlCondEmId;?>").val("<? echo $CondEmIdS; ?>");</script>
    <script>$("#<? echo $HtmlCondCriteria;?>").val("<? echo $CondCriteriaS; ?>");</script>
    <script>$("#<? echo $HtmlCondValue;?>").val("<? echo $CondValueS; ?>");</script>
<? 
}
?>