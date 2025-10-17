<?php
$JqueryInclude='1';
require_once("../shared/shared_files.php");
extract($_POST);

$ModeOfData=$_REQUEST['ModeOfData'];
$DataType=$_REQUEST['DataType'];

if($_SESSION['CgId']==""){ $CgId=$sel_college; }
else{ $CgId = $_SESSION['CgId']; }

header("Content-type: application/vnd.ms-excel; name='excel'");
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=Dashboard.xls");  
header("Pragma: no-cache");  
header("Expires: 0");
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1",'CgName');
$ExmSrNo=GetExmSrNo($ExmId);

//query to bring elective subjects
$SqlEleSub="select EsId from ExamSub where EsEmId='$EmId' and EsType='S' and EsOpCode!=''";
$ResEleSub=fexecute($SqlEleSub);
while($GetEleSub=farray_fetch($ResEleSub))
{
    $ArrOfElectiveEsId[]=$GetEleSub['EsId'];
}

//query to get subject releated details
$SqlSubMaster="select EsId, EsCredit from ExamSub where EsEmId='$EmId' and EntryStat=1";
$ResSubMaster=fexecute($SqlSubMaster);
while($GetSubMaster=farray_fetch($ResSubMaster))
{
    extract($GetSubMaster);
    $ArrOfSubjectCredits["S".$EsId]=$EsCredit;
}

//query to get group releated details
$GetRecentExmId=get_val("select ExmId from CtGroupMaster where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat=1 order by Id desc limit 1","ExmId");
$SqlGetGroups="select Id, EsCredit from CtGroupMaster where EmId='$EmId' and GrpLvl='S' and ExmId='$GetRecentExmId' and EntryStat=1";
$ResGetGroups=fexecute($SqlGetGroups);
while($DataGetGroups=farray_fetch($ResGetGroups))
{
    extract($DataGetGroups);
    $ArrOfSubjectCredits["G".$Id]=$EsCredit;
}

if($ModeOfData!='All'){
    $CgCondForRevalData=" and CgId=$CgId";
}

//to get the prn no of revaluation applied students
$SqlRevalReqRgNo="select RevalId, RgNo from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' and EntryFlag='E' $CgCondForRevalData";
$ResRevalReqRgNo=fexecute($SqlRevalReqRgNo);
while($GetRevalReqRgNo=farray_fetch($ResRevalReqRgNo))
{
    extract($GetRevalReqRgNo);
    $ArrOfRevalRgNo[]=$RgNo;
    $ArrOfRevalId[]=$RevalId;
    $ArrOfRevalIdRgNo[$RevalId]=$RgNo;
}

$SqlRevalAppliedFor="select RevChildId, RevalId, EsId, ChildEsId from `CtStuRevalReqChild` where RevalId IN ( '" . implode($ArrOfRevalId, "', '") . "' ) and ReqFor=3 and EntryFlag='E' and EntryStat=1";
$ResRevalAppliedFor=fexecute($SqlRevalAppliedFor);
while($GetRevalAppliedFor=farray_fetch($ResRevalAppliedFor))
{
    extract($GetRevalAppliedFor);
    $ArrOfAppliedRevalId[]=$RevalId;
    $ArrOfAppliedEsId[]=$EsId;
    $ArrOfAppliedChildEsId[]=$ChildEsId;
    $AppliedRgNo=$ArrOfRevalIdRgNo[$RevalId];

    $ArrOfMultiDimensional[$AppliedRgNo."_".$RevChildId]=array('AppliedRgNo'=>$AppliedRgNo,'RevalId'=>$RevalId,'RevChildId'=>$RevChildId,'EsId'=>$EsId,'ChildEsId'=>$ChildEsId);
}

//query to bring subjects
$GetRecentExmSrNo=get_val("select ExmSrNo from CtMarksDashSeq where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmSrNo");

$ArrOfCreditBasedConfig=['SubjectCredit','ObtCG','GradeDesc','GradeName','GradePoints'];
$SqlMarksDahsSeq="select EsId, Caption, MaxMarks, MinMarks, HeadId, MarkType, ExtraInfo from CtMarksDashSeq where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and DashSeqId!='0' order by DashSeqId";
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

    $ArrExtraInfo=json_decode($ExtraInfo,true);
    foreach($ArrExtraInfo as $FieldValue => $FieldStatus){
        if(in_array($FieldValue,$ArrOfCreditBasedConfig) and $FieldStatus==1){
            $EsIdArray[]=$EsId;
            $ArrOfDashCaption[]=$FieldValue;
            $ArrOfDashMarkType[]=$FieldValue;
    
            if($MarkType=='M')
            {
                $ArrOfDashChildEsId[]=GetChildEsId($HeadId);
                $ArrOfChildSeqsssss[]='S-Credit';
                $ArrOfGroupEsIdssss[]=$EsId;
            }
            elseif($MarkType!='M')
            {
                $ArrOfDashChildEsId[]='G-Credit';
                $ArrOfChildSeqsssss[]=$HeadId;
                $ArrOfGroupEsIdssss[]=$EsId;
            }
    
            $ArrOfDashMaxMarks[]="-";
            $ArrOfDashMinMarks[]="-";
            $ArrOfDashEsIdssss[]=$EsId;
            $TotalColumns++;
        }
    }
}
$ArrOfChildSeqsssss[]='';
$ArrOfEsIdssssssss=$EsIdForGrandTots=array_unique($EsIdArray);
foreach($EsIdForGrandTots as $SingleSubName)
{
    $ArrayOfEsIdS[]=$EsIdForGrandTot[]=$SingleSubName;
}

$SubColSpan = array_count_values($EsIdArray);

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
foreach($EsIdForGrandTot as $SingleEsId)
{
    $ArrayOfEsName[]=get_val("select EsName from ExamSub where EsId='$SingleEsId' limit 1","EsName");
    $ArrayOfEsCode[]=get_val("select EsCode from ExamSub where EsId='$SingleEsId' limit 1","EsCode");
    $ArrayOfSubColSpan[]=$SubColSpan[$SingleEsId];
}
$ArrOfEsIdssssssss[]='-11';
$HeaderColspan=7+$TotalColumns;
?>
<style type="text/css"> .color-red{ color: red !important; } </style>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <?php 
    if(PARAM_CONFIG_MODE=="MGM")
    {
        ?><tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><?php echo UNIVERSITY_NAME; ?></th></tr><?
    }
    ?>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <? echo $AcadSesName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
    <?php if($ModeOfData!='All'){
    ?>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">College : <? echo $CgName; ?></th></tr>
    <?php
    } ?>
</table>
<br><br><br>
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
        <thead  border='1'>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Sr No.</th>
            <?php if($ModeOfData=='All'){
            ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>College Code</th> 
            <?php
            } ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Student Name</th>
            <?php if(PARAM_CONFIG_MODE=='MGM'){?>
            <th nowrap style="text-align:lwft;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Father Name</th>
            <th nowrap style="text-align:lwft;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Mother Name</th>
            <th nowrap style="text-align:lwft;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Date of Birth</th>
            <?php } ?>
            <!-- $SeatNoTitle defined in shared_files.php -->
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'><?php echo $SeatNoTitle; ?></th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>PR No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Gender</th></th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Reval</th></th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >Subject Name: </th>
            <? foreach($ArrayOfEsName as $PartKey => $SubjectNames) {?> <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87)" colspan='<? echo $ArrayOfSubColSpan[$PartKey]; ?>'> <? echo $SubjectNames; ?> </th> <?}?>
            <?php
            if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
            ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Appear Grand Total</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Appear Percentage </th>
            <!-- <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Appear SGPI</th> -->
            <?php
            }
            if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
            ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Part Grand Total</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Part Percentage </th>
            <?php
            }
            ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Grand Total</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Percentage </th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>CGPI</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Grade (CGPI)</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Obtained Credits </th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>SGPI </th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Grade (SGPI)</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>NSS / NCC Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>THF Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Result</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Attempt Count</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Ordinance</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Result Held Status </th>
        </tr>
        <tr>
        <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >Head Of Marks: </th>
        <? for($i=0; $i<$TotalColumns; $i++) {?> <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);mso-number-format:'@';"><? echo $ArrOfDashCaption[$i]; ?></th><?}?>
        </tr>
        <tr>
        <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >Passing / Total: </th>
        <? for($i=0; $i<$TotalColumns; $i++) {?> <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);mso-number-format:'@';"><? echo $ArrOfDashMinMarks[$i]." / ".$ArrOfDashMaxMarks[$i]; ?></th><?}?>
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
    
    $SqlExamFormsChild="select EfId, MarksType, MarksInfo from ExamFormsChild where EmId=$EmId and CgId=$CgId and ExmId=$ExmId and MarksType IN (4)";
    $ResExamFormsChild=fexecute($SqlExamFormsChild);
    while($GetExamFormsChild=farray_fetch($ResExamFormsChild))
    {
        extract($GetExamFormsChild);
        $ArrOfMarksInfo[$EfId."_".$MarksType]=$MarksInfo;
    }

    if($ModeOfData!='All'){
        $CollegeAllCond="and a.CgId='$CgId'";
    }

    if($DataType=='Reval'){
        $RevalCondition=" and b.EfRgId IN ( '" . implode($ArrOfRevalRgNo, "', '") . "' )";
    }

    $SqlStudList="select b.EfId, b.EfCgCode, a.RgNo, a.AfId, a.Extra1, b.EfRollNo, b.EfRemark, b.EfThfMarks, b.EfFailEsCount, b.EfObtMarks, b.EfResult, b.EfPC, b.EfAprEsId, b.ResProStat, b.EfMaxMark, c.AdmEsId, b.EfRuleRem, b.EfGraceMarks, b.EfAction, b.EfSubGrace, b.EfSGPI, b.EfSGPI2, b.EfGrdPts, b.EfGrdPtsCgpa, b.EfPress, b.EfMaxMark2, b.EfObtMarks2, b.EfPC2, b.EfCGPA, b.EfSrNo, b.EfObtCredits, b.EfCredits from CtStuWrkFlwElgMaster as a inner join ExamForms as b inner join CtAdmsnForm as c on  a.RgNo=b.EfRgId and a.RgNo=c.RgNo and a.EmId=c.EmId where a.ElgStat=1 and a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' $CollegeAllCond and a.RgNo=b.EfRgId and a.ExmId=b.ExmId $RevalCondition order by EfCgId, EfRollNo";
    $ResStudList=fexecute($SqlStudList);
    while($GetStudList=farray_fetch($ResStudList))
    {
        extract($GetStudList);
        unset($ArrOfColorChildEsId);
        foreach($ArrOfMultiDimensional as $IndexReval => $DataOfRevalSubject){
            if(strpos($IndexReval, $RgNo) !== false){
                $ArrOfColorChildEsId[]=$DataOfRevalSubject['ChildEsId'];
                //$ColorEsId=$DataOfRevalSubject['EsId'];
            }
        }

        $AtKtStatus="";
        if($EfPress=='ATKT' and PARAM_CONFIG_MODE=='KKSU')
        {
            $AtKtStatus=" ( Failed ATKT ) ";
        }

        if($EfObtMarks=='-11')
        {
            $EfObtMarks="<font color='red'><b>AB</b></font>";
        }

        if($EfResult!='P')
        {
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
        elseif(PARAM_CONFIG_MODE=="MGM")
        {
            if($EfResult=='P')
            {
                $EfResult="Pass";
            }
            elseif($EfResult=='F')
            {
                $EfResult="<p class='color-red'>Fail</p>";
            }
        }
        else
        {
            if($EfRemark>0 and PARAM_CONFIG_MODE=='HBSU')
            {
                $EfResult="Absent";
            }
        }

        $ArrOfPassedEsId=array_unique(array_filter($ArrOfPassedEsId));

        if(SHOW_VALUE_TO_PREV_PASS_SUB=='NA')
        {
            unset($ArrOfPassedEsId);
        }
        elseif(SHOW_VALUE_TO_PREV_PASS_SUB=='' or SHOW_VALUE_TO_PREV_PASS_SUB=='SHOW_VALUE_TO_PREV_PASS_SUB')
        {
            $ExemptVar='EX';
        }
        elseif(SHOW_VALUE_TO_PREV_PASS_SUB!='')
        {
            $ExemptVar=SHOW_VALUE_TO_PREV_PASS_SUB;
        }
        
        $Sqlicr="select $NameColumns as Name, Father, Mother, BirthDate, Sex, CfIsProv from ". TABLE_ICRREGN ." where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
        $ResSqlicr=fexecute($Sqlicr);
        $GetResSqlicr=farray_fetch($ResSqlicr);
        $StudentName=$GetResSqlicr['Name'];
        $Sex=$GetResSqlicr['Sex'];
        $CfIsProv=$GetResSqlicr['CfIsProv'];
        $Father=$GetResSqlicr['Father'];
        $Mother=$GetResSqlicr['Mother'];
        $BirthDate=date("d-m-Y", strtotime($GetResSqlicr['BirthDate']));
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
        
        $SqlMarks="select ObtMarks, Grace, ThfMarks, SGrace, EsId, ChildEsId, ChildSeq, PassFailStat, MarksId, ExmId, ExmSrNo as MarksExmSrNo, ObtCG, GradeDesc, GradeName, GradePoints from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and RgNo='$RgNo' and EmId='$EmId' and ChildEsId In ( '" . implode($ArrOfDashChildEsId, "', '") . "' ) and EsId In ( '" . implode($ArrOfEsIdssssssss, "', '") . "' ) and ChildSeq In ( '" . implode($ArrOfChildSeqsssss, "', '") . "','BULK','CAP_AB') order by MarksId desc";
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
            $MarksExmSrNo=$GetMarks['MarksExmSrNo'];
            $MarksId=$GetMarks['MarksId'];
            
            if((!in_array($EsId,$ArrOfPassedEsId) and $MarksExmId==$ExmId) or ($MarksExmSrNo<$ExmSrNo and $PassFailStat=='1' and MARKS_FAIL_LEVEL=='HEAD'))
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
                elseif($ObtMarks=='-13')
                {
                    $A='UF';
                }
                else
                {
                    $A=($ObtMarks-$ThfMarks);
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
                
                if(MARKS_FAIL_LEVEL=='HEAD' and MARK_PREV_PASSED_HEAD!='NA' and MARK_PREV_PASSED_HEAD!='' and $MarksExmSrNo<$ExmSrNo and $PassFailStat==1 and MARK_PREV_PASSED_HEAD!='MARK_PREV_PASSED_HEAD')
                {
                    $A=$A.MARK_PREV_PASSED_HEAD;
                }
                
                $ArrOfStudChildEsId[]=$ChildEsId;
                $ArrOfStudMarksIdss[]=$MarksId;
                if($ChildSeq==''){ $ChildSeq='S'; }
                $ArrOfStudChildSeqs[]=$ChildSeq;
               
                if($ObtMarks=='-13'){ $ObtMarks='UF'; }
                elseif($ObtMarks=='-12'){ $ObtMarks='NA'; }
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

                if($EsId>0){
                    $ArrObtCG[$ChildEsId]=$GetMarks['ObtCG'];
                    $ArrGradeDesc[$ChildEsId]=$GetMarks['GradeDesc'];
                    $ArrGradeName[$ChildEsId]=$GetMarks['GradeName'];
                    $ArrGradePoints[$ChildEsId]=$GetMarks['GradePoints'];
                }elseif($EsId<0){
                    $ArrEarnedCredit[$ChildSeq]=$GetMarks['EarnedCredit'];
                    $ArrObtCG[$ChildSeq]=$GetMarks['ObtCG'];
                    $ArrGradeDesc[$ChildSeq]=$GetMarks['GradeDesc'];
                    $ArrGradeName[$ChildSeq]=$GetMarks['GradeName'];
                    $ArrGradePoints[$ChildSeq]=$GetMarks['GradePoints'];
                }
            }
            elseif(!in_array($EsId,$ArrOfPassedEsId) and $MarksExmId!=$ExmId)
            {
                $ArrOfStudChildEsId[]=$ChildEsId;
                if($ChildSeq==''){ $ChildSeq='S'; }
                $ArrOfStudChildSeqs[]=$ChildSeq;
                $ArrOfStudMarksIdss[]=$MarksId;
                $ArrOfObtMarks[]="";
                $ArrMarksForMod[]='';

                if($EsId>0){
                    $ArrObtCG[$ChildEsId]=$GetMarks['ObtCG'];
                    $ArrGradeDesc[$ChildEsId]=$GetMarks['GradeDesc'];
                    $ArrGradeName[$ChildEsId]=$GetMarks['GradeName'];
                    $ArrGradePoints[$ChildEsId]=$GetMarks['GradePoints'];
                }elseif($EsId<0){
                    $ArrEarnedCredit[$ChildSeq]=$GetMarks['EarnedCredit'];
                    $ArrObtCG[$ChildSeq]=$GetMarks['ObtCG'];
                    $ArrGradeDesc[$ChildSeq]=$GetMarks['GradeDesc'];
                    $ArrGradeName[$ChildSeq]=$GetMarks['GradeName'];
                    $ArrGradePoints[$ChildSeq]=$GetMarks['GradePoints'];
                }
            }
            elseif(in_array($EsId,$ArrOfPassedEsId)) 
            {
                $ArrOfStudChildEsId[]=$ChildEsId;
                if($ChildSeq==''){ $ChildSeq='S'; }
                $ArrOfStudChildSeqs[]=$ChildSeq;
                $ArrOfStudMarksIdss[]=$MarksId;
                $ArrOfObtMarks[]="<font><b>".$ExemptVar."</b></font>";
                $ArrMarksForMod[]='0';

                if($EsId>0){
                    $ArrObtCG[$ChildEsId]=$GetMarks['ObtCG'];
                    $ArrGradeDesc[$ChildEsId]=$GetMarks['GradeDesc'];
                    $ArrGradeName[$ChildEsId]=$GetMarks['GradeName'];
                    $ArrGradePoints[$ChildEsId]=$GetMarks['GradePoints'];
                }elseif($EsId<0){
                    $ArrEarnedCredit[$ChildSeq]=$GetMarks['EarnedCredit'];
                    $ArrObtCG[$ChildSeq]=$GetMarks['ObtCG'];
                    $ArrGradeDesc[$ChildSeq]=$GetMarks['GradeDesc'];
                    $ArrGradeName[$ChildSeq]=$GetMarks['GradeName'];
                    $ArrGradePoints[$ChildSeq]=$GetMarks['GradePoints'];
                }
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
                $ArrOfFinalObtMarks[]=$ExemptVar;
                $ArrOfBackgroundsss[]='';
            }
            elseif(!in_array($SingleDashEsIdsssss,$ArrOfPassedEsId))
            {
                if($SingleDashSeqIdssss!='S-Credit' and $SingleDashChildEsId!='G-Credit')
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
                            if(in_array($SingleDashChildEsId,$ArrOfColorChildEsId) and $DataType=='Reval'){
                                $ArrOfBackgroundsss[]='bgcolor="#34c3eb"';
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
                elseif($SingleDashSeqIdssss=='S-Credit' or $SingleDashChildEsId=='G-Credit'){
                    $ValueOfDashMarkType=$ArrOfDashMarkType[$DashIndex];
 
                     $SingleDashChildEsIdValue=$SingleDashChildEsId;
                     if($SingleDashChildEsId=='G-Credit'){
                         $SingleDashChildEsIdValue=$ArrOfChildSeqsssss[$DashIndex];
                     }
 
                     $ArrOfBackgroundsss[]='';
                     if($ValueOfDashMarkType=='EarnedCredit'){
                         $ArrOfFinalObtMarks[]="<b>".$ArrEarnedCredit[$SingleDashChildEsIdValue]."</b>";
                     }
                     elseif($ValueOfDashMarkType=='ObtCG'){
                         $ArrOfFinalObtMarks[]="<b>".$ArrObtCG[$SingleDashChildEsIdValue]."</b>";
                     }
                     elseif($ValueOfDashMarkType=='GradeDesc'){
                         $ArrOfFinalObtMarks[]="<b>".$ArrGradeDesc[$SingleDashChildEsIdValue]."</b>";
                     }
                     elseif($ValueOfDashMarkType=='GradeName'){
                         $ArrOfFinalObtMarks[]="<b>".$ArrGradeName[$SingleDashChildEsIdValue]."</b>";
                     }
                     elseif($ValueOfDashMarkType=='GradePoints'){
                         $ArrOfFinalObtMarks[]="<b>".$ArrGradePoints[$SingleDashChildEsIdValue]."</b>";
                     }
                     elseif($ValueOfDashMarkType=='SubjectCredit'){
                         if($SingleDashChildEsId=='G-Credit'){
                             $SingleDashChildEsIdValue="G".$SingleDashChildEsIdValue;
                         }
                         elseif($SingleDashSeqIdssss=='S-Credit'){
                             $SingleDashChildEsIdValue="S".$ArrOfGroupEsIdssss[$DashIndex];
                         }
                         $ArrOfFinalObtMarks[]="<b>".$ArrOfSubjectCredits[$SingleDashChildEsIdValue]."</b>";
                     }
                 }
            }
            elseif(in_array($SingleDashEsIdsssss,$ArrOfPassedEsId))
            {
                $ArrOfFinalObtMarks[]=$ExemptVar;
                $ArrOfBackgroundsss[]='';
            }
        }

        unset($PartLevelMarks);
        $PartLevelMarks=$ArrOfMarksInfo[$EfId.'_4'];
        $PartLevelMarks=json_decode($PartLevelMarks,true);
        $EfPartObtMarks=$PartLevelMarks['MarksObt'];
        $EfPartMaxMarks=$PartLevelMarks['MarksTot'];
        $EfPartPercent=$PartLevelMarks['Percent'];
        ?>
        <tr <?php echo $TrStyle; ?>>
            <td style="text-align:center;vertical-align:middle;" ><? echo "<font color='blue'><b>".++$Counter."</b></font>"; ?></td>
            <?php if($ModeOfData=='All'){
            ?>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$EfCgCode."</b></font>"; ?></td>
            <?php
            } ?>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$StudentName."</b></font>"; ?></td>
            <?php if(PARAM_CONFIG_MODE=='MGM'){?>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$Father."</b></font>"; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$Mother."</b></font>"; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$BirthDate."</b></font>"; ?></td>
            <?php } ?>
            <td style="text-align:center;vertical-align:middle;mso-number-format:'@';"><? echo "<font color='blue'><b>".$EfRollNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;mso-number-format:'@';"><? echo "<font color='blue'><b>".$PROV_PRN_IDENTIFIER.$RgNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font color='blue'><b>".$Sex."</b></font>"; ?>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font color='blue'><b>".$IsRevalStud."</b></font>"; ?>
            <td style="text-align:center;vertical-align:middle;">-</td>
            <? for($i=0; $i<$TotalColumns; $i++) {?> <td nowrap <? echo $ArrOfBackgroundsss[$i]; ?> style="text-align:center;border:2px solid rgba(0,0,0,0.87)"><? echo $ArrOfFinalObtMarks[$i]; ?></td><?}?>
            <?php
            if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
            ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfObtMarks2." / ".$EfMaxMark2; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfPC2; ?></td>
            <!-- <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfSGPI2; ?></td> -->
            <?php
            }
            if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS' or PARAM_CONFIG_MODE=='SSUHS')
            {
            ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfPartObtMarks." / ".$EfPartMaxMarks; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfPartPercent; ?></td>
            <?php
            }  
            ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfObtMarks." / ".$EfMaxMark; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfPC; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfCGPA; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfGrdPtsCgpa; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfObtCredits."/".$EfCredits; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfSGPI; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfGrdPts; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfGraceMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfSubGrace; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfThfMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;" nowrap><? echo $EfResult." ".$AtKtStatus; ?></td>
            <td style="text-align:center;vertical-align:middle;" nowrap><? echo $EfSrNo; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><?
            
            unset($ArrEfRuleRem);
            unset($GraceApplied);
            $ArrEfRuleRem=array_filter(array_unique(explode("|",$EfRuleRem)));
            
            foreach($ArrEfRuleRem as $SingleEfRuleRem)
            {
                $SingleEfRuleRem="|".$SingleEfRuleRem."|";
                if(in_Array($SingleEfRuleRem,$ArrOrdinanceCode))
                {
                    $OrdinanceName=$ArrOrdinanceName[array_search($SingleEfRuleRem,$ArrOrdinanceCode)];
                    $OrdinanceSymbol=$ArrOrdinanceSymbol[array_search($SingleEfRuleRem,$ArrOrdinanceCode)];
                }
                $GraceApplied=$GraceApplied.$OrdinanceName ."". $OrdinanceSymbol." ";
            }
            if($EfGraceMarks!= 0){
                echo $GraceApplied;
             }
            ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><?  
                $ArrEfAction=array('','0');
                if(!in_array($EfAction,$ArrEfAction))
                {  
                    echo $ArrCdDesc[array_search($EfAction,$ArrCdId)]; 
                }  ?>
            </td>
            
        </tr>
        <?
    }
    ?>
</table>
<br>
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead  border='1'>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" colspan='3'>Subject Failed Analysis</th>
        </tr>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Sr No.</th>
            <th nowrap style="text-align:left;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Subject Name Name</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Count</th>
        </tr>
    </thead>
    <tbody>
    <?
    $counts = array_count_values($ArrOfCountFailedEsId);
    foreach($EsIdForGrandTot as $GrandTotKey => $SingleEsIdForPassFail)
    {
       ?>
       <tr>
            <td style="text-align:center;"><? echo ++$Count; ?></td>
            <td style="text-align:left;"><? echo $ArrayOfEsName[$GrandTotKey]; ?></td>
            <td style="text-align:center;"><? echo $counts[$SingleEsIdForPassFail]; ?></td>
       </tr>
        <?
    }
    ?>
    </tbody>
</table>
<br>
<table id="myTable" border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <thead  border='1'>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;" colspan='3'>Subject Wise Failure</th>
        </tr>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Sr No.</th>
            <th nowrap style="text-align:left;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Number of Subjects</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;">Count</th>
        </tr>
    </thead>
    <tbody>
    <?
    $FailCount = array_count_values($ArrayOfFailedSubCount);
    foreach($EsIdForGrandTot as $GrandTotKey => $SingleEsIdForPassFail)
    {
       ?>
       <tr>
            <td style="text-align:center;"><? echo ++$Counts; ?></td>
            <td style="text-align:left;"><? echo "Failed In ".$Counts." Subjects"; ?></td>
            <td style="text-align:center;"><? echo $FailCount[$Counts]; ?></td>
       </tr>
        <?
    }
    ?>
    </tbody>
</table>
<?php
if(PARAM_CONFIG_MODE=="MGM")
{
    ?>
    <br><br>
    <table border='1' class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
        <tr nowrap>
            <td colspan="3" style="text-align:center;">Verified by</td>
            <td colspan="3" style="text-align:center;">Controller of Examinations</td>
            <td colspan="3" style="text-align:center;">Pro-Vice Chancellor</td>
            <td colspan="3" style="text-align:center;">Vice Chancellor</td>
        </tr>
    </table>
    <?php
}
?>
<br>