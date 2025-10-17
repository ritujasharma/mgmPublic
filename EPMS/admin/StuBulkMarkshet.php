<?
ob_start();
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('d-m-Y h:i:s A');
$ArrEfRuleRem=array('','0');
$CgId=$_SESSION['CgId'];
if(empty($_SESSION['CgId']))
{
    $ColgCondi="and EfCgId='$sel_college'";
}
else{
    $ColgCondi="and EfCgId='$CgId' and EfSemeResult='P'";
}

$SqlCourseMAster="select CoMarkList,CoName from Courses where CfCoId='$sel_course' and EntryStat='1' limit 1";
$ResSqlCourseMAster=fexecute($SqlCourseMAster);
$GetResSqlCourseMAster=farray_fetch($ResSqlCourseMAster);
extract($GetResSqlCourseMAster);

$SqlCtDefExamMAster="select ExmFullName,ExmSrNo from CtDefExam where SnNo='$sel_session' and ExmStat='1' and ExmId='$ExmId' limit 1";
$ResSqlCtDefExamMAster=fexecute($SqlCtDefExamMAster);
$GetResSqlCtDefExamMAster=farray_fetch($ResSqlCtDefExamMAster);
extract($GetResSqlCtDefExamMAster);
$ExmName=$ExmFullName;

$SqlExams="select EmName,CfBrId,CfCoId from Exams where EmId='$EmId' limit 1";
$ResSqlExams=fexecute($SqlExams);
$GetResSqlExams=farray_fetch($ResSqlExams);
extract($GetResSqlExams);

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

$DeclDate=get_val("SELECT DeclDate FROM `CtExmWrkFlwTrack` where ExmId='$ExmId' and EmId='$EmId' and WrkFlwId='7' order by Id desc limit 1","DeclDate");
$BrName=GetMasterName("branch",$CfBrId);
$ShId=GetShId($sel_session,$ExmId,$EmId);
$SnName=GetSnName($sel_session);

$SqlGetParts="select CdCode from codes where CdType='part'";
$ResGetParts=fexecute($SqlGetParts);
while($DataGetParts=farray_fetch($ResGetParts))
{
    extract($DataGetParts);
    $ArrParts[]=$CdCode;
}

$MarkSheetId=get_val("select MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' limit 1","MarkSheetId");
$SqlMarkSheetMaster="select MarkSheetOrient from MarkSheetMaster where MarkSheetId='$MarkSheetId' limit 1";
$ResMarkSheetMaster=fexecute($SqlMarkSheetMaster);
$GetMarkSheetMaster=farray_fetch($ResMarkSheetMaster);
extract($GetMarkSheetMaster);
$PdfOrientation=get_val("select CdCode from codes where CdId='$MarkSheetOrient' and CdType='ORIEN' limit 1","CdCode");

include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252',$PdfOrientation,'','',15,15,25,10,10,10,'L');
$mpdf->SetDisplayMode('fullpage');
$mpdf->setFooter("Result Date: $CurrentDate");
?>
<html>
<head>
<style type="text/css">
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
if(SHOW_MARKSHEET_HEADER!='0')
{?>
    <table border="1" width="100%" style="border-collapse: collapse;">
        <tbody>
            <tr>
                <td align="center"><img src="<? echo UNIVERSITY_LOGO; ?>" height="08%" width="08%" /></td>
                <td align="center" colspan="3"><h3><? echo UNIVERSITY_NAME_HALLTICKET."<br> ( State Central University u/s 3 of UGC Act, 1956 ) <br> Accredited by NAAC with 'A' Grade <br><br><h3>Statement of Marks For ".$CoName." in ".$ExmName.": <br> ".$SnName."</h3>";?></h3>
                </td>      
            </tr>
        </tbody>
    </table><?
}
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

$SqlExamSub="select EsId,EsName,EsCode from ExamSub where  EsType='S' and EsEmId='$EmId' and EntryStat='1' order by EsPrint";
$ResSqlExamSub=fexecute($SqlExamSub);
while($DataResSqlExamSub=farray_fetch($ResSqlExamSub))
{
    extract($DataResSqlExamSub);
    $ArrEsName[]=$EsName;
    $ArrExamSubEsCode[]=$EsCode;
    $ArrOfStudEsId[]=$EsId;
}
$ArrCgId=array();
$ArrCentCgId=array();
$ArrCentCode=array();
$ArrCentCodeIn=array();
$SqlExmForm="select SnNo, SnSrNo, ExmSrNo, ExmId, EfRollNo, EfCgId, EfMaxMark, EfObtMarks, EfResult, AfId, EfEmId, EfGP_CR, EfSGPI, EfCate,EfRuleRem,EfRgId,EfCent,EfGraceMarks,EfGrdPts,EfStateNo,EfId, EfShId,EfSemeResult,EfAction from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' $ColgCondi  and EfStatus='E'";
$ResExmForm=fexecute($SqlExmForm);unset($ArrEfId);unset($ArrEfRollNo);unset($ArrEfRgId);
while($DataExmForm=farray_fetch($ResExmForm))
{
    extract($DataExmForm);
    $ArrEfStateNo=explode("|",$EfStateNo);
    $StudentEsId=get_val("select AdmEsId from CtAdmsnForm where EmId='$EfEmId' and RgNo='$EfRgId' limit 1","AdmEsId");
    $ArrOfStudEsIds=array_filter(explode("|",$StudentEsId));
    foreach($ArrOfStudEsIds as $Stukey => $SingleEsId)
    {
        if (in_array($SingleEsId, $ArrOfStudEsId)) 
        {
            $ArrEsName[array_search($SingleEsId,$ArrOfStudEsId)];
            $ArrExamSubEsCode[array_search($SingleEsId,$ArrExamSubEsCode)];
        }
    }
    if (!in_array($EfCgId, $ArrCgId)) 
    {
        $QueryColg="select CgName,CgCode from Colleges where CgId='$EfCgId' limit 1";
        $ResQueryColg=fexecute($QueryColg);
        $GetQueryColg=farray_fetch($ResQueryColg);
        extract($GetQueryColg);
        $ArrCgName[]=$CgName;
        $ArrCgCode[]=$CgCode;
        $ArrCgId[]=$EfCgId;
    }
    else
    {
        $CgName=$ArrCgName[array_search($EfCgId,$ArrCgId)];
        $CgCode=$ArrCgCode[array_search($EfCgId,$ArrCgId)];
    }
    if (!in_array($EfCent, $ArrCentCgId)) 
    {
        $QueryCenter="select CgName,TnName from Colleges where CgId='$EfCent' limit 1";
        $ResQueryCenter=fexecute($QueryCenter);
        $GetResQueryCenter=farray_fetch($ResQueryCenter);
        $CenterName=$GetResQueryCenter['CgName'];
        $CenterCity=$GetResQueryCenter['TnName'];

        $ArrCenterName[]=$CenterName;
        $ArrCenterCity[]=$CenterCity;
        $ArrCentCgId[]=$EfCent;
    }
    else
    {
        $CenterName=$ArrCenterName[array_search($EfCent,$ArrCentCgId)];
        $CenterCity=$ArrCenterCity[array_search($EfCent,$ArrCentCgId)];
    }

    if (!in_array($EfCgId, $ArrCentCode)) 
    {
        $CenterCode=get_val("select th_sr_no from CtAssiColgThEx where CgId='$EfCgId' and EntryStat='1' and Centre_type='TH' and ExmId='$ExmId' and SnNo='$SnNo' limit 1","th_sr_no");
        $ArrCentCodeIn[]=$CenterCode;
        $ArrCentCode[]=$EfCgId;
    }
    else 
    {
        $CenterCode=$ArrCentCodeIn[array_search($EfCgId,$ArrCentCode)];
    }


    $SqlIcr="select concat(Name,' ',Father,' ',CfLastName) as Name, Sex, uniq_id, ProfImg, SignImg, Mother, Father from icrregnforms where RgNo='$EfRgId' limit 1";
    $ResIcr=fexecute($SqlIcr);
    $DataIcr=farray_fetch($ResIcr);
    extract($DataIcr);
    $CandidateName=$Name;
    if($CdCode=='F'){ $Gender='Female';}elseif($CdCode=='M'){$Gender='Male';}elseif($CdCode=='T'){ $Gender="TransGender";}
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
    

    if($EfCate=='R'){ $StudType='1';}
    if($EfCate=='X'){ $StudType='0';}

?>
<h5 style="text-align:right;">Sr.No : <? echo $ArrEfStateNo[1];?></h5>
<h4 style="text-align: center">Statement of Marks For <? echo $CoName; ?> in <?echo $ExmName;?>: <?echo $SnName; ?></h4>
<table border="0" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td ><b>Name Of the Candidate</b></td>
            <td  colspan="3"><?echo $CandidateName?></td>
            <? if(PARAM_CONFIG_MODE!='MUHS')
            {?>
            <td rowspan="6" >
                <img style="vertical-align:top;" src="<? echo $ProfilePath;?>" width="120px" height="90px" />
            </td><?}?>
        </tr>
         <tr> 
            <td ><b>Course</b></td>
            <td colspan="3"><?echo $CoName;?></td>
        </tr>
        <tr>
            <!-- <td ><b>Branch</b></td><td ><?echo $BrName;?></td>
            <td><b>Exam</b></td> <td ><?echo $EmName;?></td> -->
            <?	
            	$CoMediums=get_val("select CoMediums from Courses where CfCoId='$CfCoId' and EntryStat='1' and CfFcId='$sel_faculty' limit 1 ","CoMediums");
            	$ExpMed=explode("|", $CoMediums);
            ?>
            <td><b>Medium</b>:
            	<? foreach ($ExpMed as $Exkey => $SingMed) 
            	{
            		echo $LangName=get_val("select LangName from LanguageMaster where LangId='$SingMed' and LangStat='1' limit 1","LangName")."  ";
            	} ?>
            </td>
        </tr> 
        <?
        if (PARAM_CONFIG_MODE=='MUHS')
        {
        ?> 
        <tr>
            <td colspan="4"><?echo "<b>College Name:</b> ".$CgName. " (".$CgCode.")";?></td>
        </tr>
        <tr>
            <td colspan="4"> <b>Exam Center :</b> <? echo $CenterCity. " (".$CenterCode.")";?></td>
        </tr>
        <? }?>
        <tr>
            <td ><?echo "<b>PRN:</b> ".$EfRgId;?></td>
            <td ><?echo "<b>Examination Seat No.:</b> ".$EfRollNo;?></td>
            <? if(PARAM_CONFIG_MODE!='MUHS')
            {?>
                <td ><?echo "<b>Gender:</b> ".$Gender;?></td> 
               <?
            }if (PARAM_CONFIG_MODE=='MUHS') 
            {
                ?><td ><?echo "<b>Mother Name:</b> ".$Mother;?></td><?
            } 
            ?>
        </tr>
    </tbody>
</table><br>
<?
    foreach($ArrOfStudEsId as $SingleIndex1 => $SingleSubjectEsId)
    {
        foreach($ArrMsHeadCode as $SingleIndex2 => $PipeMsHeadCode)
        {
            unset($ArrOfCombination);
            unset($ArrObtMarks);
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
                        
                         $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$EfRgId' and ChildEsId='$ChildEsId' and EntryFlag='E' order by MarksId desc limit 1";
                    }
                    elseif($FirstEle=='TOT' and $SecondEle=='TOT')
                    {
                        $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$EfRgId' and ChildEsId='|$SingleSubjectEsId|' and EntryFlag='E' order by MarksId desc limit 1";
                    }
                    $ResMarks=fexecute($SqlMarks);
                    $GetMarks=farray_fetch($ResMarks);
                    extract($GetMarks);
                    if($MarksId!='')
                    {
                        $ArrObtMarks[]=$ObtMarks;
                        $ArrPassMarks[]=$PassMarks;
                        $ArrMaxMarks[]=$MaxMarks;
                        $ArrGraceMarks[]=$Grace;
                    }
                    else {
                        $ArrObtMarks[]='NA';
                        $ArrPassMarks[]='NA';
                        $ArrMaxMarks[]='NA';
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
                    $SqlMarks="select MarksId, ObtMarks, PassMarks, MaxMarks, Grace from CtStuMarksMaster where ExmSrNo<='$ExmSrNo' and EmId='$EfEmId' and RgNo='$EfRgId' and ChildEsId='G' and ChildSeq='$GroupId' and EntryFlag='E' order by MarksId desc limit 1";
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
                //$FinalMarks[]=array_sum($ArrObtMarks).$GrraceCondi." <sup>".$ordinanceSign."</sup>";     
                $MarksFormat=GetDisplayGraceWithMArks($SumOfObt,$ordinanceSign,$GrraceCondi);
                $FinalMarks[]=$MarksFormat; 
            }
            elseif(in_array('NA',$ArrObtMarks))
            {
                $FinalMarks[]='NE <sup>*</sup>';
                $FinalMarks[]='NE <sup>*</sup>';
                $FinalMarks[]='NE <sup>*</sup>';
            }
        } 
    }
    $SubHeadArrays=["Max","Min","Obtained"];




    if($CoMarkList=='1')
    {
        include("BulkStuMarkSheetPdfTrad.php");
		?> <pagebreak><?
    }
    elseif($CoMarkList=='2')
    {
       include("BulkStuMarkSheetPdfCgpa.php");
        //include("StuMarkSheetPdfCgpa.php");
		?> <pagebreak><?
    }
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