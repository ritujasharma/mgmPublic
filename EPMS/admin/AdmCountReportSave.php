<?
session_start();
require_once("../shared/shared_files.php");
extract($_POST);
$CgSnId = $_SESSION['CgId'];
$SpclValue=$_REQUEST['spcl_value'];
$SplitSpclVal = explode('|', $SpclValue);

if ($CgSnId != '') { $ClgCondi = " AND CfCgId = '$CgSnId'"; }
?><script>$(".abc").hide();$("#Entpdf").hide();</script><?php

if($SpclValue=="Session")
{
    $ValidArray = ['FacId','sel_level'];
    foreach($ValidArray as $key => $HtmlEle){ ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php }
}
elseif($SpclValue=="Faculty")
{
    $ValidArray=["sel_level"];
    foreach($ValidArray as $key => $HtmlEle){ ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php }
    
    ?><script>$(".abc").hide(); $(".abc").show(); $("#Entpdf").show(); $(".Print").show(); </script><?
    // include("AdmCountReportTbl.php");
}
elseif ($SpclValue == 'CoLevel') 
{
    $ValidArr = ['sel_session','FacId'];
    foreach ($ValidArr as $key => $HtmlEle)
    {
        if ($$HtmlEle == '')
        {
            ?><script>$('#FacId').val('');</script><?php
            new_alert('fa fa-warning', 'WARNING', 'Please Select Academic Year...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    ?><script>$(".abc").hide(); $(".abc").show(); $("#Entpdf").show(); $(".Print").show(); </script><?
    include("AdmCountReportTbl.php");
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
        $("#ShowStudList").show();

        // To focus on clicked link
        var divPosition = $("#<?php echo $FocusOnId; ?>").offset().top - 150;
        // console.log(divPosition);
        $('html, body').animate({scrollTop: divPosition}, "slow");
        // To focus on clicked link
        
        document.getElementById("AdmCountReport").target = "_blank";
        document.AdmCountReport.action = "AdmCountReportSingle.php";
        document.AdmCountReport.submit();
    </script>
    <?php
}
?>