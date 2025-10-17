<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$EfId=base64_decode($_REQUEST['A']);
$ArrEfRuleRem=array('','0');
$SqlExmForm="select SnNo, SnSrNo, ExmSrNo, ExmId, EfRollNo, EfCgId, EfMaxMark, EfObtMarks, EfResult, AfId, EfEmId, EfGP_CR, EfSGPI, EfCate,EfRuleRem,EfRgId,EfCent,EfGraceMarks,EfGrdPts,EfStateNo from ExamForms where EfId='$EfId'";
$ResExmForm=fexecute($SqlExmForm);
$GetExmForm=farray_fetch($ResExmForm);
extract($GetExmForm);
$SnName=GetSnName($SnNo);
//$ExmName=GetExmName($ExmId);
$ExmName=get_val("select ExmName from CtDefExam where ExmId='$ExmId' limit 1","ExmName"); 
$EmName=GetEmName($EfEmId);
$ArrEfStateNo=explode("|",$EfStateNo);
$CfCoId=GetCfCoId($EfEmId);
$sel_faculty=get_val("SELECT CfFcId FROM `Courses` where CfCoId='$CfCoId' limit 1","CfFcId");
$DeclDate=get_val("SELECT DeclDate FROM `CtExmWrkFlwTrack` where ExmId='$ExmId' and EmId='$EfEmId' and WrkFlwId='7' order by Id desc limit 1","DeclDate");
$ExmHeldDate=get_val("SELECT DeclDate FROM `CtExmWrkFlwTrack` where ExmId='$ExmId' and EmId='$EfEmId' and WrkFlwId='1' order by Id desc limit 1","DeclDate");
$CoName=GetMasterName("Courses",$CfCoId);
$CfBrId=GetCfBrId($EfEmId);
$BrName=GetMasterName("branch",$CfBrId);
$ShId=GetShId($SnNo,$ExmId,$EfEmId);
if(empty($_SESSION['RgNo']))
{
    $RgNo=$EfRgId;
}
else{
    $RgNo=$RgNo;
}

$CoMarkList=get_val("select CoMarkList from Courses where CfCoId='$CfCoId' limit 1","CoMarkList");
$SqlGetParts="select CdCode from codes where CdType='part'";
$ResGetParts=fexecute($SqlGetParts);
while($DataGetParts=farray_fetch($ResGetParts))
{
    extract($DataGetParts);
    $ArrParts[]=$CdCode;
}


$QueryOrdinanceMaster="SELECT * FROM `OrdinanceMaster`";
$ResOrdinanceMaster=fexecute($QueryOrdinanceMaster);
unset($ArrOrdinanceCode);unset($ArrOrdinanceName);unset($ArrOrdinanceSymbol);unset($OrdinanceAbbre);
while($DataOrdinanceMaster=farray_fetch($ResOrdinanceMaster))
{
    extract($DataOrdinanceMaster);
    $ArrOrdinanceCode[]=$OrdinanceCode;
    $ArrOrdinanceName[]=$OrdinanceName;
    $ArrOrdinanceSymbol[]=$OrdinanceSymbol;
    $OrdinanceAbbre[]=$OrdinanceSymbol." : ". $OrdinanceName;
}

$StudentEsId=get_val("select AdmEsId from CtAdmsnForm where EmId='$EfEmId' and RgNo='$RgNo' limit 1","AdmEsId");
$ArrOfStudEsIds=array_filter(explode("|",$StudentEsId));

foreach($ArrOfStudEsIds as $SingleEsId)
{
    $SqlExamSub="select EsName,EsCode from ExamSub where EsId='$SingleEsId' and EsType='S' and EsEmId='$EfEmId' order by EsPrint limit 1";
    $ResSqlExamSub=fexecute($SqlExamSub);
    $DataResSqlExamSub=farray_fetch($ResSqlExamSub);
    extract($DataResSqlExamSub);
    $ArrEsName[]=$EsName;
    $ArrExamSubEsCode[]=$EsCode;
    $ArrOfStudEsId[]=$SingleEsId;
}
// for Subject Printing Sequence Wise
/*$SqlExamSub="select EsId,EsName,EsCode from ExamSub where EsId in ( '" . implode($ArrOfStudEsIds, "', '") . "' ) and EsType='S' and EsEmId='$EfEmId' order by EsPrint ASC";
$ResSqlExamSub=fexecute($SqlExamSub);
while($DataResSqlExamSub=farray_fetch($ResSqlExamSub))
{
    extract($DataResSqlExamSub);
    $ArrEsName[]=$EsName;
    $ArrExamSubEsCode[]=$EsCode;
    $ArrOfStudEsId[]=$EsId;
}*/

$CgName=get_val("select CgName from Colleges where CgId='$EfCgId' limit 1","CgName");
$CgCode=get_val("select CgCode from Colleges where CgId='$EfCgId' limit 1","CgCode");
$CenterName=get_val("select CgName from Colleges where CgId='$EfCent' limit 1","CgName");
$CenterCity=get_val("select TnName from Colleges where CgId='$EfCent' limit 1","TnName");
$CenterCode=get_val("select th_sr_no from CtAssiColgThEx where CgId='$EfCgId' and EntryStat='1' and Centre_type='TH' and ExmId='$ExmId' and SnNo='$SnNo' limit 1","th_sr_no");
//Fetch Student Data From 'icrregnforms' Table...
$SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as Name, Sex, uniq_id, ProfImg, SignImg, Mother, Father from icrregnforms where RgNo='$RgNo' limit 1";
$ResIcr=fexecute($SqlIcr);
$DataIcr=farray_fetch($ResIcr);
extract($DataIcr);
$CandidateName=$Name;
$Gender=get_val("select CdDesc from codes where CdType='SX' and CdCode='$Sex' limit 1","CdDesc");
if ($ProfImg=='') 
{
    $ProfImg=get_val("select StuProfFile from TabStuProfSign where StuUniqId='$uniq_id' and StuStat='1' and EntryStat='E' limit 1","StuProfFile");
}
$ProfilePath="../uploads/".$uniq_id."/".$ProfImg;
$SignPath="../uploads/".$uniq_id."/".$SignImg;
if(!file_exists($ProfilePath))
{
$ProfilePath="../uploads/NoImgProf.jpg";
}

if(!file_exists($SignPath))
{
$SignPath="../uploads/NoImgProf.jpg";
}
$ExmSrNo=GetExmSrNo($ExmId);
$MarkSheetId=get_val("select MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and EntryStat='1' limit 1","MarkSheetId");
$SqlMarkSheetMaster="select MarkSheetOrient from MarkSheetMaster where MarkSheetId='$MarkSheetId' limit 1";
$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
$GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster);
extract($GetMarkSheetMaster);
$PdfOrientation=get_val("select CdCode from codes where CdId='$MarkSheetOrient' and CdType='ORIEN' limit 1","CdCode");

if($EfCate=='R'){ $StudType='1';}
if($EfCate=='X'){ $StudType='0';}

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252',$PdfOrientation,'','',15,15,25,10,10,10,'L');
$mpdf->useSubstitutions = false; $mpdf->simpleTables = true;
// Define a Landscape page size/format by name
/*$mpdf=new mPDF('utf-8', 'A4-L');

// Define a page using all default values except "L" for Landscape orientation
$mpdf=new mPDF('','', 0, '', 15, 15, 16, 16, 9, 9, 'L');*/
$mpdf->SetDisplayMode('fullpage');
if(PARAM_CONFIG_MODE!="KKSU")
{
    $mpdf->setFooter("Result Date: $CurrentDate");
}
else{
    $mpdf->setFooter("");
}
?>
<html>
<head>
<style type="text/css">
    /*table thead tr {
        background-color:#d8d6d4;
    }*/
    table thead th, tbody th {
        font-size:8px;
        padding:3px !important;
        padding-left:05px !important;
        height: 30px;
    }
    table tbody td {
        font-size:10px;
        padding:2px !important;
        padding-left:05px !important;
    }
</style>
</head>
<body>
<?
if($CoMarkList=='2'){ $StatementLabel="Grade";}else{$StatementLabel="Marks";} 
if(SHOW_MARKSHEET_HEADER!='0')
{?>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="<? echo UNIVERSITY_LOGO; ?>" height="08%" width="08%" /></td>
                <td align="center" colspan="3"><h3><? echo UNIVERSITY_NAME_HALLTICKET."<br> ( State Central University u/s 3 of UGC Act, 1956 ) <br> Accredited by NAAC with 'A' Grade <br><br><h3>Statement of ".$StatementLabel." For ".$CoName." in ".$ExmName."</h3>";?></h3>
                </td>      
            </tr>
        </tbody>
    </table><?
}
else
{ 
    if ($ExmHeldDate!='0000-00-00') 
    {
        $time=strtotime($ExmHeldDate);
        $month=date("F",$time);
        $year=date("Y",$time);
    }else{$ExmHeldDate="";}
    ?>  
    <h4 style="text-align: center">Statement of <? echo $StatementLabel;?> For <? echo $CoName; ?> in <?echo $ExmName ." ". $EmName;?></h4>
    <? if($ExmHeldDate!='') {?>
    <span><h6 style="text-align: center"><? echo $month." ".$year; ?></h6></span>
    <?}
}
if(PARAM_CONFIG_MODE!="KKSU")
{?>
    <h5 style="text-align:right;">Statement.No : <? echo $ArrEfStateNo[1];?></h5><?
}

//$CommonTableHeader=array(array("<b>Name Of the Candidate</b>",$CandidateName,'<img style="vertical-align:top;" src="<? echo $ProfilePath;//" width="120px" height="80px" />'));

?>

<table border="0" width="100%" style="border-collapse: collapse;">
    <tbody>
  
        <tr>
            <td width="15%">Name</td><td  colspan="3"><b><?echo $CandidateName?></b></td>
            <? 
            $PhotoNotAppplicable=array('MUHS','HBSU');
            if(!in_array(PARAM_CONFIG_MODE,$PhotoNotAppplicable))
            {?>
                <td rowspan="3" style="text-align:right;">
                    <img style="vertical-align:top;" src="<? echo $ProfilePath;?> " width="120px" height="80px" />
                </td><?
            }?>
        </tr><?
        if(PARAM_CONFIG_MODE!="KKSU")
        {?>
            <tr> 
                <td ><b>Course</b></td> 
                <td colspan=""><?echo $CoName;?></td>
                <td ><?echo "<b>Examination Seat No.:</b> ";?></td>
                <td><?echo $EfRollNo;?></td>
                    
            </tr><?
        }?>
        <tr><?
            if(PARAM_CONFIG_MODE!="HBSU")
            {
                $CoMediums=get_val("select CoMediums from Courses where CfCoId='$CfCoId' and EntryStat='1' and CfFcId='$sel_faculty' limit 1 ","CoMediums");
                $ExpMed=explode("|", $CoMediums);
                ?>
                <td <?echo $ColspanPara; ?>>PRN
                    
                </td><?
            }?>
            
            <td ><?echo " <b>".$RgNo."</b>";?></td>
            <td ><?echo "Seat No."; ?></td>
            <? if(PARAM_CONFIG_MODE!='MUHS')
            {?>
                <td><b><?echo $EfRollNo;?></b></td> 
                
            <?
            } if (PARAM_CONFIG_MODE=='MUHS') 
            {
               ?><td ><?echo "<b>Mother Name:</b> ".$Mother;?></td><?
            } ?>
        </tr>
        <?if(PARAM_CONFIG_MODE=='KKSU'){?>
        <tr>
            <td >College Name</td> <td><b><?echo $CgName ." (".$CgCode.")";?></b></td>
            <td >Exam Centre </td><td><b><?echo $CenterName . " (".$CenterCode.")";?></b></td>
        </tr>
        <?}
        if (PARAM_CONFIG_MODE=='MUHS')
        {?> 
            <tr><td colspan="4"><?echo "<b>College Name:</b> ".$CgName. " (".$CgCode.")";?></td></tr>
            <tr> <td colspan="4"> <b>Exam Center :</b> <? echo $CenterCity. " (".$CenterCode.")";?></td></tr><? 
        }?>
        <tr><?
        if (PARAM_CONFIG_MODE=='MUHS')
            {?>
                <td ><b>Branch</b></td><td ><?echo $BrName;?></td> <td><b>Exam</b></td> <td ><?echo $EmName;?></td> <?	
            }
            else{
                $ColspanPara='colspan="4"';
            }?>
        </tr>
    </tbody>
</table><br>
<?
$SqlMarkSheetHead="select MsHeadName, MsHeadCode, MsHeadGroup from MarkSheetHead where MarkSheetId='$MarkSheetId' and MsHeadStat='1'";
$ResMarkSheetHead=fexecute($SqlMarkSheetHead);
while($GetMarkSheetHead=farray_fetch($ResMarkSheetHead))
{
    extract($GetMarkSheetHead);
    $ArrMsHeadName[]=$MsHeadName;
    $ArrMsHeadCode[]=$MsHeadCode;
    $ArrMsHeadGroup[]=$MsHeadGroup;
}
$ArrMsHeadName[]="Total";
$ArrMsHeadCode[]="TOT-TOT";
$ArrMsHeadGroup[]="0";

foreach($ArrMsHeadCode as $SingleMsHeadCode)
{
    unset($ArrOfSingleMsHead);
    $ArrOfSingleMsHead=explode("|",$SingleMsHeadCode);
    foreach($ArrOfSingleMsHead as $SingleMsHead)
    {
        unset($ArrOfCombination);
        $ArrOfCombination=explode("-",$SingleMsHead);
    }
}



foreach($ArrOfStudEsId as $SingleIndex1 => $SingleSubjectEsId)
{
    foreach($ArrMsHeadCode as $SingleIndex2 => $PipeMsHeadCode)
    {
        unset($ArrOfCombination);
        unset($ArrObtMarks);
        unset($ArrPassFailStat);
        unset($ArrPassMarks);
        unset($ArrMaxMarks);
        unset($ArrGraceMarks);
        unset($MarksId);
        $ArrOfMsHeadCode=explode("|",$PipeMsHeadCode);
        $IsGroup=$ArrMsHeadGroup[$SingleIndex2];
        if($IsGroup!='1')
        {
            foreach($ArrOfMsHeadCode as $SingleIndex3 =>$ExplodeMsHeadCode)
            {
                $ArrOfCombination=explode("-",$ExplodeMsHeadCode);
                 $FirstEle=$ArrOfCombination[0];
                 $SecondEle=$ArrOfCombination[1];
                
                if($FirstEle!='TOT' and $SecondEle!='TOT')
                {
                    $GetFirstEsId=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$SingleSubjectEsId' and EsThPr='$FirstEle' and EsType='E' and EntryStat='1' limit 1","EsId");
                    $GetSecondEsId=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$GetFirstEsId' and EsThPr='$SecondEle' and EsType='H' and EntryStat='1' limit 1","EsId");
                    if($SecondEle=='')
                    {
                        $ChildEsId=GetChildEsId($GetFirstEsId);
                    }
                    elseif($SecondEle!='')
                    {
                        $ChildEsId=GetChildEsId($GetSecondEsId);
                    }
                    
                     $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace,PassFailStat from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and ChildEsId='$ChildEsId' and EntryFlag='E' order by MarksId desc limit 1";
                }
                elseif($FirstEle=='TOT' and $SecondEle=='TOT')
                {
                    $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace ,PassFailStat from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and ChildEsId='|$SingleSubjectEsId|' and EntryFlag='E' order by MarksId desc limit 1";
                }
                $ResMarks=fexecute($SqlMarks);
                $GetMarks=farray_fetch($ResMarks);
                extract($GetMarks);
                if($MarksId!='')
                {  
                    $ArrObtMarks[]=$ObtMarks;
                    $ArrPassFailStat[]=$PassFailStat;
                    $ArrPassMarks[]=$PassMarks;
                    $ArrMaxMarks[]=$MaxMarks;
                    $ArrGraceMarks[]=$Grace;
                }
                else {
                    $ArrObtMarks[]='NA';
                    $ArrPassMarks[]='NA';
                    $ArrMaxMarks[]='NA';
                    $ArrPassFailStat[]='NA';
                }
            }
        }
        elseif($IsGroup=='1')
        {
            unset($GetSecondEsId);
            unset($ArrGetGrpId);
            foreach($ArrOfMsHeadCode as $SingleIndex3 =>$ExplodeMsHeadCode)
            {
                $ArrOfCombination=explode("-",$ExplodeMsHeadCode);
                $FirstEle=$ArrOfCombination[0];
                $SecondEle=$ArrOfCombination[1];
                $GetFirstEsId=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$SingleSubjectEsId' and EsThPr='$FirstEle' and EsType='E' and EntryStat='1' limit 1","EsId");
                $GetSecondEsId[]=get_val("select EsId from ExamSub where EsPSubId='$SingleSubjectEsId' and EsParent='$GetFirstEsId' and EsThPr='$SecondEle' and EsType='H' and EntryStat='1' limit 1","EsId");
            }

            foreach($GetSecondEsId as $GrpIndex => $SingleGrpHead)
            {
                $ArrGetGrpId[]=get_val("select GroupId from CtGroupDetails where HeadId='$SingleGrpHead' limit 1","GroupId");
            }
            $ArrGetGrpId=array_unique($ArrGetGrpId);
            if(sizeof($ArrGetGrpId)=='1')
            {
                $GroupId=$ArrGetGrpId[0];
                $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$RgNo' and ChildEsId='G' and ChildSeq='$GroupId' and EntryFlag='E' order by MarksId desc limit 1";
                $ResMarks=fexecute($SqlMarks);
                $GetMarks=farray_fetch($ResMarks);
                extract($GetMarks);
                if($MarksId!='')
                {
                    $ArrObtMarks[]=$ObtMarks;
                    $ArrPassMarks[]=$PassMarks;
                    $ArrMaxMarks[]=$MaxMarks;
                }
                else {
                    $ArrObtMarks[]='NA';
                    $ArrPassMarks[]='NA';
                    $ArrMaxMarks[]='NA';
                }
            }
        }
       
        $ArrAllGraceMarks[]=$Grace;
        $ordinanceSign='';
        if(!in_array('NA',$ArrObtMarks))
        {
            if($Grace=='0.00')
            {
                $GrraceCondi="";
                $ArrNoGrace[]=$Grace;
            }
            elseif($Grace!='0.00')
            {
                $GrraceCondi="".$Grace;
                //if($EfRuleRem !='0')
                if(!in_array($EfRuleRem,$ArrEfRuleRem))
                {
                   $IndexOrdinance=array_search($EfRuleRem,$ArrOrdinanceCode);
                   $ordinanceSign= $ArrOrdinanceSymbol[$IndexOrdinance];
                }
            }
            
            $SumOfObt=array_sum($ArrObtMarks);
            $FinalMarks[]=array_sum($ArrMaxMarks);
            $FinalMarks[]=array_sum($ArrPassMarks);    
            $MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$GrraceCondi);
            $FinalMarks[]=$MarksFormat; 
            $FinalPassFail[]='';
            $FinalPassFail[]='';
            $FinalPassFail[]=array_sum($ArrPassFailStat); 
        }
        elseif(in_array('NA',$ArrObtMarks))
        {
            $FinalMarks[]='NE <sup>*</sup>';
            $FinalMarks[]='NE <sup>*</sup>';
            $FinalMarks[]='NE <sup>*</sup>';
            $FinalPassFail[]='';
            $FinalPassFail[]='';
            $FinalPassFail[]='';
        }
    } 
}

$SubHeadArrays=["Max","Min","Obt"];

if($CoMarkList=='1')
{
    include("StuMarkSheetPdfTrad.php");
}
elseif($CoMarkList=='2')
{
   include("StuMarkSheetPdfCgpa.php");
    //include("StuMarkSheetPdfCgpa.php");
}
?>

</body>
</html>
<?
$html=ob_get_contents();
ob_end_clean();
$mpdf->WriteHTML($html);
$mpdf->Output();
?>