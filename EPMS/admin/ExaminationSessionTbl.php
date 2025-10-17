<?

$ExmType=array_filter(explode('|',get_val("SELECT ExmType FROM `CtDefExam` WHERE ExmId='$ExmId' limit 1","ExmType")));

$SqlStudType="SELECT CdId, CdDesc from codes where CdType='StudType'";
$ResStudType=fexecute($SqlStudType);
while($GetStudType=farray_fetch($ResStudType))
{
    extract($GetStudType);
    $StudTypeDscArr[]=$CdDesc;
    $StudTypeIdsArr[]=$CdId;
}

$SqlBranch="SELECT CfBrId, branch_name, pattern_name from branch where CfCoId='$sel_course' and EntryStat='1'";
$ResBranch=fexecute($SqlBranch);
while($GetBranch=farray_fetch($ResBranch))
{
    extract($GetBranch);
    $SqlExams="SELECT EmId, EmName,EmConfig from Exams where CfCoId='$sel_course' and CfBrId='$CfBrId' and EntryStat='1' ";
    if(in_array('RM',$ExmType))
    {
      
        $ExamCondition='%"IsRemedial":"1"%';
        $SqlExams=$SqlExams." and EmConfig like '$ExamCondition'";
    }
   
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
        $ExmSrNo=GetExmSrNo($ExmId);
        $OrdinanceConfiguration[$EmId]=OrdinanceMaster($ExmId,$ExmSrNo,$sel_faculty,$sel_course,$CfBrId,$EmId);
    }
}
?>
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
<div class="container-fluid" id="abc">
    <div class="row">
    <table class="table responsive">
        <thead>
            <tr>
                <th style="text-align:center">Sr No.</th>
                <th style="text-align:center">Action</th>
                <th>Branch - Pattern</th>
                <th>Exam</th>
                <th style="text-align:center">Additional Info</th>
                <th style="text-align:center">Ordinance / Grace</th>
                <th style="text-align:center">Pending Activity</th>
                <th>WorkFlow Stage</th><? 
                if($WrkFlwId=='7'){?>
                <th style='text-align:center'>Result Declared</th><?
                }
                elseif($WrkFlwId=='1')
                {?>
                    <th style='text-align:center'>Examination Held In</th><?
                }elseif($WrkFlwId=='10')
                {?>
                    <th style='text-align:center'> Revaluation Result Declared</th><?
                }
                ?>
            </tr>
        </thead>
        <tbody>
                <?
                foreach($ArrayOfEmId as $Index1 => $SingleEmId)
                {
                    unset($ShStatus);
                    $SqlSchdl="SELECT ShId, ShStatus from Schedules where ShExmId='$ExmId' and ShEmId='$SingleEmId'";
                    $ResSchdl=fexecute($SqlSchdl);
                    $GetSchdl=farray_fetch($ResSchdl);
                    extract($GetSchdl);
                    $SchdlName=GetSchdlName($ShStatus);

                    if($ShStatus!='' or $WrkFlwId==1)
                    {
                        if ($WrkFlwId=='7') 
                        {
                            $DeclareDt=get_val("SELECT DeclDate  from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$SingleEmId' and WrkFlwId='7' order by Id desc limit 1","DeclDate");
                        }
                        elseif ($WrkFlwId=='1') 
                        {
                            $DeclareDt=get_val("SELECT DeclDate  from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$SingleEmId' and WrkFlwId='1' order by Id desc limit 1","DeclDate");
                        }
                        elseif ($WrkFlwId=='10') 
                        {
                            $DeclareDt=get_val("SELECT DeclDate  from CtExmWrkFlwTrack where ExmId='$ExmId' and EmId='$SingleEmId' and WrkFlwId='10' order by Id desc limit 1","DeclDate");
                        }

                        $OrdConfigStat="<font color='red'>Not Configured</font>";
                        if($OrdinanceConfiguration[$SingleEmId]!=''){
                            $OrdConfigStat="<font color='green'>Configured</font>";
                        }
                        ?>
                        <tr>
                            <td style="text-align:center;vertical-align:middle;"><? echo ++$Count; ?></td>
                            <td style="vertical-align:middle;text-align:center"><input type="checkbox" name="ChkEmId[]" id="ChkEmId_<?echo $SingleEmId;?>" value="<? echo $SingleEmId; ?>"></td>
                            <td style="vertical-align:middle;"><? echo $ArrayOfBrName[$Index1]; ?></td>
                            <td style="vertical-align:middle;"><? echo $ArrayOfEmName[$Index1]; ?></td>
                            <td style="vertical-align:middle;text-align:center"><p onclick='ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowOrdinance","",".body_overlay","AdditionalInfo","<?php echo base64_encode($SingleEmId); ?>")'><font color='green'>View</font></p></td>
                            <td style="vertical-align:middle;text-align:center"><p onclick='ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowOrdinance","",".body_overlay","ShowOrdinance","<?php echo base64_encode(json_encode($OrdinanceConfiguration[$SingleEmId])); ?>")'><?php echo $OrdConfigStat; ?></p></td>
                            <td style="vertical-align:middle;text-align:center"><p onclick='ajax_combo3("ExaminationSessionSave.php","#ExamSession","#ShowOrdinance","",".body_overlay","PendingActivity","<?php echo base64_encode($SingleEmId); ?>")'><font color='green'>View</font></p></td>
                            <td style="vertical-align:middle;"><? echo $SchdlName ?></td>
                            <? if($WrkFlwId=='7' or $WrkFlwId=='1' or $WrkFlwId=='10'){?>
                            <td style="vertical-align:middle;" align="center"> 
                                <input type="date" name="DeclareDt_<? echo $SingleEmId; ?>" id="DeclareDt_<? echo $SingleEmId; ?>" value="<? echo $DeclareDt;?>" >
                            </td><?
                            }?>
                        </tr>
                        <?
                    }
                }
                ?>
        </tbody>
    </table>
    </div>
</div>
<input type='hidden' name='ElgRoundId' id='ElgRoundId' value='0'>
<input type='hidden' name='GetDataCount' id='GetDataCount' value='-11'>
<input type='hidden' name='ApplyThfId' id='ApplyThfId'>