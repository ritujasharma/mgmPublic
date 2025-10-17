<?php
require_once("shared/config.php");
require_once("shared/funclib/func_fetch.php");
require_once("shared/funclib/func_combobox.php");
require_once("shared/funclib/func_alert.php");
require_once("shared/table_config.php");
require_once("shared/combo.php");
extract($_POST);

$spcl_value=$_REQUEST['sel_stud'];
if($spcl_value=="colleges")
{
    select_college("","","","form-control input-sm",""," where CfFcId='$sel_fac'","",'');
}
?>