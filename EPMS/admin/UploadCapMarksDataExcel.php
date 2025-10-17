<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);

//subject master
$ExplodeAnsChildEsId=array_filter(explode("|",$AnsChildEsId));
$EsPSubId=$ExplodeAnsChildEsId[1];
$SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($AnsChildEsId,'','1'));

header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=".$SingleChildEsNm.".xls");  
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
//Admission Student Data
$SqlAllData="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=2 and ElgStat=1  and Extra1 like '%|$EsPSubId|%' and FormStat=1";
$ResAllData=fexecute($SqlAllData);
while($GetAllData=farray_fetch($ResAllData))
{
    extract($GetAllData);
    $ArrayOfAllData[$RgNo]=$Extra1;
}

//Hallticket Student Data
$SqlAllData="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ExmId=$ExmId and EmId=$EmId and WrkFlwId=5 and Extra1 like '%|$EsPSubId|%' and ElgStat=1";
$ResAllData=fexecute($SqlAllData);
while($GetAllData=farray_fetch($ResAllData))
{
    extract($GetAllData);
    $ArrayOfHallTktData[$RgNo]=$Extra1;
}

//Exam form data
$SqlExmForm="select EfRgId, EfRollNo from ExamForms where ExmId=$ExmId and EfEmId=$EmId and EfPayStat='E' and EfAprEsId like '%|$EsPSubId|%'";
$ResExmForm=fexecute($SqlExmForm);
while($GetExmForm=farray_fetch($ResExmForm))
{
    extract($GetExmForm);
    $ArrayOfExamFormData[$EfRgId]=$EfRollNo;
}

$HeaderColspan=5;
?>
<table id="myTable" class="table table-hover abc" style="border:2px solid rgba(0,0,0,0.87)">
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center"><? echo UNIVERSITY_NAME_HALLTICKET; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Academic Session : <? echo $SnName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Name of Examination : <? echo $ExmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Faculty : <? echo $FacName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Course : <? echo $CoName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Branch : <? echo $BrName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Exam : <? echo $EmName; ?></th></tr>
    <tr nowrap><th colspan="<? echo $HeaderColspan; ?>" style="text-align:Center">Subject Details : <? echo $SingleChildEsNm; ?></th></tr>
</table>

<table border="1" width="100%" style="border-collapse: collapse;">
    <thead>
        <tr>
            <th nowrap style="text-align:center;">Sr.No.</th>
            <th nowrap style="text-align:center;">PR No.</th>
            <th nowrap style="text-align:center;">Roll No.</th>
            <th nowrap style="text-align:center;">Examiner</th>
            <th nowrap style="text-align:center;">Marks Obtained</th>
        </tr>
    </thead>
    <tbody>
    <?php
    foreach($ArrayOfHallTktData as $AllRgNo => $SingleOfAllData)
    {
        ?>
        <tr style="margin-top:10;margin-bottom:10;">
            <td style="text-align:center;"><? echo ++$Counter; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $AllRgNo;?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo $ArrayOfExamFormData[$AllRgNo];?></td>
            <td style="text-align:center;mso-number-format:'@';"><? echo "E".$Exminr;?></td>
            <td style="text-align:center;mso-number-format:'@';"></td>
        </tr>
        <?php
    }
    ?>
    </tbody>
</table>
</body>
</html>