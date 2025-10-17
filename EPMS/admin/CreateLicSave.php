<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
	?><script>
		$(".abc").hide();$(".abc1").hide();$(".abc2").hide();$("#myTable").hide();$("#BtnPdf").prop("disabled", true);
	</script><?
	$ArrBlank=["sel_faculty","sel_college","MeetType","LicName", "LicFrmDt", "LicToDt", "LicChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='Faculty')
{   
    ?><script>
        $(".abc").hide();$(".abc1").hide();$(".abc2").hide();$("#myTable").hide();$("#BtnPdf").prop("disabled", true);
    </script><?
    $ArrBlank=["sel_college","MeetType","LicName", "LicFrmDt", "LicToDt", "LicChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
    {
        $condi = "where CfFcId='$sel_faculty' and CfCgAffStat='CA'";
    }
    elseif(COLLEGE_MASTER_MODE=='TECHNICAL')
    {
        $condi=" where CfFcId like '%|$sel_faculty|%' and CfCgAffStat='CA'";
    }
    select_college("1","","","form-control input-sm chosen",$disabled,$condi,"",'ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","College");');
}

if($_REQUEST['spcl_value']=='College')
{
    ?><script>
        $(".abc").hide();$(".abc1").hide();$(".abc2").hide();$("#myTable").hide();$("#BtnPdf").prop("disabled", true);
    </script><?
    $ArrBlank=["MeetType","LicName", "LicFrmDt", "LicToDt", "LicChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='MeetType')
{
    ?><script>
		ajax_combo3("CreateLicSave.php","#Lic","#LicList","",".body_overlay","ShowLicList");
		ajax_combo3("CreateLicSave.php","#Lic","#DivLicName","",".body_overlay","ShowLicChild");
		$(".abc").hide();$(".abc2").hide();$("#myTable").hide();$('#LLicName').html('LIC / Impact Assessment Name');$("#BtnPdf").prop("disabled", true);
	</script><?
    $ArrBlank=["LicName", "LicFrmDt", "LicToDt", "LicChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }

	if($MeetType=='1'){ ?><script>$('#LLicName').html('LIC Name');</script><? }
	elseif($MeetType=='2'){ ?><script>$('#LLicName').html('Impact Assessment Name');</script><? }
}


if($_REQUEST['spcl_value']=='ShowLicList')
{
	?><script>$(".abc").hide();</script><?
    if($sel_session!="" and $MeetType!='')
	{
        ?><script>$(".abc").show();</script><?
		require("CreateLicTbl.php");
    }
}


if($_REQUEST['spcl_value']=='ShowLicChild')
{
    ?><script>$(".abc1").hide();$(".abc2").hide();</script><?
   SelectLic(" and SnNo='$sel_session' and FacId ='$sel_faculty' and CgId='$sel_college' and LicTyp='$MeetType' ",'1','','','form-control input-sm',$disabled,'LicChId','ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","LicName")',$compl);
}


if($_REQUEST['spcl_value']=='SaveLic')
{
    $ValidArray=["sel_session", "MeetType", "LicName", "LicFrmDt", "LicToDt"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }

    $MeetTypeVal="";
    if($MeetType=='1'){ $MeetTypeVal="LIC"; }
    elseif($MeetType=='2'){ $MeetTypeVal="Impact Assessment"; }

    $LicId = get_val("select LicId from LicMaster where SnNo='$sel_session' and FacId ='$sel_faculty' and CgId='$sel_college' and  LicTyp='$MeetType' and LicStat='1' and EntryStat='E' limit 1","LicId");

    if($LicId=='')
    {
        $InsLicMaster="insert into LicMaster ( `SnNo`, `FacId`, `CgId`, `LicTyp`, `LicCnt`, `LicStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$sel_session','$sel_faculty','$sel_college', '$MeetType', '', '1', 'E', '$login_id', '$CurrentTime')";
        $ResInsLicMaster=fexecute($InsLicMaster);
        $LicId = $conn->insert_id;
    }

    if($LicId!='')
    {
        $InsLicChild="insert into LicChild (`LicId`, `LicName`, `LicDesc`, `LicFrmDt`, `LicToDt`, `LicRmk`, `LicChStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$LicId', '$LicName', NULL, '$LicFrmDt', '$LicToDt', NULL, '1', 'E', '$login_id', '$CurrentTime')";
        $ResInsLicChild=fexecute($InsLicChild);
    }

    if($ResInsLicChild)
    {
        $ArrBlank=["LicName", "LicFrmDt", "LicToDt", "LicChId", "TeacherSearch"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
    ?>
        <script>
            ajax_combo3("CreateLicSave.php","#Lic","#LicList","",".body_overlay","ShowLicList");
            ajax_combo3("CreateLicSave.php","#Lic","#DivLicName","",".body_overlay","ShowLicChild");
        </script>
    <?
        new_alert('fa fa-check', 'SUCCESS', $MeetTypeVal.' Details Saved Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save '.$MeetTypeVal.' Details...!', 'Red', 'close','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='BtnSearch')
{
    
    $ValidArray=["LicChId", "TeacherSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    ?><script>$(".abc1").show();</script><?
    require("CreateLicTList.php");
}

if($_REQUEST['spcl_value']=='AddLicMember')
{
    $MeetTypeVal="";
    if($MeetType=='1'){ $MeetTypeVal="LIC"; }
    elseif($MeetType=='2'){ $MeetTypeVal="Impact Assessment"; }

    $TId=$del_id;
    $LicMemPosId=$_POST['Mtyp_'.$TId];
    $InsLicMember="insert into LicMember (`LicChId`, `TId`, `LicMemPosId`, `LicMemRmk`, `LicMemStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$LicChId', '$TId', '$LicMemPosId', NULL, '1', 'E', '$login_id', '$CurrentTime')";
    $ResInsLicMember=fexecute($InsLicMember);
    if($ResInsLicMember)
    {
        $ArrBlank=["TeacherSearch", "Mtyp_".$TId];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
        ?><script>
            $(".abc1").hide();
            ajax_combo3("CreateLicSave.php","#Lic","#LicMemList","",".body_overlay","LicMemList");
        </script><?
        new_alert('fa fa-check', 'SUCCESS', $MeetTypeVal.' Member Added Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Add '. $MeetTypeVal .' Member...!', 'Red', 'close','','','');
        exit();
    }
}

if($_REQUEST['spcl_value']=='LicName')
{

    $ArrBlank=["TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>
        $(".abc1").hide();$("#BtnPdf").prop("disabled", true);
        ajax_combo3("CreateLicSave.php","#Lic","#LicMemList","",".body_overlay","LicMemList");
    </script><?
}

if($_REQUEST['spcl_value']=='LicMemList')
{   
    ?><script>$(".abc2").hide();</script><?
    if($sel_session!="" and $MeetType!='' and $LicChId!='')
    {
        ?><script>$(".abc2").show();</script><?
        require("CreateLicMemTbl.php");
    }
}

if($_REQUEST['spcl_value']=='DeleteLicMember')
{
    $MeetTypeVal="";
    if($MeetType=='1'){ $MeetTypeVal="LIC"; }
    elseif($MeetType=='2'){ $MeetTypeVal="Impact Assessment"; }

    $LicMemId=$del_id;
    $DelLicMember="update LicMember set LicMemStat='0' where LicMemId='$LicMemId' limit 1";
    $ResDelLicMember=fexecute($DelLicMember);
    if($ResDelLicMember)
    {
        ?><script>ajax_combo3("CreateLicSave.php","#Lic","#LicMemList","",".body_overlay","LicMemList");</script><?
        new_alert('fa fa-check', 'SUCCESS', $MeetTypeVal.' Member Deleted Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Delete '. $MeetTypeVal .' Member...!', 'Red', 'close','','','');
        exit();
    }
}


if($_REQUEST['spcl_value']=='EditLic')
{
    $SqlLicChild="select * from LicChild where LicChId='$del_id' limit 1";
    $ResSqlLicChild=fexecute($SqlLicChild);
    $Row=farray_fetch($ResSqlLicChild);
    extract($Row);
    /* $ArrDisabled=['sel_session', 'MeetType'];
    foreach($ArrDisabled as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop("disabled", true);</script><?
    } */
    $ArrHtmEle=['LicName', 'LicFrmDt', 'LicToDt'];
    foreach($ArrHtmEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("<? echo $$Element; ?>");</script><?
    }
    $ArrBlank=["LicChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
    ?><script>
        // $("#pagination").hide();
        $("#HidLicChId").val("<? echo $del_id; ?>");
        $(".abc1").hide();
        $(".abc2").hide();
        $("#btn_save").val("Update");
        $("#btn_save").attr("onclick", 'ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","UpdateLic")');
    </script><?
}


if($_REQUEST['spcl_value']=='UpdateLic')
{
    $ValidArray=["LicName", "LicFrmDt", "LicToDt"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
            exit();
        }
    }
    
    $MeetTypeVal="";
    if($MeetType=='1'){ $MeetTypeVal="LIC"; }
    elseif($MeetType=='2'){ $MeetTypeVal="Impact Assessment"; }
    
    $UpdLicChild="update LicChild set LicName='$LicName', LicFrmDt='$LicFrmDt', LicToDt='$LicToDt' where LicChId='$HidLicChId' limit 1";
    $ResUpdLicChild=fexecute($UpdLicChild);
    
    if($ResUpdLicChild)
    {
        /* $ArrDisabled=['sel_session', 'MeetType'];
        foreach($ArrDisabled as $Element)
        {
            ?><script>$("#<?echo $Element;?>").prop("disabled", false);</script><?
        } */
        $ArrBlank=["LicName", "LicFrmDt", "LicToDt", "HidLicChId", "LicChId", "TeacherSearch"];
        foreach($ArrBlank as $Element)
        {
            ?><script>$("#<?echo $Element;?>").val("");</script><?
        }
    ?>
        <script>
            $(".abc1").hide();
            $(".abc2").hide();
            $("#btn_save").val("Save");
            $("#btn_save").attr("onclick", 'ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","SaveLic")');
            ajax_combo3("CreateLicSave.php","#Lic","#DivLicName","",".body_overlay","ShowLicChild");
            ajax_combo3("CreateLicSave.php","#Lic","#LicList","",".body_overlay","ShowLicList");
        </script>
    <?
        new_alert('fa fa-check', 'SUCCESS', $MeetTypeVal.' Details Saved Successfully...!', 'green', 'close','','','');
        exit();
    }
    else
    {
        new_alert('fa fa-warning', 'WARNING', 'Unable To Save'.$MeetTypeVal.'Details...!', 'Red', 'close','','','');
        exit();
    }
}
?>
<script type="text/javascript">
    $(".chosen").chosen();
</script>