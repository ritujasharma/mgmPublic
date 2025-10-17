<?php
session_start();
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);

if($HidCgId!='')
{
    $sel_college=$HidCgId;
}
?>
<table id="mytable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center" width="10%">Sr. No.</th>
            <th style="text-align:center" width="10%">Seat No.</th>
            <th style="text-align:left" width="60%">Candidate Name</th>
            <th style="text-align:center" width="10%">Status</th>
            <th style="text-align:center" width="10%">Marks Obtained</th>
        </tr>
    </thead>
    <tbody>
<?php
$SqlStudentData="select concat(StuFirstNameEng,' ',StuMidNameEng,' ',StuLastNameEng) as StudName, b.StudReqStuId, b.StudReqRollNo, b.StudReqId from TabStuPersonal as a inner join PreAdmStudRequest as b on a.StuId=b.StudReqStuId where a.StuStat='1' and b.StudReqStat='1' and b.StudReqAdmModeId=$AdmModeId and b.StudReqSnNo=$sel_session and b.StudReqCent='$sel_college' and b.StudReqRollNo!='' and b.StudReqCent!='0' order by StudReqRollNo";
$perPage = new PerPage("50");
$paginationlink = "PreAdmExamAttendTbl.php?page=";
$formid='#PreAdmExamAttend';
$responseid='#ShowStudList';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"])) {
    $page = $_REQUEST["page"];
}

$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }
$Query =  $sql . " limit " . $start . "," . $perPage->perpage; 
$Result  = mysqli_query($conn,$SqlStudentData);
$rowcount=mysqli_num_rows($Result);
?><script>
    $("#rowcount").val('<?php echo $rowcount; ?>');
</script>
<?php
$SqlStudentData=$SqlStudentData. " limit " . $start . "," . $perPage->perpage;
$ResStudentData=fexecute($SqlStudentData);
while($GetStudentData=farray_fetch($ResStudentData))
{
    extract($GetStudentData);
    $ArrOfStudReqStuId[]=$StudReqStuId;
    ?>
    <tr>
        <td style="text-align:center"><?php echo ++$Count;?></td>
        <td style="text-align:center"><?php echo $StudReqRollNo; ?></td>
        <td style="text-align:left"><?php echo $StudName; ?></td>
        <td style="text-align:center;"><?php SelectCodes("","","","StudStat_".$StudReqStuId,'',$compl,"","Exm_Atnd"); ?></td>
        <td style="text-align:center;"><span name='StudMark_<?php echo $StudReqStuId; ?>' id='StudMark_<?php echo $StudReqStuId; ?>'></span></td>
        <input type="hidden" id="HidArrOfStudReqStuId[]" name="HidArrOfStudReqStuId[]" value="<?php echo $StudReqStuId; ?>">
        <input type="hidden" id="HidArrOfStudReqRollNo[]" name="HidArrOfStudReqRollNo[]" value="<?php echo $StudReqRollNo; ?>">
        <input type="hidden" id="HidArrOfStudReqId[]" name="HidArrOfStudReqId[]" value="<?php echo $StudReqId; ?>">
    </tr>
<?php
}
?>
    </tbody>
</table>
<input type='hidden' name='page_href' id='page_href' value='<?php echo $page; ?>'>
<?php
$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);
if(!empty($perpageresult))
{
    ?> 
    <font style='color:red;font-weight:bold;float:right'>Note: Please Click On Save Button To Save Status Before Moving To Next Page.</font>
    <br>
    <br>
    <div id="pagination"><?php echo $perpageresult; ?></div> <?php
}

$SqlExmAttendPresent="select Id, StudStatus, StudMarks, StudReqId, StuId from PreAdmAttendMarks where StuSnNo='$sel_session' and AdmModeId='$AdmModeId' and StuId IN ( '" . implode($ArrOfStudReqStuId, "', '") . "' )";
$ResExmAttendPresent=fexecute($SqlExmAttendPresent);
while($GetExmAttendPresent=farray_fetch($ResExmAttendPresent))
{
    extract($GetExmAttendPresent);
    $ArrOfStatusValu[]=$StudStatus;
    $ArrOfMarksValu[]=$StudMarks;
    $ArrOfStatusRgNo[]=$StuId;
    ?>
    <input type="hidden" name="EarlierArrOfStatusValu[]" id="EarlierArrOfStatusValu[]" value="<?php echo $StudStatus; ?>">
    <input type="hidden" name="EarlierArrOfStatusStuId[]" id="EarlierArrOfStatusStuId[]" value="<?php echo $StuId; ?>">
    <input type="hidden" name="EarlierArrOfStatusAutoId[]" id="EarlierArrOfStatusAutoId[]" value="<?php echo $Id; ?>">
    <?
}

foreach($ArrOfStudReqStuId as $Index1 => $SingleStuId)
{
    if(in_array($SingleStuId,$ArrOfStatusRgNo))
    {
        $StatOfCond=$ArrOfStatusValu[array_search($SingleStuId,$ArrOfStatusRgNo)];
        $CetMarks=$ArrOfMarksValu[array_search($SingleStuId,$ArrOfStatusRgNo)];
    }
    else
    {
        $StatOfCond=1;
        $NotSaved="True";
    }
    ?>
    <script>
        $("#StudStat_<?php echo $SingleStuId; ?>").val('<?php echo $StatOfCond; ?>');
        $("#StudMark_<?php echo $SingleStuId; ?>").text('<?php echo $CetMarks; ?>');
    </script>
    <?php
}

if($NotSaved=='True')
{
    new_alert('fa fa-warning', 'WARNING', 'This status is not saved. Please click on save button to save...!', 'Red', 'close');
    exit();
}