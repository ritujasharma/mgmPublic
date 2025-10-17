<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=ChecklistReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

$login_id=$_SESSION['login_id'];
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);

$SqlExamMaster="select EmVal, EmValDev from Exams where EmId=$EmId and EntryStat=1 limit 1";
$ResExamMaster=fexecute($SqlExamMaster);
$GetExamMaster=farray_fetch($ResExamMaster);
extract($GetExamMaster);

if($EmVal==7){ $ArrayOfEvaluations=['E1','E2']; }
elseif($EmVal==8){ $ArrayOfEvaluations=['E1','E2']; }

$InExEsThPr=$_REQUEST['A'];
if($InExEsThPr=='IN')
{
    $ReportName="Internal Assessment Marks Checklist";
}
elseif($InExEsThPr=='EX')
{
    $ReportName="Practical / Oral Marks Checklist";
    $InExEsThPr='EX';
    $HideHeadCondition=" and EsThPr Not IN ('TH')";
}
elseif($InExEsThPr=='MCQ')
{
    $ReportName="MCQ Marks Checklist";
    $InExEsThPr='EX';
    $LookForSection="A";
    $HideHeadCondition=" and EsThPr IN ('TH') limit 1";
    $HideSectionCondition=" and EsThPr IN ('A') limit 1";
}
elseif($InExEsThPr=='SUB')
{
    $ReportName="Subject Wise Marks Checklist";
    $InExEsThPr='EX';
    $HideHeadCondition=" and EsThPr IN ('TH') limit 1";
    $SubjectMasterCond=" and EsId=$sel_subject limit 1";
}

$SqlExamSub="select EsId, EsName, EsPassMarks, EsMaxMarks from ExamSub where EsEmId=$EmId and EsType='S' and EntryStat=1 $SubjectMasterCond";
$ResExamSub=fexecute($SqlExamSub);
while($GetExamSub=farray_fetch($ResExamSub))
{
    extract($GetExamSub);
    $ArrOfSubjectMaster[$EsId]=$EsName;
    $SqlIAExamSub="select EsId as IaEsId, EsName as IaEsName from ExamSub where EsEmId=$EmId and EsPSubId=$EsId and EsParent=$EsId and EsThPr='$InExEsThPr' and EsType='E' and EntryStat=1";
    $ResIAExamSub=fexecute($SqlIAExamSub);
    while($GetIAExamSub=farray_fetch($ResIAExamSub))
    {
        extract($GetIAExamSub);
        $SqlHeadExamSub="select EsId as HeadEsId, EsName as HeadEsName, EsThPr as HeadEsThPr, EsPassMarks as HeadEsPassMarks, EsMaxMarks as HeadEsMaxMarks from ExamSub where EsEmId=$EmId and EsPSubId=$EsId and EsParent=$IaEsId and EsType='H' and EntryStat=1 $HideHeadCondition";
        $ResHeadExamSub=fexecute($SqlHeadExamSub);
        while($GetHeadExamSub=farray_fetch($ResHeadExamSub))
        {
            extract($GetHeadExamSub);
            $ShowPracticalOralEsId=false;
            if($_REQUEST['A']!='MCQ' and $_REQUEST['A']!='SUB')
            {
                $ShowPracticalOralEsId=true;
                $HeadChildEsId=GetChildEsId($HeadEsId);
                $ArrOfHeadChildEsId[]=$HeadChildEsId;
                $ArrOfMainEsId[$HeadChildEsId]=$EsId;
                $ArrOfNameOfHead[$HeadChildEsId]=$EsName."<br>".$IaEsName."<br>".$HeadEsName;
                $ArrOfHeadMinMaxMarks[$HeadChildEsId]=$HeadEsPassMarks."/".$HeadEsMaxMarks;
            }
            elseif($_REQUEST['A']=='MCQ' or $_REQUEST['A']=='SUB')
            {
                $SqlPaperExamSub="select EsId as PaperEsId, EsName as PaperEsName, EsThPr as PaperEsThPr, EsPassMarks as PaperEsPassMarks, EsMaxMarks as PaperEsMaxMarks from ExamSub where EsEmId=$EmId and EsPSubId=$EsId and EsParent=$HeadEsId and EsType='P' and EntryStat=1";
                $ResPaperExamSub=fexecute($SqlPaperExamSub);
                while($GetPaperExamSub=farray_fetch($ResPaperExamSub))
                {
                    extract($GetPaperExamSub);
                    $SqlSectionExamSub="select EsId as SectionEsId, EsName as SectionEsName, EsThPr as SectionEsThPr, EsPassMarks as SectionEsPassMarks, EsMaxMarks as SectionEsMaxMarks, CfIsAns as SectionIsAns from ExamSub where EsEmId=$EmId and EsPSubId=$EsId and EsParent=$PaperEsId and EsType='Sx' and EntryStat=1 $HideSectionCondition";
                    $ResSectionExamSub=fexecute($SqlSectionExamSub);
                    while($GetSectionExamSub=farray_fetch($ResSectionExamSub))
                    {
                        extract($GetSectionExamSub);
                        $HeadChildEsId=GetChildEsId($SectionEsId);
                        $ArrOfHeadChildEsId[]=$HeadChildEsId;
                        $ArrOfHeadSectionIsAns[]=$SectionIsAns;
                        $ArrOfMainEsId[$HeadChildEsId]=$EsId;
                        $ArrOfNameOfHead[$HeadChildEsId]=$EsName."<br>".$IaEsName."<br>".$HeadEsName."<br> Paper : ".$PaperEsName."<br> Section : ".$SectionEsName;
                        $ArrOfHeadMinMaxMarks[$HeadChildEsId]=$SectionEsPassMarks."/".$SectionEsMaxMarks;
                    }

                    if($_REQUEST['A']=='SUB')
                    {
                        $HeadChildEsId=GetChildEsId($PaperEsId);
                        $ArrOfHeadChildEsId[]=$HeadChildEsId;
                        $ArrOfHeadSectionIsAns[]=0;
                        $ArrOfMainEsId[$HeadChildEsId]=$EsId;
                        $ArrOfNameOfHead[$HeadChildEsId]=$EsName."<br>".$IaEsName."<br>".$HeadEsName."<br> Paper : ".$PaperEsName;
                        $ArrOfHeadMinMaxMarks[$HeadChildEsId]=$PaperEsPassMarks."/".$PaperEsMaxMarks;
                    }
                }
            }

            if($_REQUEST['A']=='SUB')
            {
                $HeadChildEsId=GetChildEsId($HeadEsId);
                $ArrOfHeadChildEsId[]=$HeadChildEsId;
                $ArrOfMainEsId[$HeadChildEsId]=$EsId;
                $ArrOfNameOfHead[$HeadChildEsId]=$EsName."<br>".$IaEsName."<br>".$HeadEsName;
                $ArrOfHeadMinMaxMarks[$HeadChildEsId]=$HeadEsPassMarks."/".$HeadEsMaxMarks;
            }
        }
    }

    if($_REQUEST['A']=='EX' and $ShowPracticalOralEsId==true)
    {
        $HeadChildEsId=GetChildEsId($EsId);
        $ArrOfHeadChildEsId[]=$HeadChildEsId;
        $ArrOfMainEsId[$HeadChildEsId]=$EsId;
        $ArrOfNameOfHead[$HeadChildEsId]=$EsName."<br>Grand Total";
        $ArrOfHeadMinMaxMarks[$HeadChildEsId]=$EsPassMarks."/".$EsMaxMarks;
    }
}

$SqlHallTktData="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=2 and ElgStat='1' ";
$ResHallTktData=fexecute($SqlHallTktData);
while($GetHallTktData=farray_fetch($ResHallTktData))
{
    extract($GetHallTktData);
    $ArrOfAdmFormSub[$RgNo]=$Extra1;
}

$SqlHallTktData="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=5 and ElgStat='1' ";
$ResHallTktData=fexecute($SqlHallTktData);
while($GetHallTktData=farray_fetch($ResHallTktData))
{
    extract($GetHallTktData);
    $ArrOfHallTktExtra1[$RgNo]=$Extra1;
}

$SqlExamFormsData="select EfId, AfId, EfFormNo, EfRgId, EfRollNo, EfAprEsId from ExamForms where EfEmId=$EmId and ExmId=$ExmId order by EfCgId, EfRollNo";
$ResExamFormsData=fexecute($SqlExamFormsData);
while($GetExamFormsData=farray_fetch($ResExamFormsData))
{
    extract($GetExamFormsData);
    //$Key=encode('0', $EfId, $AfId, $EfFormNo);
    $ArrOfRollNo[$EfRgId]=$EfRollNo;
    $ArrOfAprEsId[$EfRgId]=$EfAprEsId;
}

$SqlFetchStudentMarks="select RgNo, ChildEsId, ObtMarks from CtStuMarksMaster where ExmId=$ExmId and EmId=$EmId and ChildEsId IN ( '" . implode($ArrOfHeadChildEsId, "', '") . "' )";
$ResFetchStudentMarks=fexecute($SqlFetchStudentMarks);
while($GetFetchStudentMarks=farray_fetch($ResFetchStudentMarks))
{
    extract($GetFetchStudentMarks);
    $NoMarks=0;
    if($ObtMarks==-11.11 or $ObtMarks==-11)
    {
        $ObtMarks="AB";
        $NoMarks=1;
    }
    elseif($ObtMarks=='-12')
    {
        $ObtMarks='NA';
        $NoMarks=1;
    }
    elseif($ObtMarks=='-13')
    {
        $ObtMarks='UF';
        $NoMarks=1;
    }
    
    $ArrOfStudentMarks[$RgNo."_".$ChildEsId]=$ObtMarks;
    if($NoMarks==1 and $_REQUEST['A']=='SUB')
    {
        foreach($ArrayOfEvaluations as $HEvaluations)
        {
            $ArrOfCapMarks[$RgNo."_".$ChildEsId."_".$HEvaluations]=$ObtMarks;
        }
    }
}

if($_REQUEST['A']=='SUB')
{
    //code to fetch only such childesid for which cap module is used
    foreach($ArrOfHeadSectionIsAns as $IndexOfIsAns => $IsAnsStat)
    {
        if($IsAnsStat==1)
        {
            $LookUpForCapMarks[]=$ArrOfHeadChildEsId[$IndexOfIsAns];
        }
    }

    $SqlMarksId="select MarksId as CapMarksId, ChildEsId as CapChildEsId from CtStuMarkMaster where ExmId=$ExmId and EmId=$EmId and EsId=$sel_subject and ChildEsId IN ( '" . implode($LookUpForCapMarks, "', '") . "' )";
    $ResMarksId=fexecute($SqlMarksId);
    while($GetMarksId=farray_fetch($ResMarksId))
    {
        extract($GetMarksId);
        $ArrOfCapMarksId[]=$CapMarksId;
        $ArrOfCapChildEsId[$CapMarksId]=$CapChildEsId;
    }

    $SqlCapMarks="select MarksId, RgNo, EvalType, Marks, Barcode from CtStuMarkEntry where MarksId IN ( '" . implode($ArrOfCapMarksId, "', '") . "' ) and EvalType IN ( '" . implode($ArrayOfEvaluations, "', '") . "' ) and EntryFlag='E'";
    $ResCapMarks=fexecute($SqlCapMarks);
    while($GetCapMarks=farray_fetch($ResCapMarks))
    {
        extract($GetCapMarks);
        $CapMarksChildEsId=$ArrOfCapChildEsId[$MarksId];
        $ArrOfCapMarks[$RgNo."_".$CapMarksChildEsId."_".$EvalType]=$Marks;
        $ArrOfCapBarcode[$RgNo."_".$CapMarksChildEsId."_".$EvalType]=$Barcode;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<?php
$HeaderColspan=4+sizeof($ArrOfNameOfHead)+(sizeof($LookUpForCapMarks)*sizeof($ArrayOfEvaluations));
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><?php echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <?php echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <?php echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <?php echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <?php echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <?php echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <?php echo $EmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><?php echo $ReportName;?></th></tr>
</table>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th nowrap style="text-align:center;">No.</th>
            <th nowrap style="text-align:center;">PR No.</th>
            <th nowrap style="text-align:center;">Seat No.</th>
            <?php
            foreach($ArrOfNameOfHead as $HeadCapChildEsId => $SingleHead)
            {
                $ShowBestCaption="";
                if($_REQUEST['A']=='SUB' and in_array($HeadCapChildEsId,$LookUpForCapMarks))
                {
                    //barcode patch for subjectwise mark list
                    ?>
                        <th nowrap style="text-align:center;"><?php echo $SingleHead."<br> Examiner Barcode "; ?></th>
                    <?php

                    //examiner 1, 2, 3... marks for subjectwise mark list
                    foreach($ArrayOfEvaluations as $HEvaluations)
                    {
                        $ShowBestCaption="<br>Best";
                        ?>
                        <th nowrap style="text-align:center;"><?php echo $SingleHead."<br> Examiner - ".$HEvaluations; ?></th>
                        <?php
                    }
                }
                ?>
                <th nowrap style="text-align:center;"><?php echo $SingleHead.$ShowBestCaption; ?></th>
                <?php
            }
            ?>
            <th nowrap style="text-align:center;">Remark</th>
        </tr>

        <tr>
            <th nowrap style="text-align:center;">-</th>
            <th nowrap style="text-align:center;">-</th>
            <th nowrap style="text-align:center;">Min / Max</th>
            <?php
            foreach($ArrOfHeadMinMaxMarks as $MinMaxCapChildEsId => $SingleHeadMinMaxMarks)
            {
                if($_REQUEST['A']=='SUB' and in_array($MinMaxCapChildEsId,$LookUpForCapMarks))
                {
                    //barcode patch for subjectwise mark list
                    ?>
                        <th nowrap style="text-align:center;">-</th>
                    <?php

                    //examiner 1, 2, 3... marks for subjectwise mark list
                    foreach($ArrayOfEvaluations as $HEvaluations)
                    {
                        ?>
                        <th nowrap style="text-align:center;"><?php echo $SingleHeadMinMaxMarks; ?></th>
                        <?php
                    }
                }
                ?>
                <th nowrap style="text-align:center;"><?php echo $SingleHeadMinMaxMarks; ?></th>
                <?php
            }
            ?>
            <th nowrap style="text-align:center;">-</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $AutoCounts=1;
        foreach($ArrOfRollNo as $IndexRgNo => $SingleRollNo)
        {
        ?>
        <tr>
            <td style="text-align:center;"><?php echo $AutoCounts++; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><?php echo $IndexRgNo; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><?php echo $SingleRollNo; ?></td>
            <?php
            foreach($ArrOfNameOfHead as $ChildEsIdIndex => $SingleHead)
            {
                if($InExEsThPr=='EX')
                {
                    $CheckEsId=$ArrOfMainEsId[$ChildEsIdIndex];
                    if(strpos($ArrOfAdmFormSub[$IndexRgNo], $CheckEsId) == false)
                    {
                        $ArrOfStudentMarks[$IndexRgNo."_".$ChildEsIdIndex]="EX";
                        foreach($ArrayOfEvaluations as $HEvaluations)
                        {
                            $ArrOfCapMarks[$IndexRgNo."_".$ChildEsIdIndex."_".$HEvaluations]="EX";
                        }
                    }
                    elseif(strpos($ArrOfHallTktExtra1[$IndexRgNo], $CheckEsId) == false and strpos($ArrOfAprEsId[$IndexRgNo], $CheckEsId) !== false)
                    {
                        $ArrOfStudentMarks[$IndexRgNo."_".$ChildEsIdIndex]="NE";
                        foreach($ArrayOfEvaluations as $HEvaluations)
                        {
                            $ArrOfCapMarks[$IndexRgNo."_".$ChildEsIdIndex."_".$HEvaluations]="NE";
                        }
                    }

                    if($_REQUEST['A']=='SUB' and in_array($ChildEsIdIndex,$LookUpForCapMarks))
                    {
                        //barcode patch for subjectwise mark list
                        ?>
                            <td nowrap style="text-align:center;"><?php echo $ArrOfCapBarcode[$IndexRgNo."_".$ChildEsIdIndex."_".$HEvaluations]; ?></td>
                        <?php

                        //examiner 1, 2, 3... marks for subjectwise mark list
                        foreach($ArrayOfEvaluations as $HEvaluations)
                        {
                            ?>
                            <td nowrap style="text-align:center;"><?php echo $ArrOfCapMarks[$IndexRgNo."_".$ChildEsIdIndex."_".$HEvaluations]; ?></td>
                            <?php
                        }
                    }
                }
                ?>
                <td nowrap style="text-align:center;"><?php echo $ArrOfStudentMarks[$IndexRgNo."_".$ChildEsIdIndex]; ?></td>
                <?php
            }

            //code to show subject in which candidate is not eligible
            unset($ArrRmkAdmitSub);
            unset($ArrRmkHlTktSub);
            $ArrRmkAdmitSub=array_unique(array_filter(explode("|",$ArrOfAdmFormSub[$IndexRgNo])));
            $ArrRmkHlTktSub=array_unique(array_filter(explode("|",$ArrOfHallTktExtra1[$IndexRgNo])));
            ?>
            <td nowrap style="text-align:left;">
            <?php
            foreach($ArrRmkAdmitSub as $AdmitSub)
            { 
                if(!in_array($AdmitSub,$ArrRmkHlTktSub) and $ArrOfSubjectMaster[$AdmitSub]!='')
                { 
                    echo "NE : ".$ArrOfSubjectMaster[$AdmitSub].", "; 
                }
            }
            ?></td>
        </tr>
        <?php
        }
        ?>
    </tbody>
</table>
</body>
</html>