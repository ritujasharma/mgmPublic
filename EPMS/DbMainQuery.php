
<?php
$IsLocalDb = $_GET['local'];
if ($IsLocalDb == 'yes') 
{ 
	$LocalBulkQryUpdate = 1; 
	$mysql_database = $_GET['DatabaseName'];
}
else
{ 
	$LocalBulkQryUpdate = 0; 
}

require_once("./shared/config.php"); 
require_once("./shared/funclib/func_fetch.php");
$Query=$_REQUEST['Query'];
$Query=base64_decode($Query);
$Query=str_replace("Peter"," ",$Query);
$Res=fexecute($Query);

if ($Res OR $LocalBulkQryUpdate == 1) 
{
	?>
	<script>window.close();</script>
	<?php
}
?>
