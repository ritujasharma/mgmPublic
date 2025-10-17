<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
	?><script>
		$(".abc").hide();
	</script><?
	$ArrBlank=["MeetType"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='MeetType')
{
    ?><script>
		$(".abc").hide();
		ajax_combo3("CreateBosFacListSave.php","#BosFacList","#BosFacListTbl","",".body_overlay","ShowBosFacList")
	</script><?
}

if($_REQUEST['spcl_value']=='ShowBosFacList')
{
	?><script>$(".abc").hide();</script><?
    if($sel_session!="" and $MeetType!='')
	{
        ?><script>$(".abc").show();</script><?
		require("CreateBosFacListTbl.php");
    }
}
?>