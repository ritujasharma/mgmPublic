<?php
$JqueryInclude='1'; 
require_once("../shared/shared_files.php");
extract($_POST);
header("Content-type: application/octet-stream");  
header("Content-Disposition: attachment; filename=ChecklistReport.xls");  
header("Pragma: no-cache");  
header("Expires: 0");  

$ReportName="Barcode List Report";

$login_id=$_SESSION['login_id'];
$SnName=GetSnName($sel_session);
$SnSrNo=GetSnSrNo($sel_session);
$ExmSrNo=GetExmSrNo($ExmId);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$FacName=GetMasterName('Faculty',$sel_faculty);
$CoName=GetMasterName("Courses",$sel_course);
$BrName=GetMasterName("branch",$sel_branch);

$SqlIsAnsMaster="select EsId, EsPSubId from ExamSub where EsEmId=$EmId and CfIsAns=1 and EntryStat='1'";
$ResIsAnsMaster=fexecute($SqlIsAnsMaster);
while($GetIsAnsMaster=farray_fetch($ResIsAnsMaster))
{
    extract($GetIsAnsMaster);
    $AnsHeadChildEsId=GetChildEsId($EsId);
    $ArrOfNameOfAnsHead[$AnsHeadChildEsId]=GetMasterName('ExamSub',$EsPSubId)."<br>".implode("<br>",GetHeaderName($AnsHeadChildEsId,'','1'));
}

$SqlHallTktData="select RgNo, Extra1 from CtStuWrkFlwElgMaster where ElgStat=1 and  ExmId=$ExmId and EmId=$EmId and WrkFlwId=5";
$ResHallTktData=fexecute($SqlHallTktData);
while($GetHallTktData=farray_fetch($ResHallTktData))
{
    extract($GetHallTktData);
    $ArrOfHallTktExtra1[$RgNo]=$Extra1;
}

$SqlExamFormsData="select EfRgId, EfRollNo, EfAprEsId, EfCgId from ExamForms where EfEmId=$EmId and ExmId=$ExmId order by EfCgId, EfRollNo";
$ResExamFormsData=fexecute($SqlExamFormsData);
while($GetExamFormsData=farray_fetch($ResExamFormsData))
{
    extract($GetExamFormsData);
    $ArrOfClgId[$EfRgId]=$EfCgId;
    $ArrOfRollNo[$EfRgId]=$EfRollNo;
    $ArrOfAprEsId[$EfRgId]=$EfAprEsId;
    $ArrofAllRgNo[]=$EfRgId;
}

$ArrOfUniqueCgId=array_unique($ArrOfClgId);

$SqlClgMaster="select CgId, CgCode from Colleges where CgId IN ( '" . implode($ArrOfUniqueCgId, "', '") . "' ) and EntryStat='1'";
$ResClgMaster=fexecute($SqlClgMaster);
while($GetClgMaster=farray_fetch($ResClgMaster))
{
    extract($GetClgMaster);
    $ArrOfClgCodes[$CgId]=$CgCode;
}

$SqlBarcodeMaster="select EfRgId, ChildEsId, AnsExmBarcode from AnsExmPrintMaster where ExmId=$ExmId and EmId=$EmId and AnsStat=1 and EntryStat=1 and AnsBundleStat=1";
$ResBarcodeMaster=fexecute($SqlBarcodeMaster);
while($GetBarcodeMaster=farray_fetch($ResBarcodeMaster))
{
    extract($GetBarcodeMaster);
    $ArrOfBarcodes[$EfRgId."_".$ChildEsId]=$AnsExmBarcode;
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

$SqlIcrName="select RgNo, $NameColumns as StudentName from icrregnforms where CfCoId='$sel_course' and RgNo IN ( '" . implode($ArrofAllRgNo, "', '") . "' )";
$ResIcrName=fexecute($SqlIcrName);
while($GetIcrName=farray_fetch($ResIcrName))
{
    extract($GetIcrName);
    $ArrOfStudentName[$RgNo]=$StudentName;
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
$HeaderColspan=5+sizeof($ArrOfNameOfAnsHead);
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
            <th nowrap style="text-align:center;">College Code</th>
            <th nowrap style="text-align:center;">PR No.</th>
            <th nowrap style="text-align:center;">Seat No.</th>
            <th nowrap style="text-align:left;">Candidate Name</th>
            <?php
            foreach($ArrOfNameOfAnsHead as $SinglefNameOfAnsHead)
            {
                ?><th nowrap style="text-align:center;"><?php echo $SinglefNameOfAnsHead; ?></th><?php
            }
            ?>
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
            <td style="text-align:center;mso-number-format:'@';"><?php echo $ArrOfClgCodes[$ArrOfClgId[$IndexRgNo]]; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><?php echo $IndexRgNo; ?></td>
            <td style="text-align:center;mso-number-format:'@';"><?php echo $SingleRollNo; ?></td>
            <td style="text-align:left;mso-number-format:'@';"><?php echo $ArrOfStudentName[$IndexRgNo]; ?></td>
            <?php
            foreach($ArrOfNameOfAnsHead as $ChildEsId => $SinglefNameOfAnsHead)
            {
                ?><td nowrap style="text-align:center;"><?php echo $ArrOfBarcodes[$IndexRgNo."_".$ChildEsId]; ?></td><?php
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