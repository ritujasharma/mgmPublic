<?
require_once("../shared/shared_files.php");
extract($_POST);
$loginId=$_SESSION['login_id'];

if($_GET['spcl_value']=='MenuType')
{
	$ArrayDisable=["MenuId","menu_caption","menu_order","Menu_action","menu_icon","menu_color","StateStat","Quick_access","related_pages"];
    foreach($ArrayDisable as $Element)
    {
    	?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	
	if($MenuType=='1')
	{
		?><script>
		$("#MenuId").attr("disabled",true);
		ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#ShowTbl","",".body_overlay","ShowTbl");
		</script><?
	
	
		$condition=" where is_heading='$MenuType'";
		SelectMenu("1",$required,$size,"form-control input-sm","MenuId",$disabled,$condition,'ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#ShowTbl","",".body_overlay","ShowTbl")',"0");
		$condition="";
	}
	elseif($MenuType=='0')
	{
		$condition=" where is_heading='$MenuType'";
		SelectMenu("1",$required,$size,"form-control input-sm","MenuId",$disabled,$condition,'ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#ShowTbl","",".body_overlay","ShowTbl")',"");
		$condition="";
	}
	else
	{
		$condition=" where is_heading='$MenuType'";
			SelectMenu("1",$required,$size,"form-control input-sm","MenuId",$disabled,$condition,'ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#ShowTbl","",".body_overlay","ShowTbl")',$compl);
			$condition="";
	}
}

if($_GET['spcl_value']=='ShowTbl')
{
	include("MenuConfigurationMasterTbl.php");
}

if($_REQUEST['spcl_value']=='SaveMenu')
{
	if($MenuType=='1')
	{
		$ValidArray=['MenuType','menu_caption','Menu_action','StateStat','menu_order','menu_icon','menu_color',];
	}
	else
	{
		$ValidArray=['MenuType','MenuId','menu_caption','menu_order','Menu_action','menu_icon','menu_color','StateStat'];
	}
	
	 foreach($ValidArray as $HtmlEle)
	 {
		$ArrayDisable=["menu_order"];
		foreach($ArrayDisable as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
		}
		
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			exit();
		}
	 }
	
	if($SaveDetails!="False")
	{
		$SqlState="INSERT INTO `menu`(`menu_id`, `menu_caption`, `is_heading`, `menu_action`, `menu_order`, `heading_order`, `module`, `related_pages`, `menu_stat`, `Quick_access`, `menu_icon`, `menu_color`)VALUES ('','$menu_caption','$MenuId','$Menu_action','$menu_order','$menu_order','','$related_pages','$StateStat','$Quick_access','$menu_icon','$menu_color')";
		$ResState=fexecute($SqlState);
		$ValidArray=['menu_order','Menu_action','menu_caption','related_pages','Quick_access','menu_icon','menu_color','StateStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		}
		if($ResState)
		{
			?>
			<script>
				ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#ShowTbl","",".body_overlay","ShowTbl");
			</script>
			<?
			new_alert('fa fa-success', 'Success', 'Menu Details Saved successfully...!', 'Green', 'close','','','','');
			exit();
		}
		else 
		{
			new_alert('fa fa-warning', 'WARNING', 'Unable To Save Menu Details...!', 'Red', 'close','','','','');
			exit();
		}
	} 
} 

if($_REQUEST['spcl_value']=='edit_state')
{
	$del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from menu where menu_id='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
	$Menu_action=$menu_action;
	$StateStat=$menu_stat;
	$ValidArray=['menu_id','menu_order','Menu_action','menu_caption','related_pages','Quick_access','menu_icon','menu_color','StateStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }
	?><script>$("#BtnSave").val("Update");
	$('#BtnSave').attr('onclick','return ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#State_display","",".body_overlay","update_state","<? echo $menu_id; ?>");');
	</script><?
}
if($_REQUEST['spcl_value']=='update_state')
{
	if($MenuType=='0')
	{
		$ValidArray=['menu_order','Menu_action','menu_caption','menu_icon','menu_color','StateStat'];
		foreach($ValidArray as $HtmlEle)
		{
			if($$HtmlEle=='')
			{
				new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				exit();
			}
		}
	}
	$del_id=$_REQUEST['del_id'];
	
	$SqlUpdate="update menu set is_heading='$MenuId', menu_caption='$menu_caption', menu_action='$Menu_action', related_pages='$related_pages',Quick_access='$Quick_access', menu_order='$menu_order',menu_stat='$StateStat', menu_icon='$menu_icon', menu_color='$menu_color' where menu_id='$del_id' limit 1";
	$ResUpdate=fexecute($SqlUpdate);
	$ValidArray=['menu_order','menu_id','Menu_action','menu_caption','related_pages','menu_icon','menu_color','Quick_access'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	}
	?><script>$("#BtnSave").val("Save");
	$('#BtnSave').attr('onclick','return ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#State_display","",".body_overlay","SaveMenu");');
	</script><?
	
	if($ResUpdate)
	{
		?><script>
		ajax_combo3("MenuConfigurationMasterSave.php","#MenuConfigurationMaster","#ShowTbl","",".body_overlay","ShowTbl");
		</script><?
		new_alert('fa fa-success', 'Success', 'Menu Updated successfully...!', 'Green', 'close','','','','');
		exit();
	}
	else 
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Update Menu Details...!', 'Red', 'close','','','','');
		exit();
	}
}
?>