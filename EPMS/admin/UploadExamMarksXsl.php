<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=UploadExamMarksData.xls");  
header("Pragma: no-cache");  
header("Expires: 0");

ini_set('max_execution_time', 99999990);
require_once("../shared/shared_files.php");
require_once("../shared/BarcodeFunctions.php");
$login_id=$_SESSION['login_id'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
extract($_POST);
$CgId=$_SESSION['CgId'];
$DataMode=$_GET['DataMode'];
$MarksEntryMode=$_GET['MarksEntryMode'];
$DataModeCaption="Regular & Repeater";
if($DataMode=='R'){
    $DataModeCaption="Regular";
}elseif($DataMode=='X'){
    $DataModeCaption="Repeater";
}
if (PARAM_CONFIG_MODE=='BATU') { $SeatNoTitle = 'Unique no.'; }
else{ $SeatNoTitle = 'Seat no.'; }

$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);
$ShId=GetShId($sel_session,$ExmId,$EmId);
if($_SESSION['CgId']==""){
    $CgId=$sel_college;
}

$SqlExamSub="select EsPassMarks, EsMaxMarks, EsThPr as HeadFor from ExamSub where EsId='$EndOfSeq' limit 1";
$ResExamSub=fexecute($SqlExamSub);
$DataExamSub=farray_fetch($ResExamSub);
extract($DataExamSub);

$CgName=get_val("select CgName from Colleges where CgId='$CgId' limit 1","CgName");
$SubjectName="";
if($sel_subject!="")
{
    $SqlSubjectMaster="select EsCode, EsName, EsConfig from ExamSub where EsId='$sel_subject' limit 1";
    $ResSubjectMaster=fexecute($SqlSubjectMaster);
    $GetSubjectMaster=farray_fetch($ResSubjectMaster);
    extract($GetSubjectMaster);
    //$EsName=get_val("select EsName from ExamSub where EsId='$sel_subject' limit 1","EsName");
    $SubjectName=$EsName;
    if($SelPart!="")
    {
        $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelPart' limit 1","EsThPr");
        $EsName=get_val("select CdDesc from codes where CdType='part' and CdCode='$EsThPr' limit 1","CdDesc");
        $SubjectName=$SubjectName." | ".$EsName;
        if($SelHead!="")
        {
            $EsThPr=get_val("select EsThPr from ExamSub where EsId='$SelHead' limit 1","EsThPr");
            $EsName=get_val("select CdDesc from codes where CdType='EHIH' and CdCode='$EsThPr' limit 1","CdDesc");
            $SubjectName=$SubjectName." | ".$EsName;
            if($SelPaper!="")
            {
                $EsName=get_val("select EsName from ExamSub where EsId='$SelPaper' limit 1","EsName");
                $SubjectName=$SubjectName." | ".$EsName;
                if($SelSection!="")
                {
                    $EsName=get_val("select EsName from ExamSub where EsId='$SelSection' limit 1","EsName");
                    $SubjectName=$SubjectName." | ".$EsName;
                    if($SelSubSection!="")
                    {
                        $EsName=get_val("select EsName from ExamSub where EsId='$SelSubSection' limit 1","EsName");
                        $SubjectName=$SubjectName." | ".$EsName;
                    }
                }
            }
        }
    }
}
?>
<html>
<head>
</head>
<body>
<?
$ChildEsId=GetChildEsId($EndOfSeq);
$GetInsStuMarksParentId=GetInsStuMarksParentId($sel_session, $ExmId, $EmId, $sel_subject, $ChildEsId, $ChildSeq, $Mode, $EsMaxMarks);
//$GetPlTemplate=get_val("select ChkAppId from ChkAppMarksHead where EsIdComb='$ChildEsId' and EmId='$EmId' limit 1","ChkAppId");

if($MarksEntryMode=='AllCollege'){
    $AllCollegeCondition="";
    $AllCollegeCondition1="";
    $CgName="All Colleges";
}
elseif($MarksEntryMode!='AllCollege'){
    $AllCollegeCondition=" and b.EfCgId='$CgId'";
    $AllCollegeCondition1=" and EfCgId='$CgId'";
}

//show all the heads if candidate failed as subject level setting
$DecodedEsConfig=json_decode($EsConfig);
$DontMarkFailIfAbsent=$DecodedEsConfig[0]->DontMarkFailIfAbsent;
$AppearAllHeadIfFailAtSubject=$DecodedEsConfig[0]->AppearAllHeadIfFailAtSubject;

if(MARKS_FAIL_LEVEL=='HEAD' and $AppearAllHeadIfFailAtSubject!=1)
{
    $SqlExmFormData="select RgNo as FRgNo, ExmId as FExmId from CtStuMarksMaster where RgNo IN (select EfRgId from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' and EfCgId='$CgId' and EfAprEsId like '%|$sel_subject|%') and ExmSrNo<'$ExmSrNo' and ChildEsId='$ChildEsId' and PassFailStat='1'";
    $ResExmFormData=fexecute($SqlExmFormData);
    while($GetExmFormData=farray_fetch($ResExmFormData))
    {
        extract($GetExmFormData);
        $ArrOfAlreadyPassed[$FRgNo]=$FRgNo;
        $ArrOfAlreadyPassedExmId[$FRgNo]=$FExmId;
    }

    $SqlExamSubPart="select EsPassMarks as EsPassMarksPart from ExamSub where EsId='$SelPart' limit 1";
    $ResExamSubPart=fexecute($SqlExamSubPart);
    $DataExamSubPart=farray_fetch($ResExamSubPart);
    extract($DataExamSubPart);

    //code to bring candidates for marks entry if they are failed in higher head and passed in lower head
    $ParentFailArrChildEsIdExplode=array_filter(explode("|",$ChildEsId));
    $HigherIndex=sizeof($ParentFailArrChildEsIdExplode);

    if($HigherIndex==3){
        if($EsPassMarksPart>0){
            $ParentFailArrChildEsIdExplode=array_filter(explode("|",$ChildEsId));
            $HigherIndex=sizeof($ParentFailArrChildEsIdExplode);

            foreach($ParentFailArrChildEsIdExplode as $EachHeadIndex => $EachHead){
                if($EachHeadIndex!=1 and $EachHeadIndex!=$HigherIndex){
                    $ParentFailArrOfChildEsId[]=GetChildEsId($EachHead);
                }
            }

            $SqlCheckMarks="select RgNo as DRgNo, ExmId as DExmId, PassFailStat as DPassFailStat from CtStuMarksMaster where ExmSrNo<'$ExmSrNo' and ChildEsId in ( '" . implode($ParentFailArrOfChildEsId, "', '") . "' ) and RgNo in ( '" . implode($ArrOfAlreadyPassed, "', '") . "' )";
            $ResCheckMarks=fexecute($SqlCheckMarks);
            while($GetCheckMarks=farray_fetch($ResCheckMarks))
            {
                extract($GetCheckMarks);
                if($ArrOfAlreadyPassedExmId[$DRgNo]==$DExmId and $DPassFailStat==0){
                    unset($ArrOfAlreadyPassed[$DRgNo]);
                }
            }
        }
    }
}

$RegularRepeaterCond="";
if(PARAM_CONFIG_MODE=='HBSU')
{
    $RegularRepeaterCond=" and b.EfCate='$DataMode'";
}

if($DataMode=='')
{
    $RegularRepeaterCond="";
}

$SqlBarcodeSheet="select b.EfCgCode, b.EfRgId, b.EfRollNo, b.EfFormNo from CtStuWrkFlwElgMaster as a inner join ExamForms as b on a.RgNo=b.EfRgId and a.EmId=b.EfEmId and a.ExmId=b.ExmId where  a.ExmId='$ExmId' and EfEmId='$EmId' and b.ExmId='$ExmId' $AllCollegeCondition and a.WrkFlwId='5' and b.EfAprEsId like '%|$sel_subject|%' and a.AfId=b.AfId and a.RgNo NOT IN ( '" . implode($ArrOfAlreadyPassed, "', '") . "' ) and a.ElgStat='1' $RegularRepeaterCond order by b.EfCgId, b.EfRgId";
$ResBarcodeSheet=fexecute($SqlBarcodeSheet);
$HeaderColspan=10;

//covid
//query to fetch internal marks ...
// $InternalId=get_val("select EsId from ExamSub where EsType='E' and EsThPr='IN' and EsPSubId='$sel_subject' and EsParent='$sel_subject' and EntryStat='1' limit 1","EsId");
// $PipeInternalId=GetChildEsId($InternalId);
//covid
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><? echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <? echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Subject Code : <? echo $EsCode; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Subject : <? echo $SubjectName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">College : <? echo $CgName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Student Type : <? echo $DataModeCaption; ?></th></tr>
</table>
<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th style="text-align:center;">Sr.No.</th>
            <th style="text-align:left;">Student Name</th>
            <th style="text-align:center;">PR No.</th>
            <th style="text-align:center;"><?php echo $SeatNoTitle; ?></th>
            <th style="text-align:center;">Unique Key1</th>
            <th style="text-align:center;">Unique Key2</th>
            <th style="text-align:center;">Passing Marks</th>
            <th style="text-align:center;">Total Marks</th>
            <th style="text-align:center;">Obtained Marks</th>
            <th style="text-align:center;">College Code</th>
        </tr>
    </thead>
    <tbody>
        <?
        while($DataBarcodeSheet=farray_fetch($ResBarcodeSheet))
        {
            extract($DataBarcodeSheet);
            //$StudName=get_val("select concat(Name,' ',Father,' ',CfLastName) as FullName from icrregnforms where RgNo='$EfRgId' limit 1","FullName");
            $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName,CfIsProv from icrregnforms where RgNo='$EfRgId' limit 1";
            $ResQueryicrregnforms=fexecute($Queryicrregnforms);
            $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
            $StudName=$DataQueryicrregnforms['FullName'];
            $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
            $PROV_PRN_IDENTIFIER='';
            
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
            $Key=encode('0', $GetInsStuMarksParentId, $EfFormNo, '1');

            //covid
            /* $ArrOfMsc=['10','11','12','13','14','15','16','17','18'];
            $ArrOfBsc=['2','3','7'];
            $ArrOfMcom=['21','8'];
            $ArrOfBbiBms=['5','6'];
            $ArrOfBA=['9'];
            $ArrOfBEd=['20'];
            if(in_array($sel_course,$ArrOfMsc) and $ExmId=='2')
            {
                //query to get percentage
                $Percentage=get_val("select EfPc from ExamForms where EfRgId='$EfRgId' and EfEmSrNo='1' and ExmId='4' order by EfId desc limit 1","EfPc");
                $Percentage=round($Percentage);

                //$FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");
                $FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");

                if($FetchInternalMarks<0)
                {
                    $FetchInternalMarks=0;
                }

                if($HeadFor=="PR" and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks=round($Percentage/2);
                }
                elseif($HeadFor=="TH" and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks1=round((10*$FetchInternalMarks)/40);
                    $CovidMarks2=round($Percentage/2);
                    $CovidMarks=$CovidMarks1+$CovidMarks2;
                }
            }
            elseif(in_array($sel_course,$ArrOfBsc) and $ExmId=='2')
            {
                //query to get percentage
                $Percentage=get_val("select EfPc from ExamForms where EfRgId='$EfRgId' and EfEmSrNo='1' and ExmId='4' order by EfId desc limit 1","EfPc");
                $Percentage=round($Percentage);

                //$FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");
                $FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");

                if($FetchInternalMarks<0)
                {
                    $FetchInternalMarks=0;
                }

                if($HeadFor=="PR" and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks=round(30*$Percentage/100);
                }
                elseif($HeadFor=="TH" and $EsMaxMarks=='50' and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks1=round((15*$FetchInternalMarks)/20);
                    $CovidMarks2=round((35*$Percentage)/100);
                    $CovidMarks=$CovidMarks1+$CovidMarks2;
                }
				elseif($HeadFor=="TH" and $EsMaxMarks=='80' and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks1=round((30*$FetchInternalMarks)/20);
                    $CovidMarks2=round((50*$Percentage)/100);
                    $CovidMarks=$CovidMarks1+$CovidMarks2;
                }
            }
            elseif(in_array($sel_course,$ArrOfMcom) and $ExmId=='2')
            {
                //query to get percentage
                $Percentage=get_val("select EfPc from ExamForms where EfRgId='$EfRgId' and EfEmSrNo='1' and ExmId='4' order by EfId desc limit 1","EfPc");
                $Percentage=round($Percentage);

                //$FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");
                $FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");

                if($FetchInternalMarks<0)
                {
                    $FetchInternalMarks=0;
                }

                if($HeadFor=="TH" and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks1=round((10*$FetchInternalMarks)/40);
                    $CovidMarks2=round($Percentage/2);
                    $CovidMarks=$CovidMarks1+$CovidMarks2;
                }
            }
            elseif(in_array($sel_course,$ArrOfBbiBms) and $ExmId=='2')
            {
                //query to get percentage
                $Percentage=get_val("select EfPc from ExamForms where EfRgId='$EfRgId' and EfEmSrNo='1' and ExmId='4' order by EfId desc limit 1","EfPc");
                $Percentage=round($Percentage);

                //$FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");
                $FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");

                if($FetchInternalMarks<0)
                {
                    $FetchInternalMarks=0;
                }

                if($HeadFor=="TH" and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks1=round($FetchInternalMarks);
                    $CovidMarks2=round($Percentage/2);
                    $CovidMarks=$CovidMarks1+$CovidMarks2;
                }
            }
            elseif(in_array($sel_course,$ArrOfBA) and $ExmId=='2')
            {
                //query to get percentage
                $Percentage=get_val("select EfPc from ExamForms where EfRgId='$EfRgId' and EfEmSrNo='1' and ExmId='4' order by EfId desc limit 1","EfPc");
                $Percentage=round($Percentage);

                //$FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");
                $FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");

                if($FetchInternalMarks<0)
                {
                    $FetchInternalMarks=0;
                }

                if($HeadFor=="TH" and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks1=round((30*$FetchInternalMarks)/20);
                    $CovidMarks2=round($Percentage/2);
                    $CovidMarks=$CovidMarks1+$CovidMarks2;
                }
            }
            elseif(in_array($sel_course,$ArrOfBEd) and $ExmId=='2')
            {
                //query to get percentage
                $Percentage=get_val("select EfPc from ExamForms where EfRgId='$EfRgId' and EfEmSrNo='1' and ExmId='4' order by EfId desc limit 1","EfPc");
                $Percentage=round($Percentage);

                //$FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where ExmId='$ExmId' and EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");
                $FetchInternalMarks=get_val("select ObtMarks from CtStuMarksMaster where EsId='$sel_subject' and ChildEsId='$PipeInternalId' and RgNo='$EfRgId' and EntryFlag='E' Order by MarksId desc limit 1","ObtMarks");

                if($FetchInternalMarks<0)
                {
                    $FetchInternalMarks=0;
                }

                if($HeadFor=="TH" and $FetchInternalMarks>=0)
                {
                    //code to calculate practical marks
                    $CovidMarks1=round((10*$FetchInternalMarks)/40);
                    $CovidMarks2=round($Percentage/2);
                    $CovidMarks=$CovidMarks1+$CovidMarks2;
                }
            }

            if($CovidMarks<0)
            {
                $CovidMarks=0;
            }

            if($CovidMarks>$EsMaxMarks)
            {
                $CovidMarks=$EsMaxMarks;
            } */
            //covid
        ?>
        <tr style="margin-top:10;margin-bottom:10;">
            <td style="text-align:center;"><? echo ++$Counter; ?></td>
            <td style="text-align:left;"><? if(PARAM_CONFIG_MODE!='BATU'){ echo $StudName; } else { echo "-"; }?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$EfRgId;?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $EfRollNo;?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $EndOfSeq;?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo "`".$Key;?></td>
            <td style="text-align:center;"><? echo $EsPassMarks;?></td>
            <td style="text-align:center;"><? echo $EsMaxMarks;?></td>
            <td style="text-align:center;"><? echo $CovidMarks; ?></td>
            <td style="text-align:center;"><? echo $EfCgCode; ?></td>
        </tr>
        <? } ?>
    </tbody>
</table>
</body>
</html>