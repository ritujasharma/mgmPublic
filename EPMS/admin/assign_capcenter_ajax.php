<?
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/table_config.php");	
require_once("form_post.php");

$self_id=$_REQUEST['self_id'];
$name=$_REQUEST['name'];
$ExmId=$_REQUEST['ExmId'];
$a="#$name";
if ($self_id=='sr_no_cap') 
{
	$sr_no_cap=$_REQUEST['value'];
	$ArrSrNoCap=['1','2','3','4','5','6','7','8','9'];
	if (in_array($sr_no_cap, $ArrSrNoCap)) 
	{
		$num_padded = sprintf("%02d", $sr_no_cap);
		$sr_no_cap=$num_padded; // returns 04
	}
	if(!empty($sr_no_cap))
	{
		$chk_srno=get_val("select count(cap_sr_no) as num from CtAssiColgThEx where cap_sr_no='$sr_no_cap' and Centre_type='CAP' and ExmId='$ExmId' limit 1","num");
		if($chk_srno >	'0') 
		{ 
			echo "Cap Sr No ". $sr_no_cap ." is Already Exist..!";?> 
			<script type="text/javascript">var simple = '<?php echo $a; ?>'
			$(simple).val("");</script>

		<? }
	}
}


?>