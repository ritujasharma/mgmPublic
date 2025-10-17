<?
session_start();
$login_id=$_SESSION['login_id'];
require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
	?>
	<!--<script>
		$(".abc").hide();$(".abc1").hide();$(".abc2").hide();$("#myTable").hide();$("#BtnPdf").prop("disabled",true);
	</script>-->
	<?
	$ArrBlank=["MeetType","AdmCommName", "AdmCommFrmDt", "AdmCommToDt", "AdmCommChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='MeetType')
{
    ?><script>
		ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#AdmCommList","",".body_overlay","ShowAdmCommList");
		ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#DivAdmCommName","",".body_overlay","ShowAdmCommChild");
		$(".abc").hide();$(".abc2").hide();$("#myTable").hide();$('#LAdmCommName').html('Name of Admission Commitee');$("#BtnPdf").prop("disabled",true);
	</script><?
    $ArrBlank=["AdmCommName", "AdmCommFrmDt", "AdmCommToDt", "AdmCommChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	if($MeetType=='1'){ ?><script>$('#LAdmCommName').html('Name of Admission Commitee');</script><? }?></script><? 
}

if($_REQUEST['spcl_value']=='SaveAdmComm')
{
	$ValidArray=["sel_session", "MeetType", "AdmCommName", "AdmCommFrmDt", "AdmCommToDt"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
	$MeetTypeVal="";
	if($MeetType=='1'){ $MeetTypeVal="Admission Commitee"; }
	elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }
	
	$AdmCommId=get_val("select BosFacId from BosFacMaster where SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType' and BosFacStat='1' and EntryStat='E' limit 1","BosFacId");
	if($AdmCommId=='')
	{
		$InsAdmCommMaster="INSERT INTO `BosFacMaster`(`BosComTyp`, `SnNo`, `BosFacTyp`, `BosFacCnt`, `BosFacStat`, `EntryStat`, `EntryBy`, `EntryTime`) value ('3','$sel_session','$MeetType','','1','E','$login_id','$CurrentTime')";
		$ResInsAdmCommMaster=fexecute($InsAdmCommMaster);
		$AdmCommId = $conn->insert_id;
	}
	
	if($AdmCommId!='')
	{
		$InsAdmCommChild="INSERT INTO BosFacChild (`BosFacId`, `BosFacName`, `BosFacDesc`, `BosFacFrmDt`, `BosFacToDt`, `BosFacRmk`, `BosFacChStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$AdmCommId', '$AdmCommName', NULL, '$AdmCommFrmDt', '$AdmCommToDt', NULL, '1', 'E', '$login_id', '$CurrentTime')";
		$ResInsAdmCommChild=fexecute($InsAdmCommChild);
	}
	
	if($ResInsAdmCommChild)
	{
		$ArrBlank=["AdmCommName", "AdmCommFrmDt", "AdmCommToDt", "AdmCommChId", "TeacherSearch"];
		foreach($ArrBlank as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
		}
	?>
		<script>
			ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#AdmCommList","",".body_overlay","ShowAdmCommList");
			ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#DivAdmCommName","",".body_overlay","ShowAdmCommChild");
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
if($_REQUEST['spcl_value']=='ShowAdmCommList')
{
	?><script>$(".abc").hide();</script><?
    if($sel_session!="" and $MeetType!='')
	{
        ?><script>$(".abc").show();</script><?
		require("CreateAdmCommTbl.php");
    }
}
if($_REQUEST['spcl_value']=='ShowAdmCommChild')
{
	?><script>$(".abc1").hide();$(".abc2").hide();</script><?
	//SelectAdmComm(" and SnNo='$sel_session' and AdmCommTyp='$MeetType' and BosComTyp='$HidCommiteeTyp'",'1','','','form-control input-sm',$disabled,'AdmCommChId','ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","AdmCommName")',"1","Name of Admission Commitee");
	$condi = " and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType'";
	SelectBosFac($condi,'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","AdmCommName")',"1","Admission Committee Name");
}
if($_REQUEST['spcl_value']=='AdmCommName')
{
	$ArrBlank=["TeacherSearch"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	?><script>
		//$(".abc1").hide();$("#BtnPdf").prop("disabled",true);
		ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#AdmCommMemList","",".body_overlay","AdmCommMemList");
	</script><?
}
if($_REQUEST['spcl_value']=='AdmCommMemList')
{
	?><!-- <script>$(".abc2").hide();</script> --><?
   /* if($sel_session!="" and $MeetType!='' and $AdmCommChId!='')
	{*/
        ?><!-- <script>$(".abc2").show();</script> --><?
		require("CreateAdmCommMemTbl.php");
    /*}*/
}

if($_REQUEST['spcl_value']=='BtnSearch')
{
	
	/*$ValidArray=["AdmCommChId", "TeacherSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }*/
	?><script>$(".abc1").show();</script><?
	require("CreateAdmCommTList.php");
}

if($_REQUEST['spcl_value']=='AddBosFacMember')
{
	$MeetTypeVal="";
	if($MeetType=='1'){ $MeetTypeVal="BOS"; }
	elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }

	$TId=$del_id;
	$BosFacPosId=$_POST['Mtyp_'.$TId];
	$InsBosFacMember="insert into BosFacMember (`BosFacChId`, `TId`, `BosFacPosId`, `BosFacMemRmk`, `BosFacMemStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$BosFacChId', '$TId', '$BosFacPosId', NULL, '1', 'E', '$login_id', '$CurrentTime')";
	$ResInsBosFacMember=fexecute($InsBosFacMember);
	if($ResInsBosFacMember)
	{
		$ArrBlank=["TeacherSearch", "Mtyp_".$TId];
		foreach($ArrBlank as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
		}
		?><script>
			$(".abc1").hide();
			ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#AdmCommMemList","",".body_overlay","AdmCommMemList");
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

if($_REQUEST['spcl_value']=='EditAdmComm')
{
    $SqlBosFacChild="select * from BosFacChild where BosFacChId='$del_id' limit 1";
	$ResSqlBosFacChild=fexecute($SqlBosFacChild);
	$Row=farray_fetch($ResSqlBosFacChild);
	extract($Row);
	/* $ArrDisabled=['sel_session', 'MeetType'];
	foreach($ArrDisabled as $Element)
    {
        ?><script>$("#<?echo $Element;?>").prop("disabled", true);</script><?
    } */
	$ArrHtmDbEle=['BosFacName', 'BosFacFrmDt', 'BosFacToDt'];
	$ArrHtmEle=['AdmCommName', 'AdmCommFrmDt', 'AdmCommToDt'];

	foreach($ArrHtmDbEle as $key => $Element)
    {	 
        ?><script>$("#<?echo $ArrHtmEle[$key];?>").val("<? echo $$Element; ?>");</script><?
	}
	$ArrBlank=["BosFacChId", "TeacherSearch"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	?><script>
		// $("#pagination").hide();
		$("#HidAdmCommChId").val("<? echo $del_id; ?>");
		$(".abc1").hide();
		$(".abc2").hide();
		$("#btn_save").val("Update");
		$("#btn_save").attr("onclick", 'ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","UpdateAdmComm")');
	</script><?
}

if($_REQUEST['spcl_value']=='UpdateAdmComm')
{
	$ArrHtmEle=['AdmCommName', 'AdmCommFrmDt', 'AdmCommToDt'];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
	/* $MeetTypeVal="";
	if($MeetType=='1'){ $MeetTypeVal="BOS"; }
	elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; } */
	
	$UpdBosFacChild="update BosFacChild set BosFacName='$AdmCommName', BosFacFrmDt='$AdmCommFrmDt', BosFacToDt='$AdmCommToDt' where BosFacChId='$HidAdmCommChId' limit 1";
	$ResUpdBosFacChild=fexecute($UpdBosFacChild);
	
	if($ResUpdBosFacChild)
	{
		/* $ArrDisabled=['sel_session', 'MeetType'];
		foreach($ArrDisabled as $Element)
		{
			?><script>$("#<?echo $Element;?>").prop("disabled", false);</script><?
		} */
		$ArrBlank=["AdmCommName", "AdmCommFrmDt", "AdmCommToDt", "HidAdmCommChId", "BosFacChId", "TeacherSearch"];
		foreach($ArrBlank as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
		}
	?>
		<script>
			$(".abc1").hide();
			$(".abc2").hide();
			$("#btn_save").val("Save");
			$("#btn_save").attr("onclick", 'ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","SaveAdmComm")');
			ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#DivAdmCommName","",".body_overlay","ShowAdmCommChild");
			ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#AdmCommList","",".body_overlay","ShowAdmCommList");
		</script>
	<?
		new_alert('fa fa-check', 'SUCCESS', 'BOS / Faculty Details Saved Successfully...!', 'green', 'close','','','');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Save BOS / Faculty Details...!', 'Red', 'close','','','');
		exit();
	}
}

if($_REQUEST['spcl_value']=='DeleteAdmCommMember')
{
	$MeetTypeVal="";
	if($MeetType=='1'){ $MeetTypeVal="BOS"; }
	elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }

	$BosFacMemId=$del_id;
	$DelBosFacMember="update BosFacMember set BosFacMemStat='0' where BosFacMemId='$BosFacMemId' limit 1";
	$ResDelBosFacMember=fexecute($DelBosFacMember);
	if($ResDelBosFacMember)
	{
		?><script>ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#AdmCommMemList","",".body_overlay","AdmCommMemList");</script><?
		new_alert('fa fa-check', 'SUCCESS', $MeetTypeVal.' Member Deleted Successfully...!', 'green', 'close','','','');
		exit();
	}
	else
	{
		new_alert('fa fa-warning', 'WARNING', 'Unable To Delete '. $MeetTypeVal .' Member...!', 'Red', 'close','','','');
		exit();
	}
}
?>