<?
session_start();
require_once("../shared/shared_files.php");
extract($_POST);
$SpclValue=$_REQUEST['spcl_value'];
?><script>$(".abc").hide();$("#Entpdf").hide();</script><?php

if($SpclValue=="Session")
{
    $ValidArray = ['sel_faculty'];
    foreach($ValidArray as $key => $HtmlEle){ ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php }
}
elseif($SpclValue=="Faculty")
{
    $ValidArray=["sel_level"];
    foreach($ValidArray as $key => $HtmlEle){ ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?php }
    
    ?><script>$(".abc").hide();</script><?php
}
elseif ($SpclValue == 'StudStatistics') 
{
    if (empty($sel_faculty)) 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Faculty...!', 'Red', 'close','','','','sel_faculty');
            exit();
    }
    if (empty($stuCntTyp)) 
    {
        new_alert('fa fa-warning', 'WARNING', 'Please Select Count For...!', 'Red', 'close');
            exit();
    }
    ?><script>$(".abc").hide(); $(".abc").show();</script><?php
    include("StuCountStatTbl.php");
}
?>