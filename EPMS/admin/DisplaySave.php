<?
require_once("../shared/shared_files.php");
extract($_POST);
session_start();
$spcl_value=$_GET['spcl_value'];
?>
<?
if($spcl_value=='Session_name')
{
	$ValidArr=["sel_faculty","show"];
	foreach($ValidArr as $EleHtml)
	{
		?><script>$("#<?echo $EleHtml;?>").val("");</script><?
	}
	select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("DisplaySave.php","#myform","#show","",".body_overlay","show")');
}
if($spcl_value=='show')
{
	if($sel_faculty!=''){
	?><table border="1"><tr><td>1</td><td>2</td><td>3</td></tr></table><?
	}
}
?>