<?
require_once("../shared/shared_files.php");
extract($_POST);

?><script>$("#ClgLevAdmCount").hide();</script><?

if($_REQUEST['spcl_value']=='HideShowReport' and $sel_session!='')
{
    ?><script>$("#ClgLevAdmCount").show();</script><?php
    ?><script>$("#ClgLevAdmCountCtOfDtWise").show();</script><?php
}
?>