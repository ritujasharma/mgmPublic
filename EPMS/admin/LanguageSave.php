<?
session_start();
$login_id=$_SESSION['login_id'];
$mode= $_REQUEST['mode'];
date_default_timezone_set('Asia/Kolkata');
$TimeStamp=date('Y-m-d h:i:sa');
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='SaveLang')
{
	 $ValidArray=['LangName','LangHome','LangStat'];
	 foreach($ValidArray as $HtmlEle)
	 {
		 if($$HtmlEle=='')
		 {
			 	new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
				$SaveDetails="False";
				include("LanguageMasterTbl.php");
				exit();
		 }
	 } 
	if($SaveDetails!="False")
	{
		$chkDup=get_val("select LangName from LanguageMaster where LangName='$LangName' and  LangStat='1' limit 1","LangName");
		 if($chkDup!='')
		 {
			$ValidArray=['LangName'];
			foreach($ValidArray as $HtmlEle)
            {
                ?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
            } 
			include("LanguageMasterTbl.php");
            new_alert('fa fa-warning', 'WARNING', 'Language Code Already In Use...!', 'Red', 'close','','','','');
            exit();
		 }
		 else
		 {
			$IsHome=get_val("select LangHome from LanguageMaster where LangHome='$LangHome' and LangStat='1' limit 1","LangHome");
			if($IsHome==1)
			{
				$ValidArray=['LangHome'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				} 
				include("LanguageMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Home Language Is Already Defined...!', 'Red', 'close','','','','');
				exit();
			}
			else
			{
				
				$SqlLang="INSERT INTO `LanguageMaster`(`LangId`, `StateId`, `LangName`,`LangHome`, `LangStat`, `EntryBy`, `EntryTime`) VALUES ('','','$LangName','$LangHome','$LangStat','$login_id','$TimeStamp')";
				$ResLang=fexecute($SqlLang);
				$ValidArray=['LangName','LangHome','LangStat'];
				foreach($ValidArray as $HtmlEle)
				{
					?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
				}
				if($ResLang)
				{
					include("LanguageMasterTbl.php");
					new_alert('fa fa-success', 'Success', 'Language Details Saved Successfully...!', 'Green', 'close','','','','');
					exit();
				}
				else 
				{
				include("LanguageMasterTbl.php");
					new_alert('fa fa-warning', 'WARNING', 'Unable To Save Language Details...!', 'Red', 'close','','','','');
					exit();
				}
			}

		}
	}
	 
}
if($_REQUEST['spcl_value']=='delete_lang')
{
	$del_id=$_REQUEST['del_id'];
	if(PARAM_CONFIG_MODE!='MUHS')
	{
		 $SqlLangId=get_val("select StuId from TabStuPersonal where StuMotherTongue='$del_id'","StuId"); 
	}
	else
	{
		 $SqlLangId=get_val("select uniq_id from icrregnforms where LangId='$del_id'","uniq_id"); 
	}
	
	//$SqlLangId=get_val("select StuId from TabStuPersonal where StuMotherTongue='$del_id'","StuId"); 
	if($SqlLangId=='')
	{
		$DeleteLang = "update  `LanguageMaster` set LangStat='0' WHERE LangId='$del_id'";
		$ResDel=fexecute($DeleteLang);
		$ValidArray=['LangId','LangName','LangHome','LangStat'];
		foreach($ValidArray as $HtmlEle)
		{
			?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
		} 
		?><script>$("#btn_save").val("Save");
		$('#btn_save').attr('onclick','return ajax_combo3("LanguageSave.php","#myform","#Lang_display","",".body_overlay","SaveLang");');
		</script><?	
		if($ResDel)
	    {
	        include("LanguageMasterTbl.php");
	        new_alert('fa fa-success', 'Success', 'Language Details Deleted Successfully...!', 'Green', 'close','','','','');
	        exit();
	    }
	    else {
	        include("LanguageMasterTbl.php");
	        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Language Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	else
	{
		include("LanguageMasterTbl.php");
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete Due To Dependency On Child Records...!', 'Red', 'close','','','','');
        exit();
	}
} 
if($_REQUEST['spcl_value']=='edit_lang')
{
	$del_id=$_REQUEST['del_id'];
    $SqlEdit="select LangId,LangName, LangHome, LangStat from LanguageMaster where LangId='$del_id' limit 1";
 	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
	extract($DataEdit);
    $ValidArray=['LangId','LangName','LangHome','LangStat'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
    }

	?>
	<script>$("#btn_save").val("Update");
	$('#btn_save').attr('onclick','return ajax_combo3("LanguageSave.php","#myform","#Lang_display","",".body_overlay","update_lang","<? echo $LangId; ?>");');
	</script><?
    include("LanguageMasterTbl.php");
    exit();  
}
if($_REQUEST['spcl_value']=='update_lang')
{
	$del_id=$_REQUEST['del_id'];
	 $ValidArray=['LangName','LangHome','LangStat'];
	 foreach($ValidArray as $HtmlEle)
	{
		if($$HtmlEle=='')
		{
			new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$HtmlEle);
			$SaveDetails="False";
			include("LanguageMasterTbl.php");
			exit();
		}
	}
	$chkDup=get_val("select LangId from LanguageMaster where LangName='$LangName' and LangId!='$del_id' and  LangStat='1' limit 1","LangId");
	if($chkDup!='')
	{
	$ValidArray=['LangName'];
	foreach($ValidArray as $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
	} 
	include("LanguageMasterTbl.php");
	new_alert('fa fa-warning', 'WARNING', 'Language Code Already In Use...!', 'Red', 'close','','','','');
	exit();
	}
	else
	{
	
		$IsHome=get_val("select LangHome from LanguageMaster where LangHome='$LangHome'  and LangId!='$del_id' and LangStat='1' limit 1","LangHome");
		if($IsHome==1)
		{
			$ValidArray=['LangHome'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			} 
			include("LanguageMasterTbl.php");
			new_alert('fa fa-warning', 'WARNING', 'Home Language Is Already Defined...!', 'Red', 'close','','','','');
			exit();
		}
		else{
			$SqlUpdate="update LanguageMaster set LangName='$LangName',LangHome='$LangHome', LangStat='$LangStat', EntryBy='$login_id' , EntryTime='$TimeStamp' where LangId='$del_id' limit 1";
			$ResUpdate=fexecute($SqlUpdate);
			$ValidArray=['LangId','LangName','LangHome','LangStat'];
			foreach($ValidArray as $HtmlEle)
			{
				?><script>$("#<? echo $HtmlEle;?>").val("");</script><?
			}
			?><script>$("#btn_save").val("Save");
			$('#btn_save').attr('onclick','return ajax_combo3("LanguageSave.php","#myform","#Lang_display","",".body_overlay","SaveLang");');
			</script><?	
			
			if($ResUpdate)
			{
				include("LanguageMasterTbl.php");
				new_alert('fa fa-success', 'Success', 'Language Updated Successfully...!', 'Green', 'close','','','','');
				exit();
			}
			else {
				include("LanguageMasterTbl.php");
				new_alert('fa fa-warning', 'WARNING', 'Unable To Update Language Details...!', 'Red', 'close','','','','');
				exit();
			}
		}
	}
}
?>