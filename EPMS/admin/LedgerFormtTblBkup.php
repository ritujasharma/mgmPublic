<? 
ob_start();
require_once("../shared/shared_files.php");
include 'numtoword.php';
extract($_POST);
include('../MPDF/mpdf.php');
$mpdf=new mPDF('win-1252','A4-L','','',15,15,55,15,5,6);
$mpdf->SetDisplayMode('fullpage');
$ArrEfRuleRem=array('','0');

$SqlCourseMAster="select CoMarkList,CoName from Courses where CfCoId='$sel_course' and EntryStat='1' limit 1";
$ResSqlCourseMAster=fexecute($SqlCourseMAster);
$GetResSqlCourseMAster=farray_fetch($ResSqlCourseMAster);
extract($GetResSqlCourseMAster);

$SessionName=get_val("SELECT concat(SnYear) as SnName FROM `Sessions` where SnNo='$sel_session' limit 1","SnName");	
$FcDesc=get_val("SELECT FcDesc FROM Faculty where CfFacId='$sel_faculty' and EntryStat='1' limit 1","FcDesc");

$SqlCtDefExamMAster="select ExmFullName,ExmSrNo,ExmName from CtDefExam where SnNo='$sel_session' and ExmStat='1' and ExmId='$ExmId' limit 1";
$ResSqlCtDefExamMAster=fexecute($SqlCtDefExamMAster);
$GetResSqlCtDefExamMAster=farray_fetch($ResSqlCtDefExamMAster);
extract($GetResSqlCtDefExamMAster);

//$EmName=get_val("select EmName from Exams where EmId='$EmId' and EntryStat='1' limit 1","EmName");
$QueryForExams="select EmName,EmMaxCr from Exams where EmId='$EmId' and EntryStat='1' limit 1";
$ResQueryForExams=fexecute($QueryForExams);
$GetResQueryForExams=farray_fetch($ResQueryForExams);
extract($GetResQueryForExams);

$branch_name=get_val("select branch_name from branch where CfBrId='$sel_branch' and EntryStat='1' limit 1","branch_name");
$MarkSheetId=get_val("select MarkSheetId from AssignMarkSheet where ExmSrNo<='$ExmSrNo' and EmId='$EmId' and EntryStat='1' limit 1","MarkSheetId");
$SqlMarkSheetHead="select MsHeadName, MsHeadCode, MsHeadGroup from MarkSheetHead where MarkSheetId='$MarkSheetId' and MsHeadStat='1'";
$ResMarkSheetHead=fexecute($SqlMarkSheetHead);
$CountMarkSheetHead=mysqli_num_rows($ResMarkSheetHead);
if($CountMarkSheetHead=='0')
{
    ?><script> alert('MarkSheet Configuration Is Pending...!');window.close();</script></script><?
}
unset($ArrMinMax); unset($ArrMsHeadCodeForSubject);
while($GetMarkSheetHead=farray_fetch($ResMarkSheetHead))
{
    extract($GetMarkSheetHead);
    $ArrMsHeadName[]=$MsHeadName;
    $ArrMsHeadCode[]=$MsHeadCode;
    $ArrMsHeadCodeForSubject[]=$MsHeadCode;
    $ArrMsHeadGroup[]=$MsHeadGroup;
    $ArrMinMax[]=array("Max","Min");
}
$ArrMsHeadName[]="Total";
$ArrMsHeadCode[]="TOT-TOT";
$ArrMsHeadGroup[]="0";
$ArrMinMax[]=array("Max","Min");

foreach($ArrMsHeadCode as $SingleMsHeadCode)
{
    unset($ArrOfSingleMsHead);
    $ArrOfSingleMsHead=explode("|",$SingleMsHeadCode);
    foreach($ArrOfSingleMsHead as $SingleMsHead)
    {
        unset($ArrOfCombination);
        $ArrOfCombination=explode("-",$SingleMsHead);
    }
}?>
<link rel="stylesheet" href="../bootstrap/css/bootstrap.min.css">
<style>
    table >tr >td
    {
        border:1px solid!important;
        width: 100%
    }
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
<table border="1" width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td align="center"><img src="<? echo UNIVERSITY_LOGO;?>"  height="25%" width="55"/> </td>
            <td align="center" colspan="3">
				<h2><? echo UNIVERSITY_NAME_HALLTICKET;?></h2> <font><? echo UNIVERSITY_ADDRESS; ?></font>
			</td>
        </tr>
    </tbody>
</table>

<center> <h3>Result Ledger </h3> </center>
<table border="1" width="100%" style="border-collapse: collapse;margin-top:25px;" class="table table-bordered">
    <tr> 
        <td> <b>Faculty :</b> <span> <? echo $FcDesc;?></span> </td> <td><b> Course : <span> <? echo $CoName;?></span> </td>
    </tr>
    <tr> 
        <!-- <td><b> Mode of Learning : </b><span> <? echo $faname;?></span> </td> -->
        <td><b> Pattern :</b> <span> <? echo $SessionName;?></span> </td>
        <td> <b>Course Part : </b><span> <? echo $EmName;?></span> </td>
    </tr>
    <!--<tr> 
         <td> <b>Branch :</b><span> <? echo $branch_name;?></span> </td> 
    </tr>-->
    <tr> </tr>
    <tr> <td colspan="2"> <b>Event : </b><span> <? echo $ExmName;?></span> </td></tr>
</table>

<h3>Paper Level Details:- </h3>
<table border="1" width="100%"  class="table table-bordered">
    <thead>
        <tr>
            <th rowspan="2" style='text-align:center'>Code </th>
            <th rowspan="2" >Paper Name  </th>
            <th rowspan="2" style='text-align:center'>Credits </th>
            <th rowspan="2"> Grade Template Name   </th>
            <th rowspan="2" style='text-align:center'>AM </th><? 
            foreach ($ArrMsHeadName as $keyHeadName => $HeadName) 
            {?>
                <th colspan="2" style='text-align:center'> <? echo $HeadName;?></th><?
            } ?> 
        </tr>
        <tr><? 
            foreach ($ArrMsHeadName as $keyHeadName => $HeadName) 
            {  
                $SubArrMinMax=$ArrMinMax[$keyHeadName];
                foreach ($SubArrMinMax as $keyMinMax => $ValMinMax) 
                {?>
                    <th style='text-align:center'> <? echo $ValMinMax;?></th><?
                }
            } ?>
        </tr>
    </thead>
    <tbody><?
        $SqlExamSub="select EsId ,EsCode, EsName,EsPassMarks,EsMaxMarks,EsCredit,EsGrdPts from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsType='S'";
        $ResSqlExamSub=fexecute($SqlExamSub);
        unset($ArrSLvlSubjects);unset($ArrSLvlSubjectsCodes);unset($ArrSLvlSubjectsName);unset($ArrSLvlSubjectsPmks);unset($ArrSLvlSubjectsMxMks); unset($ArrAllEsPassMarks);unset($ArrAllEsMaxMarks); unset($ArrAllPassNMaxMks);
        unset($ArrGetEsThPr);
        while($DataResSqlExamSub=farray_fetch($ResSqlExamSub))
        {
            $ArrSLvlSubjects[]=$SLvlEsId=$DataResSqlExamSub['EsId'];
            $ArrSLvlSubjectsCodes[]=$DataResSqlExamSub['EsCode'];
            $ArrSLvlSubjectsName[]=$DataResSqlExamSub['EsName'];
            $ArrSLvlSubjectsPmks[]=$DataResSqlExamSub['EsPassMarks'];
            $ArrSLvlSubjectsMxMks[]=$DataResSqlExamSub['EsMaxMarks'];
            $ArrSLvlEsCredit[]=$DataResSqlExamSub['EsCredit'];
            $ArrSLvlEsGrdPts[]=$DataResSqlExamSub['EsGrdPts'];

            unset($ArrEsThPr);
            $SqlEsThPr="select EsThPr from ExamSub where EspSubId='$SLvlEsId' and EsType='H' and EntryStat=1";
            $ResSqlEsThPr=fexecute($SqlEsThPr);
            while($DataResSqlEsThPr=farray_fetch($ResSqlEsThPr))
            {
                $ArrEsThPr[]=$DataResSqlEsThPr['EsThPr'];
            }
            $ArrEsThPr=array_unique($ArrEsThPr);
            $ArrGetEsThPr[]=implode('/',$ArrEsThPr);
           
            unset($ArrEsPassMarks);unset($ArrEsMaxMarks); unset($ArrPassNMaxMks);
            foreach($ArrMsHeadCodeForSubject as $HCodeSub)
            {
                unset($ArrHCodeSub);
                $ArrHCodeSub=array_filter(explode('-',$HCodeSub));
                $EsIdOfPart=get_val("SELECT EsId FROM `ExamSub` WHERE  EsEmId='$EmId' and EntryStat='1' and  EsType='E' and EsParent='$SLvlEsId' and EsThPr='$ArrHCodeSub[0]' limit 1","EsId");//GetFirstEsId
                if(!empty($ArrHCodeSub[1]))
                {
                    $EsIdOfPart;
                    $EsThPr=$ArrHCodeSub[1];
                    $EsType='H';
                }
                else
                {
                    $EsIdOfPart=$SLvlEsId;
                    $EsThPr=$ArrHCodeSub[0];
                    $EsType='E';
                }
                $SqlExamSubE="select EsName,EsPassMarks,EsMaxMarks,EsId from ExamSub where EsEmId='$EmId' and EntryStat='1' and  EsType='$EsType' and EsParent='$EsIdOfPart' and EsThPr='$EsThPr' limit 1";//GetSecondEsId
                $ResSqlExamSubE=fexecute($SqlExamSubE);
                $CountSqlExamSubE=mysqli_num_rows($ResSqlExamSubE);
                if($CountSqlExamSubE > 0)
                {
                    while($DataResSqlExamSubE=farray_fetch($ResSqlExamSubE))
                    {
                        $ArrPassNMaxMks[]=$DataResSqlExamSubE['EsMaxMarks'];
                        $ArrPassNMaxMks[]=$DataResSqlExamSubE['EsPassMarks'];
                        $SubEEsId=$DataResSqlExamSubE['EsId']; 
                        $ChildEsId[]=GetChildEsId($SubEEsId); 
                    }
                }
                else
                {
                    $ArrPassNMaxMks[]='0';$ArrPassNMaxMks[]='0';
                }
            }
            $ArrAllPassNMaxMks[]= $ArrPassNMaxMks;
            $ArrChildEsId[]= $ChildEsId;
        }
        unset($ArrGetFirstEsId);
        unset($ArrSingleSubjectEsId);
        unset($ArrGetSecondEsId);
        foreach($ArrSLvlSubjects as $index => $EsId)
        {?>
            <tr>
                <td align="center"> <? echo $ArrSLvlSubjectsCodes[$index];?> </td>
                <td> <? echo $ArrSLvlSubjectsName[$index];?> </td>
                <td align="center"> <? echo $ArrSLvlEsCredit[$index];?> </td>
                <td> 10 Point Grade Scale  </td> 
                <td align="center"> <? echo $ArrGetEsThPr[$index];?> </td> <?
                $ArrMks=$ArrAllPassNMaxMks[$index];
                foreach($ArrMks as $key => $Mks)
                { ?>
                    <td align="center"><? if($Mks=='0'){ echo "-";}else{echo $Mks;}?></td><?   
                } ?>
                <td align="center"> <? echo $ArrSLvlSubjectsMxMks[$index];?> </td>
                <td align="center"> <? echo $ArrSLvlSubjectsPmks[$index];?> </td>
            </tr><?
        } ?>
</table>
<? $c=1;?>
<div class="col-md-6">
<h3> ------------ Grade Template Used:  ---------------------------  </h3>
<span style="font-size:11px;">
    Template Name    : <? echo $CoName;?> <br>
    Grade Scale      : 10 Point Grade Scale<br>
    No. Of Intervals : 7<br>
</span>
<table width="50%" class="table table-bordered">
    <thead>
        <th style='text-align:center'> Sr. No. </th>
        <th style="float:left"> Grade Abbreviation </th>
        <th style='text-align:center'> From (Marks) </th>
        <th style='text-align:center'> To (Marks) </th>
        <th style='text-align:center'> GradePoint </th>
        <th style="float:left"> Description </th>
    </thead><?
    
    $ArrGradePointMaster=GradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    foreach($ArrGradePointMaster as $Grade)  
    {?>
        <tr>
            <td align="center"><? echo $c++;?></td>
            <td> <? echo $Grade['GradeName'];?></td>
            <td align="center"> <? echo $Grade['MarksFrom'];?></td>
            <td align="center"> <? echo $Grade['MarksTo'];?></td>
            <td align="center"> <? echo  $Grade['GradePoints'];?></td>
            <td> <? echo $Grade['GradeDesc'];?></td>
        </tr><?
    }?>
</table>
</div>
<div class="col-md-6">
<h3> ---------------------GPA TEMPLATE: ----------------------</h3>
<span style="font-size:11px;">Template Name    : 10 point Grade Scale <br>
    Grade Scale      : 10 Point Grade Scale <br>
    No. Of Intervals : 7</span>
<table width="50%" class="table table-bordered">
    <thead >
        <th style='text-align:center'> Sr. No. </th>
        <th style="float:left"> Grade Abbreviation </th>
        <th style='text-align:center'> From (GPA) </th>
        <th style='text-align:center'> To (GPA) </th>
        <th style="float:left"> Description </th>
    </thead>
    <tbody>
    <?
    
    $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
    $c=1;
    foreach($ArrGradePointMaster as $Grade)  
    { ?>
        <tr>
        <td align="center"><? echo $c++;?></td>
            <td> <? echo $Grade['GradeName'];?></td>
            <td align="center"> <? echo $Grade['MarksFrom'];?></td>
            <td align="center"> <? echo $Grade['MarksTo'];?></td>
            <td> <? echo $Grade['GradeDesc'];?></td>
        </tr> <?
    }
    ?>
    </tbody>

</table></div>
<?
$ArrAbbreCode=array('CA','UA','D','DV','IS','Or','Pr','PS','Th','TW','Vi','Cr','AM','AB');
$ArrAbbreName=array('College Assessment','University Assessment','Descriptive','Dissertation and Viva','Internal Assessment','Oral','Practical','Project, Seminar','Theory','Term Work','Viva','Credit','Assessment Method',"Absent");
$SqlOrdinanceMaster="SELECT OrdinanceSymbol,OrdinanceCode,OrdinanceName FROM `OrdinanceMaster`";
$ResOrdinanceMaster=fexecute($SqlOrdinanceMaster);
unset($ArrOrdinanceSymbol); unset($ArrOrdinanceName); unset($ArrOrdinanceCode);
while($GetOrdinanceMaster=farray_fetch($ResOrdinanceMaster))
{
    extract($GetOrdinanceMaster);
    $ArrOrdinanceSymbol[]=$OrdinanceSymbol;
    $ArrOrdinanceCode[]=$OrdinanceCode;
    $ArrOrdinanceName[]=$OrdinanceName;
    array_push($ArrAbbreCode,$OrdinanceSymbol);
    array_push($ArrAbbreName,$OrdinanceName);
}

$c=1;
?>
<div class="col-md-6 col-md-offset-3">
<table width="30%" class="table table-bordered">
    <thead> <tr> <td colspan="3"> Abbreviations Used: </td>   </tr></thead><?
    foreach($ArrAbbreCode as $CodeIndex => $Code)
    {?>
        <tr>
            <td align="center"> <? echo $c++;?> </td>
            <td > <? echo $Code . " :";?> </td>
            <td > <? echo $ArrAbbreName[$CodeIndex];?> </td>
        </tr><?
    } ?>
</table>
</div>
<?

$SqlExmForm="select EfId, EfShId, EfRgId, EfRollNo, EfSemeResult,EfAction from ExamForms where ExmId='$ExmId' and EfEmId='$EmId' $ColgCondi  and EfStatus='E' ORDER BY EfRollNo";

include("ApprovMarkStatementBulk.php");
// if($CoMarkList=='1')
// {
//     include("LedgerFormtTblCgpa.php");
// }
// elseif($CoMarkList=='2')
// { 
//    //include("LedgerFormtTblCgpa.php");
// }