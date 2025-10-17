<?php
$ShowPagination=1;
require_once("../shared/shared_files.php");
extract($_POST);
?>
<script>
    $("#StudentList").hide();
    $("#BtnPrint5").hide();
</script>
<?php
if(isset($_SESSION['CgId'])){ $CgId=$_SESSION['CgId']; }
if(isset($_SESSION['CfFcId'])){ $CfFcId=$_SESSION['CfFcId']; }
if(isset($_SESSION['login_id'])){ $login_id=$_SESSION['login_id']; }
$SpecialVal = $_REQUEST['spcl_value'];
$SplitSpclVal = explode('|', $SpecialVal);

if($_REQUEST['spcl_value']=='Session')
{
    $ArrBlank=["ExmId","sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#TdFaculty","",".body_overlay","ExamName")');
    exit();
}
elseif($_REQUEST['spcl_value']=='ExamName')
{
    $ArrBlank=["sel_faculty"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#StudentList","",".body_overlay","ExamStatReport")');
    if(PARAM_CONFIG_MODE=='MGM1')
    {
        ?><script>
            setTimeout($("#sel_faculty").attr('onchange','ajax_combo3("ExamActivityStatReportSave.php","#ExamActivityStstReport","#StudentList","",".body_overlay","StuDataBulk")'),1000);
        </script><?php
    }
}
elseif($_REQUEST['spcl_value']=='ExamStatReport' and $sel_faculty!='')
{
    ?>
    <script>
        $("#StudentList").show();
        $("#BtnPrint5").show();
    </script>
    <?php
    include("ExamActivityStatReportTbl.php");
}
elseif ($SplitSpclVal[0] == 'ShowDetailInformation')
{
    $RequestId = $_REQUEST['del_id'];
    $DetailInfoFor = $SplitSpclVal[1];

    $FocusOnId = str_replace("|","_",$RequestId);

    ?>
    <input type="hidden" name="RequestId" id="RequestId" value='<?php echo $RequestId; ?>'>
    <input type="hidden" name="DetailInfoFor" id="DetailInfoFor" value='<?php echo $DetailInfoFor; ?>'>
    <script>
        $("#StudentList").show();
        $("#BtnPrint5").show();

        // To focus on clicked link
        var divPosition = $("#<?php echo $FocusOnId; ?>").offset().top - 150;
        // console.log(divPosition);
        $('html, body').animate({scrollTop: divPosition}, "slow");
        // To focus on clicked link
        
        document.getElementById("ExamActivityStstReport").target = "_blank";
        document.ExamActivityStstReport.action = "ExamActivityStatReportSingle.php";
        document.ExamActivityStstReport.submit();
    </script>
    <?php
}
?>