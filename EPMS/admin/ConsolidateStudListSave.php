<?
require_once("../shared/shared_files.php");
extract($_POST);

?><script>$("#Show_list").hide();</script><?

if($_REQUEST['spcl_value']=='ShowReport' and $sel_session!='')
{

    ?><script>$("#Show_list").show();</script><?  
}
?>