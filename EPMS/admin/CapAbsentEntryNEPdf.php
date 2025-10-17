<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=NotEligibleStudentList.xls");  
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
?>
<html>
<head>
</head>
<body>
<?php
//subject master
$SqlSubjectMaster="select EsId, EsName from ExamSub where EsEmId=$EmId and EntryStat=1 and EsType='S' order by EsId";
$ResSubjectMaster=fexecute($SqlSubjectMaster);
while($GetSubjectMaster=farray_fetch($ResSubjectMaster))
{
    extract($GetSubjectMaster);
    $ArrOfExamSub[$EsId]=$EsName;
}

//Admission Student Data
$SqlAllData="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=2 and ElgStat=1 and FormStat=1";
$ResAllData=fexecute($SqlAllData);
while($GetAllData=farray_fetch($ResAllData))
{
    extract($GetAllData);
    $ArrayOfAllData[$RgNo]=$Extra1;
}

//Exam form data
$SqlExmForm="select EfRgId, EfRollNo from ExamForms where ExmId=$ExmId and EfEmId=$EmId and EfPayStat='E'";
$ResExmForm=fexecute($SqlExmForm);
while($GetExmForm=farray_fetch($ResExmForm))
{
    extract($GetExmForm);
    $ArrayOfExamFormData[$EfRgId]=$EfRollNo;
}

//Hallticket Student Data
$SqlAllData="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=5 and ElgStat=1";
$ResAllData=fexecute($SqlAllData);
while($GetAllData=farray_fetch($ResAllData))
{
    extract($GetAllData);
    $ArrayOfHallTktData[$RgNo]=$Extra1;
}

$HeaderColspan=3+sizeof($ArrOfExamSub);
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><? echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <? echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
</table>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th nowrap style="text-align:center;">Sr.No.</th>
            <th nowrap style="text-align:center;">PR No.</th>
            <th nowrap style="text-align:center;">Roll No.</th>
            <?php
            foreach($ArrOfExamSub as $SingleExamSub)
            {
                ?>
                <th nowrap style="text-align:center;"><?php echo $SingleExamSub; ?></th>
                <?php
            }
            ?>
        </tr>
    </thead>
    <tbody>
    <?php
    foreach($ArrayOfAllData as $AllRgNo => $SingleOfAllData)
    {
        $AllRollNo=$ArrayOfExamFormData[$AllRgNo];
        $HallTktSub=$ArrayOfHallTktData[$AllRgNo];
        $SingleExamSub1='';
        foreach($ArrOfExamSub as $EsId => $SingleExamSub)
        {
            if(strpos($SingleOfAllData,"|".$EsId."|")===false)
            {
                $SingleExamSub1='EX';
            }

            if(strpos($HallTktSub,"|".$EsId."|")===false and $SingleExamSub!='NE')
            {
                $SingleExamSub1='NE';
            }
        } 
        
        if($SingleExamSub1=='NE')
        {
        ?>
        <tr style="margin-top:10;margin-bottom:10;">
            <td style="text-align:center;"><? echo ++$Counter; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AllRgNo;?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AllRollNo;?></td>
            <?php
            foreach($ArrOfExamSub as $EsId => $SingleExamSub)
            {
                $SingleExamSub='';
                if(strpos($SingleOfAllData,"|".$EsId."|")===false)
                {
                    $SingleExamSub='EX';
                }

                if(strpos($HallTktSub,"|".$EsId."|")===false and $SingleExamSub!='EX')
                {
                    $SingleExamSub='NE';
                }
            ?>
                <td style="text-align:center;mso-number-format:'@';"><? echo $SingleExamSub;?></td>
            <?php
            } 
            ?>
        </tr>
        <?php
        }
    }
    ?>
    </tbody>
</table>
</body>
</html>