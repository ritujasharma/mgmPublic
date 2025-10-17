<?php

if ($SkipExcel != 1) 
{
	ini_set ( 'max_execution_time', 1200000); 
	$JqueryInclude='1'; 
	$JqueryInclude='1'; 
	require_once("../shared/shared_files.php");

	extract($_POST);  
	header("Content-type: application/octet-stream");  
	header("Content-Disposition: attachment; filename=TeacherData.xls");  
	header("Pragma: no-cache");  
	header("Expires: 0");
	$var = 12.3423423;
	?>
	<table border="1" width="100">
		<tr><td style = 'mso-number-format:"#\,##0.0000_ \;[Red]-#\,##0.0000\ "'><?php echo $var; ?></td></tr>
	</table>
	<?php 
}
else
{
	for ($i=1; $i <= 50; $i++) 
    { 
    	
    	?>
    	<h1><?php echo "Sr. No. - ".$i; ?></h1>
    	
		<pagebreak></pagebreak>
		<?php
    }
}
?>