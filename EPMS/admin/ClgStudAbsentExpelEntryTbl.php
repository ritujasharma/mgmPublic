<?php
session_start();
$CenterId=$_SESSION['CenterId'];
$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
extract($_POST);
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center" width="10%">No.</th>
            <th style="text-align:center" width="10%">PR No.</th>
            <th style="text-align:center" width="10%">Seat No.</th>
            <th style="text-align:left" width="60%">Candidate Name</th>
            <th style="text-align:center" width="10%">Status</th>
        </tr>
    </thead>
    <tbody>
<?php
$SqlStudentData="select a.EfId, a.EfRgId, a.EfRollNo, a.AfId from ExamForms as a inner join CtStuWrkFlwElgMaster as b on a.EfRgId=b.RgNo and a.EfEmId=b.EmId and a.ExmId=b.ExmId where a.EfEmId='$EmId' and a.ExmId='$ExmId' and a.EfCgId='$sel_college' and b.EmId='$EmId' and b.WrkFlwId='5' and b.ExmId='$ExmId' and b.ElgStat=1 and  b.Extra1 like '%|$sel_subject|%'";

$perPage = new PerPage("30");
$paginationlink = "ClgStudAbsentExpelEntryTbl.php?page=";
$formid='#StudAbsentExpell';
$responseid='#StudentMarksList';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"])) {
    $page = $_REQUEST["page"];
}
$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }
$Query =  $sql . " limit " . $start . "," . $perPage->perpage; 
if(empty($rowcount)) 
{
    $Result  = mysqli_query($conn,$SqlStudentData);
    $rowcount=mysqli_num_rows($Result);
}

?><script>
    $("#rowcount").val('<?php echo $rowcount; ?>');
</script><?php
$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);

$SqlStudentData=$SqlStudentData. " limit " . $start . "," . $perPage->perpage; 
$ResStudentData=fexecute($SqlStudentData);
while($GetStudentData=farray_fetch($ResStudentData))
{
    extract($GetStudentData);
    $ArrOfEfRgId[]=$EfRgId;
    $ArrOfAfId[]=$AfId;
    $ArrOfEfId[]=$EfId;
    $Queryicrregnforms="select concat(Name,' ',Father,' ',CfLastName) as FullName, CfIsProv from icrregnforms where RgNo='$EfRgId' and CfCoId='$sel_course' limit 1";
    $ResQueryicrregnforms=fexecute($Queryicrregnforms);
    $DataQueryicrregnforms=farray_fetch($ResQueryicrregnforms);
    $StudName=$DataQueryicrregnforms['FullName'];
    $CfIsProv=$DataQueryicrregnforms['CfIsProv'];
    $PROV_PRN_IDENTIFIER='';
    
    if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
    {
        $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
    }
    ?>
    <tr>
        <td style="text-align:center"><?php echo ++$Count;?></td>
        <td style="text-align:center"><?php echo $PROV_PRN_IDENTIFIER.$EfRgId; ?></td>
        <td style="text-align:center"><?php echo $EfRollNo; ?></td>
        <td style="text-align:left"><?php echo $StudName; ?></td>
        <td style="text-align:center;">
        <?php SelectCodes("","","","StudStat_".$EfRgId,'',$compl,"","Exm_Atnd"); ?>
        </td>
    </tr>
<?php
}
?>
    </tbody>
</table>
<?php
    $child_es_id=GetChildEsId($EndOfSeq);
    $SqlToFetchEarlierStatus="select id, status, rg_no from stu_exam_attendance where exm_id='$ExmId' and em_id='$EmId' and child_es_id='$child_es_id' and is_active='1' and rg_no in ( '" . implode($ArrOfEfRgId, "', '") . "' )";
    $ResToFetchEarlierStatus=fexecute($SqlToFetchEarlierStatus);
    while($GetToFetchEarlierStatus=farray_fetch($ResToFetchEarlierStatus))
    {
        extract($GetToFetchEarlierStatus);
        $ArrOfStatusValu[]=$status;
        $ArrOfStatusRgNo[]=$rg_no;
        ?>
        <input type="hidden" name="EarlierArrOfStatusRgNo[]" id="EarlierArrOfStatusRgNo[]" value="<?php echo $rg_no; ?>">
        <input type="hidden" name="EarlierArrOfStatusValu[]" id="EarlierArrOfStatusValu[]" value="<?php echo $status; ?>">
        <input type="hidden" name="EarlierArrOfStatusAuto[]" id="EarlierArrOfStatusAuto[]" value="<?php echo $id; ?>">
        <?php
    }

    foreach($ArrOfEfRgId as $Index1 => $SingleRgId)
    {
        if(in_array($SingleRgId,$ArrOfStatusRgNo))
        {
            $StatOfCond=$ArrOfStatusValu[array_search($SingleRgId,$ArrOfStatusRgNo)];
        }
        else
        {
            $StatOfCond=1;
            $NotSaved="True";
        }
        ?>
        <input type="hidden" id="HidArrOfRgNo[]" name="HidArrOfRgNo[]" value="<?php echo $SingleRgId; ?>">
        <input type="hidden" id="HidArrOfAfId[]" name="HidArrOfAfId[]" value="<?php echo $ArrOfAfId[$Index1]; ?>">
        <input type="hidden" id="HidArrOfEfId[]" name="HidArrOfEfId[]" value="<?php echo $ArrOfEfId[$Index1]; ?>">
        <script>$("#StudStat_<?php echo $SingleRgId; ?>").val('<?php echo $StatOfCond; ?>');</script>
        <?php
    }
?>
<input type='hidden' name='page_href' id='page_href' value='<?php echo $page; ?>'>
<?php
if(!empty($perpageresult))
{
    ?> 
    <font style='color:red;font-weight:bold;float:right'>Note: Please Click On Save Button To Save Status Before Moving To Next Page.</font>
    <br>
    <br>
    <div id="pagination"><?php echo $perpageresult; ?></div> <?php
}
if($NotSaved=='True')
{
    new_alert('fa fa-warning', 'WARNING', 'This status is not saved. Please click on save button to save...!', 'Red', 'close');
    exit();
}