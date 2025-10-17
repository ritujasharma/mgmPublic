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

if($SpclVal=='Session')
{
    $ArrayFlush=["sel_college","CgTypId","IntrvDt"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    $condition=" where CfCgAffTo='1' and CfCgAffStat in ('CA','PA')";
    select_college("1","","","form-control input-sm",$disabled,$condition,$label,'ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdCollegeType","",".body_overlay","College");');
    $condition="";
    ?>
        <script>
            ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdAdvertiseList","",".body_overlay","AdvertiseTable");
        </script>
    <?
}
if($SpclVal=='College')
{
    $ArrayFlush=["IntrvDt"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    $CgType=get_val("select CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");
    $CoType=get_val("select CoType from CtCoType where CTypeId='$CgType' limit 1","CoType");
    ?>
        <label>College Type</label>
        <input type="text" name="CgTypId" id="CgTypId" value="<?echo $CoType;?>" class="form-control input-sm" readonly />
        <script>
            ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdInterviewDt","",".body_overlay","College1");
            ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdAdvertiseList","",".body_overlay","AdvertiseTable");
        </script>
    <?
}

if($SpclVal=='College1')
{
    ?><label>Interview Date</label><?
        $sql="select DATE_FORMAT(IntrvDt, '%d-%m-%Y') as IntrvDts, IntrvDt from CtAdvtMaster where SnNo in ( select distinct(SnNo) from CtAdvtMaster where CgId='$sel_college' ) and CgId='$sel_college' and IntrvDt!=''";
        sel_property("IntrvDt",$sql,"IntrvDt","IntrvDts",$IntrvDt,'1',$required,$size,"form-control input-sm",$disabled,'ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdAdvertiseList","",".body_overlay","AdvertiseTable")');
}

if($SpclVal=='AdvertiseTable')
{
    require("AdvertiseMasterTbl.php");    
}

if($SpclVal=='BtnSave')
{
    $ValidArray=["sel_session","sel_college"];

    foreach($ValidArray as $Element)
    {
        if($$Element=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
            die();
        }
    }
    
    // $ChkDuplicate=get_val("select RecId from ". TABLE_RECRUIT ." where SnNo='$sel_session' and CgId='$sel_college' and DesigId='$DesigId' and CastId='$CastId' and PostId='$PostId' and DeptLvlId='$DeptLvlId' and DeptId='$DeptId' and EsId='$EsId' and IntrvDt='$IntrvDt' limit 1","RecId");

    // if($ChkDuplicate!="")
    // {
    //     FormResetEnable();
    //     new_alert('fa fa-warning', 'WARNING', "Duplicate Recruitment Details Found...!", 'Red', 'close', $location);
	// 	exit();
    // }
    $CgTypId=get_val("select CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");
    $InsCtAdvertiseMaster="insert into ". TABLE_ADVERTISE ."(`SnNo`, `CgId`, `CgTypId`, `AprovStat`, `DefBy`, `DefTime`) values ('$sel_session','$sel_college','$CgTypId','N','$login_id','$DefTime')";
    $ResCtAdvertiseMaster=fexecute($InsCtAdvertiseMaster);
    if($ResCtAdvertiseMaster)
	{
        FormResetEnable();
		new_alert('fa fa-check', 'SUCCESS', 'Advertisement Details Saved Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
        FormResetEnable();
		new_alert('fa fa-warning', 'WARNING', "Failed To Save Advertisement Details...!", 'Red', 'close', $location);
		exit();
	}
}

/* if($SpclVal=="AdvertiseMstrEdit")
{
    $del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from ". TABLE_ADVERTISE ." where AdvtId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $CoType=get_val("select CoType from CtCoType where CTypeId='$CgTypId' limit 1","CoType");
    
    $ValidArray=['sel_session','sel_college','CgTypId'];
	$ValidArrayR=['SnNo','CgId','CoType'];
	foreach($ValidArray as $key => $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$ValidArrayR[$key]; ?>");</script><?
	}

	$ValidArray1=['sel_session','sel_college'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",true);</script><?
	}
	?>
	<script>
        $("#BtnSave").html("Update");
	    $('#BtnSave').attr('onclick','return ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#UpdateMsg","",".body_overlay","AdvertiseMstrUpd","<? echo $del_id;?>")');
	</script><?
}

if($SpclVal=="AdvertiseMstrUpd")
{
    $del_id=$_REQUEST['del_id'];
    $SqlUpd="update ". TABLE_ADVERTISE ." set IntrvDt='$IntrvDt' where AdvtId='$del_id' limit 1";
    $ResUpd=fexecute($SqlUpd);
    $SqlUpdChld="update ". TABLE_RECRUIT ." set IntrvDt='$IntrvDt' where AdvtId='$del_id' limit 1";
    $ResUpdChld=fexecute($SqlUpdChld);
    
    if($ResUpd and $ResUpdChld)
    {
        ResetScreen();
        new_alert('fa fa-check', 'SUCCESS', 'Advertisement Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        ResetScreen();
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Advertisement Details...!', 'Red', 'close','','','');
        exit();
    }
} */

if($SpclVal=="AdvertiseMstrDel")
{
    $del_id=$_REQUEST['del_id'];
    $SqlDel="delete from ". TABLE_ADVERTISE ." where AdvtId='$del_id' limit 1";
    $ResDel=fexecute($SqlDel);

    if($ResDel)
    {
        ResetScreen();
        new_alert('fa fa-check', 'SUCCESS', 'Advertisement Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        ResetScreen();
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Advertisement Details...!', 'Red', 'close','','','');
        exit();
    }
}

// *** List Of Functions *** //

//Function To Reset Form Values And Enable All Disabled Fields If Any...
function FormResetEnable()
{
    ?><script>
        $('#AdvertiseMaster').trigger("reset");
        $('#CgTypId').val("");
        $('.abc').hide();
    </script><?
}

//Function To Reset Screen After Success/Failure Update Process...
function ResetScreen()
{
    ?><script>
        $('#AdvertiseMaster').trigger("reset");
        $('#CgTypId').val("");
        $('.abc').hide();
        $('#BtnSave').attr('onclick','return ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#SaveMsg","",".body_overlay","BtnSave")');
        $('#BtnSave').html("Save");
        // $('#IntrvDt').attr('onchange','ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable")');
    </script><?
    $ValidArray1=['sel_session','sel_college'];
    foreach($ValidArray1 as $HtmlEle1)
    {
        ?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",false);</script><?
    }
}
?>