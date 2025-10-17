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
if ($self_id=='sr_no_th') 
{
	$sr_no_cap=$_REQUEST['value'];
	$rem_zero = ltrim($sr_no_cap, '0'); 
	$length=strlen($rem_zero);

	if($length=='1')
	{
		$n_sr_no= str_pad($rem_zero,2,"0",STR_PAD_LEFT);
		
	}
	else
	{
		 $n_sr_no=$rem_zero;
	}
	if(!empty($n_sr_no))
	{
		$chk_srno=get_val("select count(th_sr_no) as num from CtAssiColgThEx where th_sr_no='$n_sr_no' and Centre_type='TH' and ExmId='$ExmId' and EntryStat='1'  limit 1","num");
		if($chk_srno >	'0') 
		{ 
			echo "Center Sr No ". $n_sr_no ." is Already Exist..!";?> 
			<script type="text/javascript">var simple = '<?php echo $a; ?>'
			//$(simple).val("");</script>

		<? }
	}
}


?>