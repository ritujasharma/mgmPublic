<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Sgpa.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$ExmSrNo=GetExmSrNo($ExmId);

//query to bring elective subjects
$SqlEleSub="select EsId from ExamSub where EsEmId='$EmId' and EsType='S' and EsOpCode!=''";
$ResEleSub=fexecute($SqlEleSub);
while($GetEleSub=farray_fetch($ResEleSub))
{
    $ArrOfElectiveEsId[]=$GetEleSub['EsId'];
}

$GetCoLvl=get_val("select CfLevelId from Courses where CfCoId='$sel_course' limit 1","CfLevelId");

$RecentExmId=get_val("select ExmId from OrdinanceAssign where ExmSrNo<='$ExmSrNo' and MasterId='|$sel_faculty|$GetCoLvl|$sel_course|$sel_branch|$EmId|' and OrAsStat='1' and EntryStat='E' order by OrAsId desc limit 1","ExmId");

$SqlAssignOrdinance="select group_concat(OrAsSymbol) as GroupOfOrAsSymbol,group_concat(concat('|',OrdinanceCode,'|')) as GroupOfOrdinanceCode,group_concat(OrdinanceName) as GroupOfOrdinanceName from OrdinanceAssign as a join OrdinanceMaster as m on m.OrdinanceId=a.OrAsOrdId where a.ExmId='$RecentExmId' and a.MasterId='|$sel_faculty|$GetCoLvl|$sel_course|$sel_branch|$EmId|' and a.OrAsStat='1' and a.EntryStat='E' order by OrAsSeq";
$ResAssignOrdinance=fexecute($SqlAssignOrdinance);
unset($ArrOrdinanceCode);unset($ArrOrdinanceName);unset($ArrOrdinanceSymbol);unset($OrdinanceAbbre);
$DataOrdinanceMaster=farray_fetch($ResAssignOrdinance);
extract($DataOrdinanceMaster);
$ArrOrdinanceSymbol=explode(',',$GroupOfOrAsSymbol);
$ArrOrdinanceCode=explode(',',$GroupOfOrdinanceCode);
$ArrOrdinanceName=explode(',',$GroupOfOrdinanceName);

//to get the prn no of revaluation applied students
$SqlRevalReqRgNo="select RgNo from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' and EntryFlag='E'";
$ResRevalReqRgNo=fexecute($SqlRevalReqRgNo);
while($GetRevalReqRgNo=farray_fetch($ResRevalReqRgNo))
{
    extract($GetRevalReqRgNo);
    $ArrOfRevalRgNo[]=$RgNo;
}

//query to bring subjects
$GetRecentExmSrNo=get_val("select ExmSrNo from CtMarksDashSeq where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmSrNo");

$GetAtKtId=get_val("select Id from CtExmElgMaster where WrkFlwId='2' and CondEmId='$EmId' and CondId='3' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","Id");

$SqlAtKtCrit="select CondCriteria, CondValue from CtExmElgMaster where Id='$GetAtKtId' limit 1";
$ResAtKtCrit=fexecute($SqlAtKtCrit);
$GetAtKtCrit=farray_fetch($ResAtKtCrit);
extract($GetAtKtCrit);

$ExmValOperator=get_val("select CdCode from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdCode");

$SqlMarksDahsSeq="select EsId, Caption, MaxMarks, MinMarks, HeadId, MarkType from CtMarksDashSeq where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and DashSeqId!='0' order by DashSeqId";
$ResMarksDashSeq=fexecute($SqlMarksDahsSeq);
while($GetMarksDashSeq=farray_fetch($ResMarksDashSeq))
{
    extract($GetMarksDashSeq);
    $EsIdArray[]=$EsId;
    $ArrOfDashCaption[]=$Caption;
    $ArrOfDashMarkType[]=$MarkType;

    if(SHOW_MARKS_MODE=='INTEGER')
    {
        $MaxMarks=intval($MaxMarks);
        $MinMarks=intval($MinMarks);
    }

    if($MarkType=='M')
    {
        $ArrOfDashChildEsId[]=GetChildEsId($HeadId);
        $ArrOfChildSeqsssss[]='S';
        $ArrOfGroupEsIdssss[]=$EsId;
    }
    elseif($MarkType!='M')
    {
        $ArrOfDashChildEsId[]='G';
        $ArrOfChildSeqsssss[]=$HeadId;
        $ArrOfGroupEsIdssss[]=$EsId;
    }
    
    $ArrOfDashMaxMarks[]=$MaxMarks;
    $ArrOfDashMinMarks[]=$MinMarks;
    $ArrOfDashEsIdssss[]=$EsId;
    $TotalColumns++;
}
$ArrOfChildSeqsssss[]='';
$ArrOfEsIdssssssss=$EsIdForGrandTots=array_unique($EsIdArray);
foreach($EsIdForGrandTots as $SingleSubName)
{
    $ArrayOfEsIdS[]=$EsIdForGrandTot[]=$SingleSubName;
}

$SubColSpan = array_count_values($EsIdArray);

foreach($EsIdForGrandTot as $SingleEsId)
{
    $ArrayOfEsName[]=get_val("select EsName from ExamSub where EsId='$SingleEsId' limit 1","EsName");
    $ArrayOfEsCode[]=get_val("select EsCode from ExamSub where EsId='$SingleEsId' limit 1","EsCode");
    $ArrayOfSubColSpan[]=$SubColSpan[$SingleEsId];
}
$ArrOfEsIdssssssss[]='-11';
$HeaderColspan=7+$TotalColumns;
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1",'CgName');
$ExmSrNo=GetExmSrNo($ExmId);
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="<?  ?>" style="text-align:Center">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr nowrap><th colspan="<?  ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<?  ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<?  ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<?  ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<?  ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
    <tr nowrap><th colspan="<?  ?>" style="text-align:Center">College : <? echo $CgName; ?></th></tr>
</table>
<br><br><br>
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
        <thead  border='1'>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';">Sr No.</th>
            <th nowrap style="text-align:left;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >Student Name</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >Seat No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >PR No.</th>
            
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >Percentage </th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >SGPI </th>
            
        </tr>
    </thead>
    <?
    $Sqlcodes="SELECT CdId,CdDesc FROM `codes` where CdType='HELD_BCK'";
    $ResCodes=fexecute($Sqlcodes);unset($ArrCdId);unset($ArrCdDesc);
    while($DataCodes=farray_fetch($ResCodes))
    {
        extract($DataCodes);
        $ArrCdId[]=$CdId;
        $ArrCdDesc[]=$CdDesc;
        
    }

    $SqlStudList="select a.RgNo, a.AfId, a.Extra1, b.EfRollNo, b.EfRemark, b.EfThfFlag, b.EfFailEsCount, b.EfObtMarks, b.EfResult, b.EfPC, b.EfAprEsId, b.ResProStat, b.EfMaxMark, c.AdmEsId, b.EfRuleRem, b.EfGraceMarks, b.EfAction, b.EfSubGrace, b.EfSGPI, b.EfGrdPts from CtStuWrkFlwElgMaster as a inner join ExamForms as b inner join CtAdmsnForm as c on  a.RgNo=b.EfRgId and a.RgNo=c.RgNo and a.EmId=c.EmId where a.ElgStat=1 and a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and a.RgNo=b.EfRgId and a.ExmId=b.ExmId order by EfRollNo";
    $ResStudList=fexecute($SqlStudList);
    while($GetStudList=farray_fetch($ResStudList))
    {
        extract($GetStudList);

        if($EfResult!='P')
        {
            $EfSGPI='-';
            $EfGrdPts='-';
        }

        if(SHOW_MARKS_MODE=='INTEGER')
        {
            $ObtMarks=intval($ObtMarks);
            $EfGraceMarks=intval($EfGraceMarks);
        }

        $IsRevalStud='N';
        if(in_array($RgNo,$ArrOfRevalRgNo))
        {
            $IsRevalStud='Y';
        }

        unset($ArrOfPassedEsId);
        unset($ArrOfPassedEsIds);
        unset($ArrOfPassedEsIdsss);
        $SqlPassedSubject="select EfPasEsId from ExamForms where EfEmId='$EmId' and EfRgId='$RgNo' and ExmSrNo<'$ExmSrNo' and EfPasEsId!=''";
        $ResPassedSubject=fexecute($SqlPassedSubject);
        while($GetPassedSubject=farray_fetch($ResPassedSubject))
        {
            extract($GetPassedSubject);
            $ArrOfPassedEsIds=explode("|",$EfPasEsId);
            foreach($ArrOfPassedEsIds as $OnePassedEsIds)
            {
                $ArrOfPassedEsIdsss[]=$OnePassedEsIds;
            }
        }

        $ArrOfPassedEsId=array_unique(array_filter($ArrOfPassedEsIdsss));

        if(PARAM_CONFIG_MODE=="HBSU" or PARAM_CONFIG_MODE=="MU")
        {
            if($EfResult=='P')
            {
                $EfResult="Successful";
            }
            elseif($EfResult=='F')
            {
                $EfResult="Unsuccessful";
            }
        }
        else
        {
            if($GetAtKtId!='' and $EfResult!='P')
            {
                $ConditionResult=eval('return ' . $EfFailEsCount . $ExmValOperator . $CondValue . ';');
                if($ConditionResult=='1')
                {
                    $EfResult="Failed ATKT";
                }
            }
            if($EfRemark>0)
            {
                $EfResult="Absent";
            }
        }

        $ArrOfPassedEsId=array_unique(array_filter($ArrOfPassedEsId));
        
        $Sqlicr="select concat(Name, ' ', Father, ' ', CfLastName) as Name, Sex, CfIsProv from ". TABLE_ICRREGN ." where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
        $ResSqlicr=fexecute($Sqlicr);
        $GetResSqlicr=farray_fetch($ResSqlicr);
        $StudentName=$GetResSqlicr['Name'];
        $Sex=$GetResSqlicr['Sex'];
        $CfIsProv=$GetResSqlicr['CfIsProv'];
        $PROV_PRN_IDENTIFIER='';
        if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
        {
            $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
        }

        $HallTcktEligbleSub=array_filter(explode("|",$Extra1));
        $ArrAdmissiionEsId=array_filter(explode("|",$AdmEsId));
        $ArrEfAprEsId=array_filter(explode("|",$EfAprEsId));
        unset($ArrOfObtMarks);
        unset($ArrOfFinalObtMarks);
        unset($ArrOfStudChildEsId);
        unset($ArrOfStudChildSeqs);
        unset($ArrOfStudMarksIdss);
        unset($ArrMarksForMod);
        unset($ArrOfBackgroundsss);
        $SqlMarks="select ObtMarks, Grace, ThfMarks, SGrace, EsId, ChildEsId, ChildSeq, PassFailStat, MarksId, ExmId from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and RgNo='$RgNo' and EmId='$EmId' and ChildEsId In ( '" . implode($ArrOfDashChildEsId, "', '") . "' ) and EsId In ( '" . implode($ArrOfEsIdssssssss, "', '") . "' ) and ChildSeq In ( '" . implode($ArrOfChildSeqsssss, "', '") . "' ) order by MarksId desc";
        $ResMarks=fexecute($SqlMarks);
        $FailedEsCounts=0;
        while($GetMarks=farray_fetch($ResMarks))
        {
            $ObtMarks=$GetMarks['ObtMarks'];
            $Grace=$GetMarks['Grace'];
            $SGrace=$GetMarks['SGrace'];
            $ThfMarks=$GetMarks['ThfMarks'];

            if(SHOW_MARKS_MODE=='INTEGER' and $Grace==0 and $SGrace==0 and $ThfMarks==0)
            {
                $ObtMarks=intval($ObtMarks);
                $Grace=intval($Grace);
                $SGrace=intval($SGrace);
                $ThfMarks=intval($ThfMarks);
            }
			elseif(SHOW_MARKS_MODE=='INTEGER' and ($Grace!=0 or $SGrace!=0 or $ThfMarks!=0))
            {
                $ObtMarks=($ObtMarks);
                $Grace=($Grace);
                $SGrace=($SGrace);
                $ThfMarks=($ThfMarks);
            }

            $EsId=$GetMarks['EsId'];
            $ChildEsId=$GetMarks['ChildEsId'];
            $ChildSeq=$GetMarks['ChildSeq'];
            $PassFailStat=$GetMarks['PassFailStat'];
            $MarksExmId=$GetMarks['ExmId'];
            
            if(!in_array($EsId,$ArrOfPassedEsId) and $MarksExmId==$ExmId)
            {
                $A='';
                if($ObtMarks=='-12')
                {
                    $A='NA';
                }
                elseif($ObtMarks=='-11' or $ObtMarks=='-11.11')
                {
                    $A='AB';
                }
                else
                {
                    $A=$ObtMarks;

					if($SGrace>0)
                    {
                        $ObtMarks=$ObtMarks-$SGrace;
                        $A=$ObtMarks." + ".$SGrace."(N)";
                    }
                    if($Grace>0)
                    {
                        $A=$A." + ".$Grace."(G)";
                    }
                    if($ThfMarks>0)
                    {
                        $A=$A." + ".$ThfMarks."(T)";
                    }
                }
                
                $ArrOfStudChildEsId[]=$ChildEsId;
                $ArrOfStudMarksIdss[]=$MarksId;
                if($ChildSeq==''){ $ChildSeq='S'; }
                $ArrOfStudChildSeqs[]=$ChildSeq;
               
                if($ObtMarks=='-12'){ $ObtMarks='NA'; }
                elseif($ObtMarks=='-11' or $ObtMarks=='-11.11'){ $ObtMarks='AB'; }
                if(SHOW_F_FAIL_SUB_MARKS_DASH=='True'){ $FailIndicator=" F"; }
                if($PassFailStat=='0')
                { 
                    $ArrOfObtMarks[]="<font color='red'><b>".$A.$FailIndicator."</b></font>";
                    if("|".$EsId."|"==$ChildEsId)
                    {
                        $ArrOfCountFailedEsId[]=$EsId;
                        $FailedEsCounts++;
                    }
                }
                elseif($PassFailStat=='1')
                { 
                    $ArrOfObtMarks[]="<font><b>".$A."</b></font>";
                }
                $ArrMarksForMod[]=$A;
            }
            elseif(!in_array($EsId,$ArrOfPassedEsId) and $MarksExmId!=$ExmId)
            {
                $ArrOfStudChildEsId[]=$ChildEsId;
                if($ChildSeq==''){ $ChildSeq='S'; }
                $ArrOfStudChildSeqs[]=$ChildSeq;
                $ArrOfStudMarksIdss[]=$MarksId;
                $ArrOfObtMarks[]="";
                $ArrMarksForMod[]='';
            }
            elseif(in_array($EsId,$ArrOfPassedEsId)) 
            {
                $ArrOfStudChildEsId[]=$ChildEsId;
                if($ChildSeq==''){ $ChildSeq='S'; }
                $ArrOfStudChildSeqs[]=$ChildSeq;
                $ArrOfStudMarksIdss[]=$MarksId;
                $ArrOfObtMarks[]="<font><b>EX</b></font>";
                $ArrMarksForMod[]='0';
            }
        }
        $ArrayOfFailedSubCount[]=$FailedEsCounts;
        
        foreach($ArrOfDashChildEsId as $DashIndex => $SingleDashChildEsId)
        {
            $SingleDashSeqIdssss=$ArrOfChildSeqsssss[$DashIndex];
            $SingleDashEsIdsssss=$ArrOfGroupEsIdssss[$DashIndex];
            $SingleDashMaxMarkss=$ArrOfDashMaxMarks[$DashIndex];
            $MarkStat='False';
            if(in_array($SingleDashEsIdsssss,$ArrOfElectiveEsId) and !in_array($SingleDashEsIdsssss,$ArrAdmissiionEsId))
            {
                $ArrOfFinalObtMarks[]="NA";
                $ArrOfBackgroundsss[]='';
            }
            elseif(!in_array($SingleDashEsIdsssss,$ArrAdmissiionEsId))
            {
                $ArrOfFinalObtMarks[]="EX";
                $ArrOfBackgroundsss[]='';
            }
            elseif(!in_array($SingleDashEsIdsssss,$ArrOfPassedEsId))
            {
                if($SingleDashSeqIdssss=='S')
                {
                    if(in_array($SingleDashChildEsId,$ArrOfStudChildEsId))
                    {
                        $KeyIndex1=array_search($SingleDashChildEsId,$ArrOfStudChildEsId);
                        $ArrOfFinalObtMarks[]=$ArrOfObtMarks[$KeyIndex1];
                        $ConvertMarksToPercent=($ArrMarksForMod[$KeyIndex1]*100)/$SingleDashMaxMarkss;
                        if(($ConvertMarksToPercent>=75 or ($ConvertMarksToPercent<50 and $ConvertMarksToPercent>=40)) and $ResProStat=='0')
                        {
                            $ArrOfBackgroundsss[]='bgcolor="yellow"';
                        }
                        else 
                        {
                            $ArrOfBackgroundsss[]='bgcolor=""';
                        }
                    }
                    elseif(!in_array($SingleDashEsIdsssss,$ArrEfAprEsId))
                    {
                        $ArrOfFinalObtMarks[]="NE";
                        $ArrOfBackgroundsss[]='';
                    }
                    else
                    {
                        $ArrOfFinalObtMarks[]="";
                        $ArrOfBackgroundsss[]='';
                    }
                }
                elseif($SingleDashSeqIdssss!='S')
                {
                    if(in_array($SingleDashSeqIdssss,$ArrOfStudChildSeqs))
                    {
                        $KeyIndex1=array_search($SingleDashSeqIdssss,$ArrOfStudChildSeqs);
                        $ArrOfFinalObtMarks[]=$GrpMarks=$ArrOfObtMarks[$KeyIndex1];
                        $ConvertMarksToPercent=($ArrMarksForMod[$KeyIndex1]*100)/$SingleDashMaxMarkss;
                        if(($ConvertMarksToPercent>=75 or ($ConvertMarksToPercent<50 and $ConvertMarksToPercent>=40)) and $ResProStat=='0')
                        {
                            $ArrOfBackgroundsss[]='bgcolor="yellow"';
                        }
                        else 
                        {
                            $ArrOfBackgroundsss[]='bgcolor=""';
                        }
                    }
                    else 
                    {
                        $ArrOfFinalObtMarks[]="NE";
                        $ArrOfBackgroundsss[]='';
                    }
                }
            }
            elseif(in_array($SingleDashEsIdsssss,$ArrOfPassedEsId))
            {
                $ArrOfFinalObtMarks[]="EX";
                $ArrOfBackgroundsss[]='';
            }
        }
        ?>
        <tr>
            <td style="text-align:center;vertical-align:middle;" ><? echo "<font color='blue'><b>".++$Counter."</b></font>"; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$StudentName."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;mso-number-format:'@';"><? echo "<font color='blue'><b>".$EfRollNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;mso-number-format:'@';"><? echo "<font color='blue'><b>".$PROV_PRN_IDENTIFIER.$RgNo."</b></font>"; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfPC; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfSGPI; ?></td>
            
            
        </tr>
        <?
    }
    ?>
</table>

<br>
