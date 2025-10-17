<?
ini_set('max_execution_time', '30000'); //300 seconds = 5 minutes
ini_set('display_errors', 0);
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','LEGAL-L','','',5,5,60,25,10,10);
$mpdf->SetDisplayMode('fullpage');
$mpdf->useSubstitutions = false; 
$mpdf->simpleTables = true;

extract($_POST);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}
$AcadSesName=GetSnName($sel_session);
$ExmName=GetExmName($ExmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName('Courses',$sel_course);
$BrName=GetMasterName('branch',$sel_branch);
$EmName=GetMasterName('Exams',$EmId);
$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1",'CgName');
$ExmSrNo=GetExmSrNo($ExmId);

if(NAAC_CAPTION=='True')
{
   $NaacDesc= NaacCaption($sel_session); 
}
$header='
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td align="center"><img src="'.UNIVERSITY_LOGO.'" height="08%" width="08%" /></td>
    <td align="center"><h3>'.UNIVERSITY_NAME_HALLTICKET.'</h3><h5>'.$NaacDesc.'</h5><br><h4>'.$CgName.'</h4><br><h4>Marks Dashboard</h4></td>
</tr>
</tbody>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
<tbody>
<tr>
    <td width="20%" ><b>Academic Year: </b>'.$AcadSesName.'</td>
    <td width="30%" ><b>Name Of Examination: </b>'.$ExmName.'</td>
</tr>
<tr>
    <td width="30%" ><b>Faculty: </b>'.$FacName.'</td>
    <td width="50%" ><b>Course: </b>'.$CoName.'</td>    
</tr>
<tr>
    <td><b>Branch: </b>'.$BrName.'</td>
    <td><b>Exam : </b>'.$EmName.'</td>
</tr>
</tbody>
</table>
';
$mpdf->SetHTMLHeader($header);

$footer='
<table width="100%" style="border:0px !important;">
    <tr>
        <td width="33.33%" align="left" style="font-size:12px !important; border:0px;">Print Date:'.$TimeStamp.'</td>
        <td width="13.33%"  style="font-size:12px; border:0px !important; text-align:center;">&nbsp;&nbsp;Page {PAGENO} of {nb}</td>
    </tr>
</table>
';
$mpdf->SetHTMLFooter($footer);

//to get the prn no of revaluation applied students
$SqlRevalReqRgNo="select RgNo from CtStuRevalRequest where ExmId='$ExmId' and EmId='$EmId' and EntryStat='1' and EntryFlag='E'";
$ResRevalReqRgNo=fexecute($SqlRevalReqRgNo);
while($GetRevalReqRgNo=farray_fetch($ResRevalReqRgNo))
{
    extract($GetRevalReqRgNo);
    $ArrOfRevalRgNo[]=$RgNo;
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
$EsIdGrp="SELECT EsId as GrpEsId FROM `ExamSub` where EsEmId='$EmId' and EsStrId='$sel_branch' and (EsOpCode like '%|$GrpNameSelect|%' or EsOpcode='' or EsOpCode like '||') and EntryStat=1 and EsType='S'";
$ResGrp=fexecute($EsIdGrp);
while($GetGrpSub=farray_fetch($ResGrp))
{
    $InsertEsId[]=$GetGrpSub['GrpEsId'];
}
//query to bring elective subjects
$SqlEleSub="select EsId from ExamSub where EsEmId='$EmId' and EsType='S' and  EsId In ( '" . implode($InsertEsId, "', '") . "' ) and EsOpCode!='' ";
$ResEleSub=fexecute($SqlEleSub);
while($GetEleSub=farray_fetch($ResEleSub))
{
    $ArrOfElectiveEsId[]=$GetEleSub['EsId'];
}

//query to bring subjects
$GetRecentExmSrNo=get_val("select ExmSrNo from CtMarksDashSeq where ExmSrNo<='$ExmSrNo' and EmId='$EmId' order by Id desc limit 1","ExmSrNo");

$GetAtKtId=get_val("select Id from CtExmElgMaster where WrkFlwId='2' and CondEmId='$EmId' and CondId='3' and ExmSrNo<='$ExmSrNo' and EntryStat='1' order by Id desc limit 1","Id");

$SqlAtKtCrit="select CondCriteria, CondValue from CtExmElgMaster where Id='$GetAtKtId' limit 1";
$ResAtKtCrit=fexecute($SqlAtKtCrit);
$GetAtKtCrit=farray_fetch($ResAtKtCrit);
extract($GetAtKtCrit);

$ExmValOperator=get_val("select CdCode from codes where CdId='$CondCriteria' and CdType='OPRTR' limit 1","CdCode");

$SqlMarksDahsSeq="select EsId, Caption, MaxMarks, MinMarks, HeadId, MarkType from CtMarksDashSeq where ExmSrNo='$GetRecentExmSrNo' and EmId='$EmId' and DashSeqId!='0' and  EsId In ( '" . implode($InsertEsId, "', '") . "' ) order by DashSeqId";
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
?>
<table border="1" width="100%" style="border-collapse:collapse;font-size:12px">
        <thead>
        <tr>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Sr No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Student Name</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Seat No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>PR No.</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Gender</th></th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Reval</th></th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" >Subject Name: </th>
            <? foreach($ArrayOfEsName as $PartKey => $SubjectNames) {?> <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87)" colspan='<? echo $ArrayOfSubColSpan[$PartKey]; ?>'> <? echo $SubjectNames; ?> </th> <?}?>
            <?php
            if(PARAM_CONFIG_MODE=='MGM')
            {
            ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Appear Grand Total</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Appear Percentage </th>
            <?php
            }
            if (PARAM_CONFIG_MODE == 'MGM' or PARAM_CONFIG_MODE == 'MUHS' or PARAM_CONFIG_MODE == 'SSUHS' or PARAM_CONFIG_MODE=='DMIMS') {
            ?>
            <th nowrap
                style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';"
                rowspan='3'>Part Grand Total</th>
            <th nowrap
                style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';"
                rowspan='3'>Part Percentage </th>
            <?php
            }   
            if(PARAM_CONFIG_MODE!='BATU' OR PARAM_CONFIG_MODE!='GTU')
            { 
            ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Grand Total</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Percentage </th>
            <?php 
            } 
            ?>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>CGPI</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Obtained Credits </th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>SGPI </th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Grade </th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>NSS / NCC Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>THF Grace Marks</th>
            <th nowrap style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';" rowspan='3'>Result</th>
            <th nowrap
                style="text-align:center;border:2px solid rgba(0,0,0,0.87);vertical-align:middle;mso-number-format:'@';"
                rowspan='3'>Attempt Count</th>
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
    $SqlAdmnsn="select a.AdmEsId,a.RgNo from CtAdmsnForm as a inner join ExamForms as b on a.RgNo=b.EfRgId and a.EmId=b.EfEmId where b.EfEmId='$EmId' and b.ExmId='$ExmId'";
    $ResAdmnsn=fexecute($SqlAdmnsn);
    while ($AdmData=farray_fetch($ResAdmnsn)) 
    {   
        unset($ArrOfAdmEsId);
        $ArrOfAdmEsId=array_unique(array_filter(explode("|",$AdmData['AdmEsId'])));
        if (sizeof($InsertEsId)==sizeof($ArrOfAdmEsId)) 
        {
            $ExcludeRgNoFromDashBoard="False";
            foreach ($InsertEsId as $Groupkey => $GroupEsId) 
            {
                if (!in_array($GroupEsId, $ArrOfAdmEsId) and $ExcludeRgNoFromDashBoard=="False") 
                {
                    $ExcludeRgNoFromDashBoard="True";
                }
            }

            if ($ExcludeRgNoFromDashBoard!="True") 
            {
                $ArrOfGroupRgNo[]=$AdmData['RgNo'];
            }
        }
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
   //$SqlStudList="select a.RgNo, a.AfId, a.Extra1, b.EfRollNo, b.EfRemark, b.EfThfMarks, b.EfFailEsCount, b.EfObtMarks, b.EfResult, b.EfPC, b.EfAprEsId, b.ResProStat, b.EfMaxMark, c.AdmEsId, b.EfRuleRem, b.EfGraceMarks, b.EfAction, b.EfSubGrace, b.EfSGPI, b.EfGrdPts, b.EfPress, b.EfMaxMark2, b.EfObtMarks2, b.EfPC2 from CtStuWrkFlwElgMaster as a inner join ExamForms as b inner join CtAdmsnForm as c on  a.RgNo=b.EfRgId and a.RgNo=c.RgNo and a.EmId=c.EmId where a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and a.RgNo=b.EfRgId and a.ExmId=b.ExmId and a.RgNo in ( '" . implode($ArrOfGroupRgNo, "', '") . "' ) order by EfRollNo order by EfRollNo";
  $SqlStudList="select a.RgNo, a.AfId, a.Extra1, b.EfRollNo, b.EfRemark, b.EfThfMarks, b.EfFailEsCount, b.EfObtMarks, b.EfResult, b.EfPC, b.EfAprEsId, b.ResProStat, b.EfMaxMark, c.AdmEsId, b.EfRuleRem, b.EfGraceMarks,b.EfAction,b.EfSubGrace, b.EfSGPI,b.EfSGPI2, b.EfGrdPts, b.EfPress, b.EfMaxMark2, b.EfObtMarks2, b.EfPC2, b.EfCGPA, b.EfSrNo, b.EfObtCredits, b.EfCredits from CtStuWrkFlwElgMaster as a inner join ExamForms as b inner join CtAdmsnForm as c on  a.RgNo=b.EfRgId and a.RgNo=c.RgNo and a.EmId=c.EmId where a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ElgStat=1 and  a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$CgId' and a.RgNo=b.EfRgId and a.ExmId=b.ExmId and a.RgNo in ( '" . implode($ArrOfGroupRgNo, "', '") . "' ) order by EfRollNo";
    $ResStudList=fexecute($SqlStudList);
    while($GetStudList=farray_fetch($ResStudList))
    {
        extract($GetStudList);

        $AtKtStatus="";
        if($EfPress=='ATKT' and PARAM_CONFIG_MODE=='KKSU')
        {
            $AtKtStatus=" ( Failed ATKT ) ";
        }

        if($EfObtMarks=='-11')
        {
            $EfObtMarks="<font color='red'><b>AB</b></font>";
        }

        // if($EfResult!='P')
        // {
        //     $EfSGPI='-';
        //     $EfGrdPts='-';
        // }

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
        elseif (PARAM_CONFIG_MODE == "MGM") {
            if ($EfResult == 'P') {
                $EfResult = "Pass";
            } elseif ($EfResult == 'F') {
                $EfResult = "<p class='color-red'>Fail</p>";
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
        

        $Sqlicr="select $NameColumns as Name, Sex, CfIsProv from ". TABLE_ICRREGN ." where RgNo='$RgNo' and CfCoId='$sel_course' limit 1";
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
        
        $SqlMarks="select ObtMarks, Grace, ThfMarks, SGrace, EsId, ChildEsId, ChildSeq, PassFailStat, MarksId, ExmId, ExmSrNo as MarksExmSrNo from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and RgNo='$RgNo' and EmId='$EmId' and ChildEsId In ( '" . implode($ArrOfDashChildEsId, "', '") . "' ) and EsId In ( '" . implode($ArrOfEsIdssssssss, "', '") . "' ) and ChildSeq In ( '" . implode($ArrOfChildSeqsssss, "', '") . "' ) order by MarksId desc";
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
                $ArrOfObtMarks[]="<font><b>".$ExemptVar."</b></font>";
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
                $ArrOfFinalObtMarks[]=$ExemptVar;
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
                $ArrOfFinalObtMarks[]=$ExemptVar;
                $ArrOfBackgroundsss[]='';
            }
        }
        ?>
        <tr>
            <td style="text-align:center;vertical-align:middle;" ><? echo "<font color='blue'><b>".++$Counter."</b></font>"; ?></td>
            <td nowrap style="text-align:left;vertical-align:middle;" ><? echo "<font color='blue'><b>".$StudentName."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;mso-number-format:'@';"><? echo "<font color='blue'><b>".$EfRollNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;mso-number-format:'@';"><? echo "<font color='blue'><b>".$PROV_PRN_IDENTIFIER.$RgNo."</b></font>"; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font color='blue'><b>".$Sex."</b></font>"; ?>
            <td style="text-align:center;vertical-align:middle;"><? echo "<font color='blue'><b>".$IsRevalStud."</b></font>"; ?>
            <td style="text-align:center;vertical-align:middle;">-</td>
            <? for($i=0; $i<$TotalColumns; $i++) {?> <td nowrap <? echo $ArrOfBackgroundsss[$i]; ?> style="text-align:center;border:2px solid rgba(0,0,0,0.87)"><? echo $ArrOfFinalObtMarks[$i]; ?></td><?}?>
            <?php
            if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS')
            {
            ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfObtMarks2." / ".$EfMaxMark2; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfPC2; ?></td>
            <!-- <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfSGPI2; ?></td> -->
            <?php
            }

            if(PARAM_CONFIG_MODE=='MGM' or PARAM_CONFIG_MODE=='MUHS')
            {
            ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfPartObtMarks." / ".$EfPartMaxMarks; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfPartPercent; ?></td>
            <?php
            }  
            if(PARAM_CONFIG_MODE!='BATU' OR PARAM_CONFIG_MODE!='GTU')
            { 
            ?>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfObtMarks." / ".$EfMaxMark; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfPC; ?></td>
            <?php 
            } 
            ?>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfCGPA; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfObtCredits."/".$EfCredits; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfSGPI; ?></td>
            <td nowrap style="text-align:center;vertical-align:middle;"><? echo $EfGrdPts; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfGraceMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfSubGrace; ?></td>
            <td style="text-align:center;vertical-align:middle;"><? echo $EfThfMarks; ?></td>
            <td style="text-align:center;vertical-align:middle;" nowrap><? echo $EfResult." ".$AtKtStatus; ?></td>
            <td style="text-align:center;vertical-align:middle;" nowrap>
                <? echo $EfSrNo; ?>
            </td>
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
            echo $GraceApplied;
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
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>