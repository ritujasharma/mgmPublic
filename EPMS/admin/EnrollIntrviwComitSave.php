<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/config.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_alert.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/combo.php");
extract($_POST);
$SpclVal=$_GET['spcl_value'];
date_default_timezone_set('Asia/Kolkata');
$DefTime=date('Y-m-d h:i:sa');

if($SpclVal=='RepresentativeTable')
{
    require("EnrollIntrviwComitTbl.php");    
}

if($SpclVal=='BtnSave')
{
    $ValidArray=["MemberId","FirstName","MidlName","LastName","RepEmail","RepMobNo","RepAdrs"];

    foreach($ValidArray as $Element)
    {
        if($$Element=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
            die();
        }
    }

    if (email_validation($RepEmail)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Email Address...!', 'Red', 'close','','','','RepEmail');
		exit();
    }
    
    if(mob_no_validation($RepMobNo)=='False')
	{
		new_alert('fa fa-warning', 'WARNING', 'Please Enter Valid Mobile Number...!', 'Red', 'close','','','','RepMobNo');
		exit();
	}

	
    
    $ChkDuplicate=get_val("select RepId from ". TABLE_PANEL_LIST ." where AdvtId='$AdvtId' and MemberId='$MemberId' limit 1","RepId");
    if($ChkDuplicate!="")
    {
        FormResetEnable();
        new_alert('fa fa-warning', 'WARNING', "Duplicate Representative Details Found...!", 'Red', 'close', $location);
		exit();
    }

    $InsCtIntrviwPanelList="insert into ". TABLE_PANEL_LIST ."(`AdvtId`, `MemberId`, `FirstName`, `MidlName`, `LastName`, `RepMobNo`, `RepEmail`, `RepAdrs`, `DefBy`, `DefTime`) values ('$AdvtId','$MemberId','$FirstName','$MidlName','$LastName','$RepMobNo','$RepEmail','$RepAdrs','$login_id','$DefTime')";
    $ResCtIntrviwPanelList=fexecute($InsCtIntrviwPanelList);
    if($ResCtIntrviwPanelList)
	{
        FormResetEnable();
		new_alert('fa fa-check', 'SUCCESS', 'Representative Details Saved Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
        FormResetEnable();
		new_alert('fa fa-warning', 'WARNING', "Failed To Save Representative Details...!", 'Red', 'close', $location);
		exit();
	}
}

if($SpclVal=="RepresentativeMstrEdit")
{
    $del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from ". TABLE_PANEL_LIST ." where RepId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    
    ["MemberId","FirstName","MidlName","LastName","RepEmail","RepMobNo","RepAdrs"];
    $ValidArray=["MemberId","FirstName","MidlName","LastName","RepEmail","RepMobNo","RepAdrs"];
	//$ValidArrayR=["MemberId","FirstName","MidlName","LastName","RepEmail","RepMobNo","RepAdrs"];
	foreach($ValidArray as $key => $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$HtmlEle; ?>");</script><?
	}

	$ValidArray1=['MemberId'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",true);</script><?
	}
	?>
	<script>
        $("#BtnSave").html("Update");
	    $('#BtnSave').attr('onclick','return ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#SaveMsg","",".body_overlay","RepresentativeMstrUpd","<? echo $del_id;?>")');
	</script><?
}

if($SpclVal=="RepresentativeMstrUpd")
{
    $del_id=$_REQUEST['del_id'];
    $SqlUpd="update ". TABLE_PANEL_LIST ." set FirstName='$FirstName', MidlName='$MidlName', LastName='$LastName', RepMobNo='$RepMobNo', RepEmail='$RepEmail', RepAdrs='$RepAdrs' where RepId='$del_id' limit 1";
    $ResUpd=fexecute($SqlUpd);
    
    if($ResUpd)
    {
        ResetScreen();
        new_alert('fa fa-check', 'SUCCESS', 'Representative Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        ResetScreen();
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Representative Details...!', 'Red', 'close','','','');
        exit();
    }
}

if($SpclVal=="RepresentativeMstrDel")
{
    $del_id=$_REQUEST['del_id'];
    $SqlDel="delete from ". TABLE_PANEL_LIST ." where RepId='$del_id' limit 1";
    $ResDel=fexecute($SqlDel);

    if($ResDel)
    {
        ResetScreen();
        new_alert('fa fa-check', 'SUCCESS', 'Representative Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        ResetScreen();
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Representative Details...!', 'Red', 'close','','','');
        exit();
    }
}

// *** List Of Functions *** //

//Function To Reset Form Values And Enable All Disabled Fields If Any...
function FormResetEnable()
{
    ?><script>
        $('#EnrollRepresentative').trigger("reset");
        ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#TdMemberList","",".body_overlay","RepresentativeTable");
    </script><?
}

//Function To Reset Screen After Success/Failure Update Process...
function ResetScreen()
{
    ?><script>
        $('#EnrollRepresentative').trigger("reset");
        ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#TdMemberList","",".body_overlay","RepresentativeTable");
        $('#BtnSave').attr('onclick','return ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#SaveMsg","",".body_overlay","BtnSave")');
        $('#BtnSave').html("Save");
    </script><?
    $ValidArray1=['MemberId'];
    foreach($ValidArray1 as $HtmlEle1)
    {
        ?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
    }
}
?>