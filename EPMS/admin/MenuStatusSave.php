<?
require_once("../shared/shared_files.php");
$login_id=$_SESSION['login_id'];
extract($_POST);
$spcl_value=$_GET['spcl_value'];
$id=$_GET['del_id'];
$menu_id=$_REQUEST['menu_id'];
$menu_stat=$_REQUEST['menu_stat'];


if($spcl_value=="BtnSave")
{
	 $sql="select * from ". TABLE_MENU ." where is_heading!='0'  order by menu_caption";
	 $res=fexecute($sql);
	 
	while($data=farray_fetch($res))
	{
				
		$menu_id=$data['menu_id'];
		$menu_caption="chk_".$menu_id;
		$get_score=$_REQUEST[$menu_caption];
		$query="Update " . TABLE_MENU . " SET menu_stat='$get_score' where menu_id='$menu_id' ";
		$Result=fexecute($query);
		
			
	}

    if($Result)
	{
		new_alert('fa fa-check', 'SUCCESS', 'Rights Assigned Successfully...!', 'Green', 'close');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'OOPS, Something Went Wrong...!', 'Red', 'close');
		exit();
	}
}
?>