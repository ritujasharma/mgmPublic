<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$SpclVal=$_GET['spcl_value'];
date_default_timezone_set('Asia/Kolkata');
$DefTime=date('Y-m-d h:i:sa');

$SqlCtAdvtMaster="select * from ". TABLE_ADVERTISE ." where AdvtId='$AdvtId' limit 1";
$ResCtAdvtMaster=fexecute($SqlCtAdvtMaster);
$DataCtAdvtMaster=farray_fetch($ResCtAdvtMaster);
extract($DataCtAdvtMaster);
$sel_session=$SnNo;
$sel_college=$CgId;

if($SpclVal=='Session')
{
    /* $ArrayFlush=["sel_college","CgTypId","DesigId","CastId","PostCount","PostId","DeptLvlId","DeptId","EsId","IntrvDt"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>$('.abc').hide();</script><? */
}
if($SpclVal=='College')
{
    /* $ArrayFlush=["DesigId","CastId","PostCount","PostId","DeptLvlId","DeptId","EsId","IntrvDt"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    $CgType=get_val("select CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");
    $CoType=get_val("select CoType from CtCoType where CTypeId='$CgType' limit 1","CoType");
    ?>
    <label>College Type</label>
    <input type="text" name="CgTypId" id="CgTypId" value="<?echo $CoType;?>" class="form-control input-sm" readonly />
    <? */
}

if($SpclVal=='College2')
{
    /* $ArrayFlush=["DesigId","CastId","PostCount","PostId","DeptLvlId","DeptId","EsId","IntrvDt"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    unset($ArrDesId);
    $CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
    $SqlCtAssignDesig="select DesId from CtAssignDesig where CfFacId='$CfFcId'";
    $ResCtAssignDesig=fexecute($SqlCtAssignDesig);
    while($data=farray_fetch($ResCtAssignDesig))
    {
        $ArrDesId[]=$data['DesId'];
    }
    $condition=" and DesId in ( '" . implode($ArrDesId, "', '") . "' )";
    select_designation($condition,"1","","","form-control input-sm",$disabled,"Designation","DesigId","DesigId",'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdDesigResponse","",".body_overlay","Designation")');
    $condition="";
    ?><script>
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable");
    </script><? */
}

if($SpclVal=='Designation')
{
    $ArrayDisable=["CastId","DeptLvlId","DeptId","EsId"];
    if($DesigId=="23")
    {
        foreach($ArrayDisable as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',true);</script><?
        }
    
    }
    else
    {
        foreach($ArrayDisable as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
        }
    }
    ?><script>
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable");
    </script><?
}

if($SpclVal=='CasteCate')
{
    $ArrayFlush=["PostId","DeptLvlId","DeptId","EsId"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable");
    </script><?
}

if($SpclVal=='DeptLevel')
{
    $ArrayFlush=["DeptId","EsId"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    $CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
    $condition=" where DeptFac='$CfFcId' and DeptUgPg='$DeptLvlId'";
    select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdSubject","",".body_overlay","Department")',"DeptId","DeptId");
    $condition="";
    ?><script>
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable");
    </script><?
}

if($SpclVal=='Department')
{
    $ArrayFlush=["EsId"];
    foreach($ArrayFlush as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop('disabled',false);$("#<?echo $Element;?>").val("");</script><?
    }
    $CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
    $condition=" where CfFacId='$CfFcId' and DeptLvl='$DeptLvlId' and DeptId='$DeptId' and IsActive='1'";
    acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable")',"Subject","EsId","EsId");
    $condition="";
    ?><script>
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable");
    </script><?
}

if($SpclVal=='BtnSave')
{
    $ValidArray=["DesigId","CastId","PostCount","PostId","DeptLvlId","DeptId","EsId"];
    if($DesigId=="23"){
        $ValidArray=["DesigId","PostCount","PostId"];
    }

    foreach($ValidArray as $Element)
    {
        if($$Element=="")
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
            die();
        }
    }
    $CgTypId=get_val("select CfCgType from Colleges where CgId='$sel_college' limit 1","CfCgType");

    if($DesigId=="23")
    {
        $CastId=0;
        $DeptLvlId=0;
        $DeptId=0;
        $EsId=0;
    }
    $ChkDuplicate=get_val("select RecId from ". TABLE_RECRUIT ." where AdvtId='$AdvtId' and SnNo='$sel_session' and CgId='$sel_college' and DesigId='$DesigId' and CastId='$CastId' and PostId='$PostId' and DeptLvlId='$DeptLvlId' and DeptId='$DeptId' and EsId='$EsId' limit 1","RecId");

    if($ChkDuplicate!="")
    {
        FormResetEnable();
        new_alert('fa fa-warning', 'WARNING', "Duplicate Recruitment Details Found...!", 'Red', 'close', $location);
		exit();
    }
    
    $InsCtRecruitMaster="insert into ". TABLE_RECRUIT ."(`AdvtId`,`SnNo`, `CgId`, `CgTypId`, `DesigId`, `CastId`, `PostCount`, `PostId`, `DeptLvlId`, `DeptId`, `EsId`, `IntrvDt`, `AprovStat`, `DefBy`, `DefTime`) values ('$AdvtId','$sel_session','$sel_college','$CgTypId','$DesigId','$CastId','$PostCount','$PostId','$DeptLvlId','$DeptId','$EsId','$IntrvDt','N','$login_id','$DefTime')";
    $ResCtRecruitMaster=fexecute($InsCtRecruitMaster);
    if($ResCtRecruitMaster)
	{
        FormResetEnable();
		new_alert('fa fa-check', 'SUCCESS', 'Recruitment Details Saved Successfully...!', 'Green', 'close', $location);
		exit();
	}
	else
	{
        FormResetEnable();
		new_alert('fa fa-warning', 'WARNING', "Failed To Save Recruitment Details...!", 'Red', 'close', $location);
		exit();
	}
}

if($SpclVal=='RecruitTable')
{
    require("RecruitmentMasterTbl.php");    
}

if($SpclVal=="RecruitMstrEdit")
{
    $del_id=$_REQUEST['del_id'];
	$SqlEdit="select * from ". TABLE_RECRUIT ." where RecId='$del_id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$DataEdit=farray_fetch($ResEdit);
    extract($DataEdit);
    $CoType=get_val("select CoType from CtCoType where CTypeId='$CgTypId' limit 1","CoType");
    if($CastId=="0"){$CastId="";}
    if($DeptLvlId=="0"){$DeptLvlId="";}
    if($DeptId=="0"){$DeptId="";}
    if($EsId=="0"){$EsId="";}
    if($AprovStat=="Y"){$AprovStat="1";}else{$AprovStat="0";}
    $ValidArray=['DesigId','CastId','PostCount','PostId','DeptLvlId','DeptId','EsId'];
	$ValidArrayR=['DesigId','CastId','PostCount','PostId','DeptLvlId','DeptId','EsId'];
	foreach($ValidArray as $key => $HtmlEle)
	{
		?><script>$("#<? echo $HtmlEle;?>").val("<? echo $$ValidArrayR[$key]; ?>");</script><?
	}

	$ValidArray1=['sel_session','sel_college','DesigId','CastId','PostId','DeptLvlId','DeptId','EsId','IntrvDt','BtnApprove'];
	foreach($ValidArray1 as $HtmlEle1)
	{
		?><script>$("#<? echo $HtmlEle1;?>").attr("disabled",true);</script><?
	}
	?>
	<script>
        $("#BtnSave").html("Update");
	    $('#BtnSave').attr('onclick','return ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#UpdateMsg","",".body_overlay","RecruitMstrUpd","<? echo $del_id;?>")');
        $('#IntrvDt').attr('onchange','');
	</script><?
}

if($SpclVal=="RecruitMstrUpd")
{
    $del_id=$_REQUEST['del_id'];
    if($AprovStat=="1"){$AprovStat="Y";}else{$AprovStat="N";}
    $SqlUpd="update ". TABLE_RECRUIT ." set PostCount='$PostCount' where RecId='$del_id' limit 1";
    $ResUpd=fexecute($SqlUpd);
    ?><script>$("#BtnApprove").prop('disabled',false);</script><?
    if($ResUpd)
    {
        ResetScreen();
        new_alert('fa fa-check', 'SUCCESS', 'Recruitment Details Updated Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        ResetScreen();
        new_alert('fa fa-warning', 'WARNING', 'Failed To Update Recruitment Details...!', 'Red', 'close','','','');
        exit();
    }
}

if($SpclVal=="RecruitMstrDel")
{
    $del_id=$_REQUEST['del_id'];
    $SqlDel="delete from ". TABLE_RECRUIT ." where RecId='$del_id' limit 1";
    $ResDel=fexecute($SqlDel);

    $CountRecruit=get_val("select RecId from ". TABLE_RECRUIT ." where AdvtId='$AdvtId' limit 1","RecId");
    if($CountRecruit==""){
        ?><script>$("#BtnApprove").prop('disabled',true);</script><?
    }

    if($ResDel)
    {
        ResetScreen();
        new_alert('fa fa-check', 'SUCCESS', 'Recruitment Details Deleted Successfully...!', 'Green', 'close','','','');
        exit();
    }
    else
    {
        ResetScreen();
        new_alert('fa fa-warning', 'WARNING', 'Failed To Delete Recruitment Details...!', 'Red', 'close','','','');
        exit();
    }
}

if($SpclVal=="BtnApprove")
{
    $SqlApprove="update ". TABLE_ADVERTISE ." set AprovStat='Y' where AdvtId='$AdvtId' limit 1";
    $ResApprove=fexecute($SqlApprove);
    $SqlApproveChld="update ". TABLE_RECRUIT ." set AprovStat='Y' where AdvtId='$AdvtId'";
    $ResApproveChld=fexecute($SqlApproveChld);

    if($ResApprove and $ResApproveChld)
    {
        new_alert('fa fa-check', 'SUCCESS', 'Recruitment Details Approved Successfully...!', 'Green', 'close','AdvertiseMaster.php','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Failed To Approve Recruitment Details...!', 'Red', 'close','AdvertiseMaster.php','','');
        exit();
    }
}

// *** List Of Functions *** //

//Function To Reset Form Values And Enable All Disabled Fields If Any...
function FormResetEnable()
{
    $ArrayDisable=["DesigId","CastId","PostCount","PostId","DeptLvlId","DeptId","EsId"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    ?><script>
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable");
        $("#BtnApprove").prop('disabled',false);
    </script><?
    
}

//Function To Reset Screen After Success/Failure Update Process...
function ResetScreen()
{
    $ArrayDisable=["DesigId","CastId","PostCount","PostId","DeptLvlId","DeptId","EsId"];
    foreach($ArrayDisable as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");$("#<?echo $Element;?>").prop('disabled',false);</script><?
    }
    ?><script>
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable");
        $('#BtnSave').attr('onclick','return ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#SaveMsg","",".body_overlay","BtnSave")');
        $('#BtnSave').html("Save");
    </script><?
}
?>