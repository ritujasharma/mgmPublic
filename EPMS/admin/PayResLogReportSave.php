<?php
// require_once("../shared/shared_files.php");
require_once ("../shared/config.php");
require_once ("../shared/funclib/func_fetch.php");
require_once ("../shared/funclib/func_combobox.php");
require_once ("../shared/funclib/func_alert.php");
require_once ("../shared/combo.php");
require_once ("../shared/ParamConfig.php");
require_once ("../shared/CustomFunctions.php");
require_once ("../shared/ApiFunctions.php");
require_once("../shared/pagination.class.php");
 // $CurrentTime = "2021-02-18";
$CurrentTime = date('Y-m-d');
$SpecialValue=$_REQUEST['spcl_value'];

if($SpecialValue == 'feeTyp')
{
    ?> <script type="text/javascript">$(".abc").hide();$("#Excel").prop('disabled', true);</script> <?php
	$ValidArray=['PayStat'];
    foreach($ValidArray as $HtmlEle) { ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php }
}
elseif($SpecialValue == 'From')
{
    ?> <script type="text/javascript">$(".abc").hide();$("#Excel").prop('disabled', true);</script> <?php
	$ValidArray=['ToDate'];
    foreach($ValidArray as $HtmlEle) { ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php }
}
elseif($SpecialValue == 'To')
{
    ?> <script type="text/javascript">$(".abc").hide();$("#Excel").prop('disabled', true); </script> <?php
    if ($ToDate < $FromDate)
    {
    	new_alert('fa fa-warning', 'WARNING', 'To Date Must Be Greater Than From Date...!', 'Red', 'close','','','');
        exit();
    }
}
elseif($SpecialValue == 'View')
{
	?><script type="text/javascript">$("#Excel").prop('disabled', false); </script><?
	$ValidArray=['feeTyp','PayStat'];
	
	foreach($ValidArray as $HtmlEle)
    {
        if($$HtmlEle=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
            exit();
        }
    }
    ?> <script type="text/javascript">$(".abc").show(); </script> <?php
	include 'PayResLogReportTbl.php';
}