<?php
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
session_start();
$ZoneId=$_SESSION['ZoneId'];
$login_id=$_SESSION['login_id'];
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
?>
<table id="myTable" class="table table-hover abc">
    <thead>
        <tr>
            <th style="text-align:center">No.</th>
            <!-- <th style="text-align:left">Faculty</th>
            <th style="text-align:left">Course</th>
            <th style="text-align:left">Branch</th>
            <th style="text-align:left">Exam</th> -->
            <th style="text-align:left">Center</th>
            <th style="text-align:left">Subject</th>
            <th style="text-align:left">Medium</th>
            <th style="text-align:center">Action</th>
            <th style="text-align:center">Print</th>
        </tr>
    </thead>
    <tbody>
<?php
$SqlZoneConfiguration="select * from zone_center_subject_assign where exm_id='$ExmId' and zone_id='$ZoneId' and is_active='1'";
$perPage = new PerPage("10");
$paginationlink = "ZoneLvlMarksEntryTbl.php?page=";
$formid='#ZoneLvlMarksEntry';
$responseid='#MarksEntryData';
$loaderclass='.body_overlay';
$page = 1;
if(!empty($_REQUEST["page"])) {
    $page = $_REQUEST["page"];
}
$start = ($page-1)*$perPage->perpage;
if($start < 0) { $start = 0; }

if(empty($rowcount)) 
{
    $Result  = mysqli_query($conn,$SqlZoneConfiguration);
    $rowcount=mysqli_num_rows($Result);
}
$SqlZoneConfiguration =  $SqlZoneConfiguration . " limit " . $start . "," . $perPage->perpage; 
?><script>
    $("#rowcount").val('<?php echo $rowcount; ?>');
</script><?php
$perpageresult = $perPage->getAllPageLinks($rowcount,$paginationlink,$formid,$responseid,$loaderclass);

$ResZoneConfiguration=fexecute($SqlZoneConfiguration);
while($GetZoneConfiguration=farray_fetch($ResZoneConfiguration))
{        
    extract($GetZoneConfiguration);
    $FacultyName=GetMasterName($MasterName,$MasterId);
    $CourseName=GetMasterName($MasterName,$MasterId);
    $BranchName=GetMasterName($MasterName,$MasterId);
    $ExamName=GetMasterName('Exams',$em_id);
    $CenterName=GetMasterName('Colleges',$center_id);
    $SubjectName=GetMasterName('ExamSub',$es_id);
    $MediumName=GetMasterName('LanguageMaster',$es_medium_id);

    $GetIdOfExtTheory=get_val("select EsId from ExamSub where EsEmId='$em_id' and EsPSubId='$es_id' and EsType='H' and EsThPr='TH' and EntryStat='1' and EsParent IN (select EsId from ExamSub where EsParent='$es_id' and EsPSubId='$es_id' and EsEmId='$em_id' and EsType='E' and EsThPr='EX' and EntryStat='1')","EsId");
    ?>
    <tbody>
        <tr>
            <td style="text-align:center"><? echo ++$Counts+$start; ?></td>
            <!-- <td style="text-align:left"></td>
            <td style="text-align:left"></td>
            <td style="text-align:left"></td>
            <td style="text-align:left"><?php //echo $ExamName; ?></td>-->
            <td style="text-align:left"><?php echo $CenterName; ?></td>
            <td style="text-align:left"><?php echo $SubjectName; ?></td>
            <td style="text-align:left"><?php echo $MediumName; ?></td>
            <td style="text-align:center"><a href="ZoneMarksEntry.php?id=<?php echo base64_encode($id); ?>&EndOfSeq=<? echo base64_encode($GetIdOfExtTheory); ?>" style="color: blue;background-color: transparent;">Enter Marks</a>
            </td>
            <td style="text-align:center">
                <a href="ZoneLvlMarksEntryPdf.php?Acadyear=<?php echo base64_encode($sel_session); ?>&ExmId=<?php echo base64_encode($ExmId); ?>&Center=<?php echo base64_encode($center_id); ?>&EndOfSeq=<? echo base64_encode($GetIdOfExtTheory); ?>&sub=<?php echo base64_encode($es_id); ?>&medium=<?php echo base64_encode($es_medium_id); ?>" id="btn_print" target="_blank">
                    <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 15px;"></i>
                </a>
            </td>
        </tr>
    </tbody>
    <?
}
?>
</table>
<input type='hidden' name='page_href' id='page_href' value='<?php echo $page; ?>'>
<?php
if(!empty($perpageresult))
{
    ?>
    <div id="pagination"><?php echo $perpageresult; ?></div> 
    <?php
}