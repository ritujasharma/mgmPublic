<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=AbsentStudentList.xls");  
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
//data of external ESID
$SqlExternalEsId="select EsId from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsThPr='EX' and EsType='E'";
$ResExternalEsId=fexecute($SqlExternalEsId);
while($GetExternalEsId=farray_fetch($ResExternalEsId))
{
    extract($GetExternalEsId);
    $ArrOfExternalEsId[]=$EsId;
}

//data of external theory ESID
$SqlExternalThEsId="select EsId from ExamSub where EsEmId='$EmId' and EntryStat='1' and EsThPr='TH' and EsType='H' and EsParent IN ( '" . implode($ArrOfExternalEsId, "', '") . "' )";
$ResExternalThEsId=fexecute($SqlExternalThEsId);
while($GetExternalThEsId=farray_fetch($ResExternalThEsId))
{
    extract($GetExternalThEsId);
    $ArrOfExternalThEsId[]=$EsId;
}

//data of external theory marks entry points
$SqlSubjectMaster="select EsName, EsType, EsThPr, EsId, EsPSubId from ExamSub where EsEmId='$EmId' and EntryStat='1' and CfEndOfSub='Y' order by EsPSubId";
$ResSubjectMaster=fexecute($SqlSubjectMaster);
while($GetSubjectMaster=farray_fetch($ResSubjectMaster))
{
    extract($GetSubjectMaster);
    $ChildEsId=GetChildEsId($EsId);
    foreach($ArrOfExternalThEsId as $SingleExternalThEsId)
    {
        if(strpos($ChildEsId, $SingleExternalThEsId) !== false)
        {
            $ArrOfChildEsId[]=$ChildEsId;
            $ArrOfChildEsNm[]=GetMasterName('ExamSub',$EsPSubId)." : ".implode(" : ",GetHeaderName($ChildEsId,'','1'));
        }
    }
}

//absent student data
$SqlStuMarksMaster="select MarksId, RgNo, EsId, ChildEsId from CtStuMarksMaster where ExmId=$ExmId and EmId=$EmId and ChildEsId IN ( '" . implode($ArrOfChildEsId, "', '") . "' ) and EntryFlag='E' and (ObtMarks=-11 or ObtMarks=-11.11)";
$ResStuMarksMaster=fexecute($SqlStuMarksMaster);
while($GetStuMarksMaster=farray_fetch($ResStuMarksMaster))
{
    extract($GetStuMarksMaster);
    $ArrOfAbsentStudents[$RgNo."_".$ChildEsId]=$RgNo;
}

$UniqueRgNo=array_unique($ArrOfAbsentStudents);

$SqlExamForms="select EfCgId, EfRgId, EfRollNo from ExamForms where ExmId=$ExmId and EfEmId=$EmId and EfRgId IN ( '" . implode($UniqueRgNo, "', '") . "' ) order by EfCgId, EfRollNo";
$ResExamForms=fexecute($SqlExamForms);
while($GetExamForms=farray_fetch($ResExamForms))
{
    extract($GetExamForms);
    $ArrOfExamForms[]=array('EfCgId'=>$EfCgId, 'EfRgId'=>$EfRgId, 'EfRollNo'=>$EfRollNo);
}

$HeaderColspan=3+sizeof($ArrOfChildEsNm);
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
            foreach($ArrOfChildEsNm as $SingleChildEsNm)
            {
                ?>
                <th nowrap style="text-align:center;"><?php echo $SingleChildEsNm; ?></th>
                <?php
            }
            ?>
        </tr>
    </thead>
    <tbody>
    <?php
    foreach($ArrOfExamForms as $SingleExamForms)
    {
        $StudentRoll=$SingleExamForms['EfRollNo'];
        $StudentRgNo=$SingleExamForms['EfRgId'];
        ?>
        <tr style="margin-top:10;margin-bottom:10;">
            <td style="text-align:center;"><? echo ++$Counter; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $PROV_PRN_IDENTIFIER.$StudentRgNo;?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $StudentRoll;?></td>
            <?php
            foreach($ArrOfChildEsId as $SingleChildEsd)
            {
                $IsAbsent="-";
                if($ArrOfAbsentStudents[$StudentRgNo."_".$SingleChildEsd])
                {
                    $IsAbsent="AB";
                }
            ?>
                <td style="text-align:center;mso-number-format:'@';"><? echo $IsAbsent;?></td>
            <?php
            } 
            ?>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
</body>
</html>