<?
if($_SESSION['CgId']!="")
{
    $CgId=$_SESSION['CgId'];
}
else
{
	$CgId=$sel_college;
}

$ExmSrNo=GetExmSrNo($ExmId);
$GetRecentExmSrNo=get_val("select ExmSrNo from CtExmElgMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and WrkFlwId='$sel_workflow_type' order by Id desc limit 1","ExmSrNo");

unset($ElgCondArray);
$SqlElgCond="select CondId from CtExmElgMaster where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and WrkFlwId='$sel_workflow_type' and EntryStat='1' order by CondId";
$ResElgCond=fexecute($SqlElgCond);
while($DataElgCond=farray_fetch($ResElgCond))
{
    extract($DataElgCond);
    $ArrayOfElgCondId[]=$CondId;
	$ArrayOfElgCondNm[$CondId]=get_val("select CondName from CtExmWrkFlwCond where CondId='$CondId' limit 1","CondName");
}

$ArrayOfElgCondNm[2]='Attendance';
$ArrayOfElgCondNm[4]='Internal Assessment';

$SqlExamSub="select EsId, EsName from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S'";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);
    $ArrOfEsId[]=$EsId;
    $ArrOfEsName[]=$EsName;
    $ArrOfExamSub[$EsId]=$EsName;
}

if(PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
{
    $NameColumns="FullName";
}
elseif(PARAM_CONFIG_MODE=='MGM')
{
    $NameColumns="Name";
}
else
{
    $NameColumns="concat(Name,' ',Father,' ',CfLastName)";
}
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th nowrap style="text-align:center;vertical-align:middle;">No.</th>
            <th nowrap style="text-align:center;vertical-align:middle;">PR No.</th>
            <th nowrap style="text-align:left;vertical-align:middle;">Candidate Name</th>
            <th nowrap style="text-align:left;vertical-align:middle;">Eligible Subjects</th>
            <th nowrap style="text-align:left;vertical-align:middle;">Condition Wise Status</th>
        </tr>
    </thead>
    <tbody>
    <?php
        $SqlFetchStudData="select RgNo as AfterRgNo, Extra1 as AfterEsId from CtStuWrkFlwElgMaster where EmId='$EmId' and WrkFlwId='$sel_workflow_type' and CgId='$CgId' and ElgStat='1' and ExmId='$ExmId'";
        $ResFetchStudData=fexecute($SqlFetchStudData);
        while($GetFetchStudData=farray_fetch($ResFetchStudData))
        {
            extract($GetFetchStudData);
            $ArrOfAfterEsIdMaster[$AfterRgNo]=$AfterEsId;
        }
        
        $ElgId=get_val("select ElgId from CtStuCondElgMaster where WrkFlwId='$sel_workflow_type' and ExmId='$ExmId' and EmId='$EmId' limit 1","ElgId");

        $SqlCondWiseSubjects="select RgNo, Extra1, CondId from CtStuCondElgEntry where ElgId='$ElgId' and ElgStat='1' order by Id desc";
        $ResCondWiseSubjects=fexecute($SqlCondWiseSubjects);
        while($GetCondWiseSubjects=farray_fetch($ResCondWiseSubjects))
        {
            extract($GetCondWiseSubjects);
            if($ArrOfElgCondMaster[$RgNo.'_'.$CondId]=='')
            {
                $ArrOfElgCondMaster[$RgNo.'_'.$CondId]=$Extra1;
            }
        }

        $ArrOfCurrentWrkFlwId=['3','5'];
        $ArrOfLookupsWrkFlwId=['2','3'];
        $FindIndexOfWrkFlwId=array_search($sel_workflow_type,$ArrOfCurrentWrkFlwId);
        $LookupWorkFlowId=$ArrOfLookupsWrkFlwId[$FindIndexOfWrkFlwId];
        $SqlFetchStudData="select a.RgNo, a.Extra1 as BeforEsId, $NameColumns as CandidateName from CtStuWrkFlwElgMaster as a inner join icrregnforms as b on a.RgNo=b.RgNo and a.CgId=b.CgId where a.EmId='$EmId' and a.WrkFlwId='$LookupWorkFlowId' and a.CgId='$CgId' and a.ElgStat='1' and a.ExmId='$ExmId' order by a.RgNo";
        $ResFetchStudData=fexecute($SqlFetchStudData);
        while($GetFetchStudData=farray_fetch($ResFetchStudData))
        {
            extract($GetFetchStudData);
            $AfterEsId=$ArrOfAfterEsIdMaster[$RgNo];
            $ArrOfBeforEsId=array_filter(array_unique(explode('|',$BeforEsId)));
            $ArrOfAfterEsId=array_filter(array_unique(explode('|',$AfterEsId)));
            ?>
            <tr>
                <td nowrap style="text-align:center;vertical-align:middle;"><?php echo ++$SrNo; ?></td>
                <td nowrap style="text-align:center;vertical-align:middle;"><?php echo $RgNo; ?></td>
                <td nowrap style="text-align:left;vertical-align:middle;"><?php echo $CandidateName; ?></td>
                <td nowrap style="text-align:left;vertical-align:middle;" >
                    <table>
                    <?php
                    foreach($ArrOfBeforEsId as $SingleBeforEsId)
                    {
                        $Color='color:red;';
                        $FaSymbol='fa fa-close';
                        if(in_array($SingleBeforEsId,$ArrOfAfterEsId))
                        {
                            $Color='color:green;';
                            $FaSymbol='fa fa-check';
                        }
                        ?>
                        <tr>
                            <td style='<?php echo $Color; ?>'><i class="<?php echo $FaSymbol; ?>" aria-hidden="true" title="Excel" style="<?php echo $Color; ?> height: 15px; font-size: 18px; float: right;"></i></td>
                            <td style='<?php echo $Color; ?>'><?php echo $ArrOfExamSub[$SingleBeforEsId]; ?></td>
                        </tr>
                        <?php
                    }
                    ?>
                    </table>
                </td>
                <td nowrap style="text-align:left;vertical-align:middle;" >
                    <table>
                    <?php
                    foreach($ArrOfBeforEsId as $SingleBeforEsId)
                    {
                        ?>
                        <tr>
                            <?php foreach($ArrayOfElgCondId as $SingleCondId){?>
                            <td>
							<?php 
							if(strpos($ArrOfElgCondMaster[$RgNo."_".$SingleCondId],$SingleBeforEsId)== false)
							{ 
								// echo "<font color='red'>".$ArrayOfElgCondNm[$SingleCondId]."</font>"; //previous code 24-09-2024
                                if($SingleCondId == 15){  //adding condition only for Post Graduate Approval 
                                    $PstGrdtStatJson = get_val("SELECT PstGrdtStat FROM CtAdmsnForm WHERE EmId='$EmId' AND RgNo='$RgNo' LIMIT 1", "PstGrdtStat");
                                    $PstGrdtStat = json_decode($PstGrdtStatJson, true);
                                    echo "<font color='red'>".$PresentationCourseStatus = ($PstGrdtStat['Presentation'] == 0) ? "Shortage of Poster / Podium Presentation or Research Paper.<br></font>": ''; 
                                    echo "<font color='red'>".$ResearchCourseStatus = ($PstGrdtStat['ResearchCourse'] == 0) ? "Shortage of Online Course in Research Methodology.</font>" : '';
                                }else{ echo "<font color='red'>".$ArrayOfElgCondNm[$SingleCondId]."".$SingleCondId."</font>"; }
							} 
							else
							{ 
								echo "<font color='green'>".$ArrayOfElgCondNm[$SingleCondId]."</font>"; 
							} ?>
							</td>
                            <?php } ?>
                        </tr>
                        <?php
                    }
                    ?>
                    </table>
                </td>
            </tr>
            <?php
        }
    ?>
    </tbody>
</table>