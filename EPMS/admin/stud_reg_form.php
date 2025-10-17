
<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

?>
<script type="text/javascript">
   
   function valAlphabetic(evt) {
       var charCode;
       var e = evt; 
       charCode = (e.which) ? e.which : event.keyCode;
       if (charCode >= 97 && charCode <= 122 || charCode >= 65 && charCode <= 90 || charCode == 8 || charCode == 32) {
           return true;
       }
       else {
           return false;
       }
   }
</script>
<script type="text/javascript">
   $(document).ready(function () {
       debugger;
       try {
           enableTyping(new Array('txt_lname_mar','txt_fname_mar','txt_mname_mar','txt_mothname_mar'), null, 'NAME', 'mr_in',false);
       }
       catch (err) { alert("CDN Error".err); }
   });
</script>
<?
if(PARAM_CONFIG_MODE=="MGM")
{
	require("stud_reg_form_mgm.php");
}
elseif(PARAM_CONFIG_MODE=="MUHS")
{
	$ip=getUserIP();
	$m_mode=trim($_REQUEST['mode']);
	$FormNo=$sid=$_SESSION['FormNo'];
	$m_uniq_id=$uniq_id=$_SESSION['uniq_id'];

	if($_GET['UniqId'])
	{
	    $m_uniq_id=$uniq_id=$_GET['UniqId'];
	    $FormNo=$sid=$_GET['FormNo'];
	}
	if($sid){	$condition="FormNo='$sid'";	}
	elseif($m_mode=='view'){ 	$condition="FormNo='$FormNo'";	}
	
	$CfQuotaId=get_val("select CfQuotaId from " . TABLE_ICRREGN . " where $condition AND CfQuotaId=''","CfQuotaId");
	if($CfQuotaId=='0' or empty($FormNo))
	{
		$filename="stud_reg_form_muhs_short.php";
		//$filename="stud_reg_form_muhs.php";
	}
	else
	{
		$filename="stud_reg_form_muhs.php";
	}

	if(!empty($_SESSION['uniq_id']) and !empty($_SESSION['FormNo']))
	{
		require($filename);
	}
	else
	{
		require($filename);
	}
	
}
?>

