<?
session_start();
$login_id=$_SESSION['login_id'];

// temporary 
	define('MSG_SENDER','MUHS, Nashik');
    define('EMAIL_SENDER','MUHS, Nashik');
    define('EMAIL_HOST','smtp.gmail.com');
	define('EMAIL_USERNAME','smb.exxon@gmail.com');
	define('EMAIL_PASSWORD','smbsupport');
    define('EMAIL_PORT','465');
    define('EMAIL_SMTP','ssl');
// temporary 

require_once("../shared/shared_files.php");
extract($_POST);
$del_id=$_REQUEST['del_id'];

if($_REQUEST['spcl_value']=='Session')
{
	?><script>
		$(".abc").hide();$(".abc1").hide();$(".abc2").hide();$("#myTable").hide();$("#BtnPdf").prop("disabled",true);
	</script><?
	$ArrBlank=["MeetType","BosFacName", "BosFacFrmDt", "BosFacToDt", "BosFacChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
}

if($_REQUEST['spcl_value']=='MeetType')
{
    ?><script>
		ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacList","",".body_overlay","ShowBosFacList");
		ajax_combo3("CreateBosFacSave.php","#BosFac","#DivBosFacName","",".body_overlay","ShowBosFacChild");
		$(".abc").hide();$(".abc2").hide();$("#myTable").hide();$('#LBosFacName').html('BOS / Faculty Name');$("#BtnPdf").prop("disabled",true);
	</script><?
    $ArrBlank=["BosFacName", "BosFacFrmDt", "BosFacToDt", "BosFacChId", "TeacherSearch"];
    foreach($ArrBlank as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("");</script><?
    }
	if($MeetType=='1'){ ?><script>$('#LBosFacName').html('BOS Name');$("#dept").hide();</script><? }
	elseif($MeetType=='2'){ ?><script>$('#LBosFacName').html('Faculty Name');$("#dept").hide();</script><? }
	elseif($MeetType=='3' or $MeetType=='4'){ ?><script>$('#LBosFacName').html('Name');$("#dept").show();</script><? }
}

if($_REQUEST['spcl_value']=='ShowBosFacList')
{
	?><script>$(".abc").hide();</script><?
    if($sel_session!="" and $MeetType!='')
	{
        ?><script>$(".abc").show();</script><?
		require("CreateBosFacTbl.php");
    }
}

if($_REQUEST['spcl_value']=='SaveBosFac')
{
	$ValidArray=["sel_session", "MeetType", "BosFacName", "BosFacFrmDt", "BosFacToDt"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	
	$MeetTypeVal="";$CondForDept="";
	if($MeetType=='1'){ $MeetTypeVal="BOS"; }
	elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }
	elseif($MeetType=='3'){ $MeetTypeVal="32-5 (A)"; $CondForDept=" and DeptId='$sel_dept'"; }
	
	$BosFacId=get_val("SELECT BosFacId from BosFacMaster where SnNo='$sel_session' and BosFacTyp='$MeetType' and BosFacStat='1' and EntryStat='E' and BosComTyp='1' $CondForDept limit 1","BosFacId");
	if($BosFacId=='')
	{
		$InsBosFacMaster="INSERT into BosFacMaster (`BosComTyp`,`SnNo`, `BosFacTyp`, `BosFacStat`,`DeptId`, `EntryStat`, `EntryBy`, `EntryTime`) values ('1','$sel_session', '$MeetType', '1','$sel_dept', 'E', '$login_id', '$CurrentTime')";
		$ResInsBosFacMaster=fexecute($InsBosFacMaster);
		$BosFacId = $conn->insert_id;
	}
	
	if($BosFacId!='')
	{
		if ($MeetType=='3') 
		{
			$CheckDuplicate=get_val("select BosFacName from BosFacChild where BosFacId='$BosFacId' and BosFacChStat='1' limit 1","BosFacName");
			if ($CheckDuplicate===$BosFacName) 
			{
				new_alert('fa fa-warning', 'WARNING', $BosFacName.' Already Exists...!', 'Red', 'close','','','');
		   		exit();
			}
		}
		$InsBosFacChild="INSERT into BosFacChild (`BosFacId`, `BosFacName`, `BosFacDesc`, `BosFacFrmDt`, `BosFacToDt`, `BosFacRmk`, `BosFacChStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$BosFacId', '$BosFacName', NULL, '$BosFacFrmDt', '$BosFacToDt', NULL, '1', 'E', '$login_id', '$CurrentTime')";
		$ResInsBosFacChild=fexecute($InsBosFacChild);
	}
	
	if($ResInsBosFacChild)
	{
		$ArrBlank=["BosFacName", "BosFacFrmDt", "BosFacToDt", "BosFacChId", "TeacherSearch"];
		foreach($ArrBlank as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
		}
	?>
		<script>
			ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacList","",".body_overlay","ShowBosFacList");
			ajax_combo3("CreateBosFacSave.php","#BosFac","#DivBosFacName","",".body_overlay","ShowBosFacChild");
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

if($_REQUEST['spcl_value']=='EditBosFac')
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
	$ArrHtmEle=['BosFacName', 'BosFacFrmDt', 'BosFacToDt'];
	foreach($ArrHtmEle as $Element)
    {
        ?><script>$("#<?echo $Element;?>").val("<? echo $$Element; ?>");</script><?
	}
	$ArrBlank=["BosFacChId", "TeacherSearch"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	?><script>
		// $("#pagination").hide();
		$("#HidBosFacChId").val("<? echo $del_id; ?>");
		$(".abc1").hide();
		$(".abc2").hide();
		$("#btn_save").val("Update");
		$("#btn_save").attr("onclick", 'ajax_combo3("CreateBosFacSave.php","#BosFac","#SaveMsg","",".body_overlay","UpdateBosFac")');
	</script><?
}

if($_REQUEST['spcl_value']=='UpdateBosFac')
{
	$ValidArray=["BosFacName", "BosFacFrmDt", "BosFacToDt"];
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
	
	$UpdBosFacChild="update BosFacChild set BosFacName='$BosFacName', BosFacFrmDt='$BosFacFrmDt', BosFacToDt='$BosFacToDt' where BosFacChId='$HidBosFacChId' limit 1";
	$ResUpdBosFacChild=fexecute($UpdBosFacChild);
	
	if($ResUpdBosFacChild)
	{
		/* $ArrDisabled=['sel_session', 'MeetType'];
		foreach($ArrDisabled as $Element)
		{
			?><script>$("#<?echo $Element;?>").prop("disabled", false);</script><?
		} */
		$ArrBlank=["BosFacName", "BosFacFrmDt", "BosFacToDt", "HidBosFacChId", "BosFacChId", "TeacherSearch"];
		foreach($ArrBlank as $Element)
		{
			?><script>$("#<?echo $Element;?>").val("");</script><?
		}
	?>
		<script>
			$(".abc1").hide();
			$(".abc2").hide();
			$("#btn_save").val("Save");
			$("#btn_save").attr("onclick", 'ajax_combo3("CreateBosFacSave.php","#BosFac","#SaveMsg","",".body_overlay","SaveBosFac")');
			ajax_combo3("CreateBosFacSave.php","#BosFac","#DivBosFacName","",".body_overlay","ShowBosFacChild");
			ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacList","",".body_overlay","ShowBosFacList");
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

if($_REQUEST['spcl_value']=='ShowBosFacChild')
{
	?><script>$(".abc1").hide();$(".abc2").hide();</script><?
	SelectBosFac(" and SnNo='$sel_session' and BosFacTyp='$MeetType'",'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateBosFacSave.php","#BosFac","#SaveMsg","",".body_overlay","BosFacName")',"1");
}

if($_REQUEST['spcl_value']=='BosFacName')
{
	$ArrBlank=["TeacherSearch"];
	foreach($ArrBlank as $Element)
	{
		?><script>$("#<?echo $Element;?>").val("");</script><?
	}
	?><script>
		$(".abc1").hide();$("#BtnPdf").prop("disabled",true);
		ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacMemList","",".body_overlay","BosFacMemList");
	</script><?
}

if($_REQUEST['spcl_value']=='BtnSearch')
{
	
	$ValidArray=["BosFacChId", "TeacherSearch"];
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
		    exit();
        }
    }
	?><script>$(".abc1").show();</script><?
	require("CreateBosFacTList.php");
}

if($_REQUEST['spcl_value']=='AddBosFacMember')
{
	$MeetTypeVal="";
	if($MeetType=='1'){ $MeetTypeVal="BOS"; }
	elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }
	elseif($MeetType=='3'){ $MeetTypeVal="32-5 (A)"; }
	elseif($MeetType=='4'){ $MeetTypeVal="32-6 (A)"; }

	$TId=$del_id;
	$BosFacPosId=$_POST['Mtyp_'.$TId];


	// ********* check if already assigned in any other role ********

	// get 32(6)(A) committee details
	$comID = "SELECT * from AddCommitteMem where MeetType='$MeetType' AND EntryStat='1'";
	$Qexe = fexecute($comID);
	$ResQry = farray_fetch($Qexe);
	$Sn_Id = $ResQry['SnNo'];
	$Exm_Id = $ResQry['ExmId'];
	$course_Id = $ResQry['CoId'];
	$Em_Id = $ResQry['EmId'];
	$Dept_Id = $ResQry['DeptId'];

	// get other committee with above deatils i.e (same session,examination etc...)
	$OtherComiti = "SELECT ComId from AddCommitteMem where ExmId='$Exm_Id' AND EmId='$Em_Id' And ComtiId!='19'";
	$QComiti = fexecute($OtherComiti);

	while($Rcomiti = farray_fetch($QComiti)){
		extract($Rcomiti);

		$ThrInOtherCom = "SELECT TeId from AddCommitteMemChild where ComId='$ComId'";
		$QThrInOthr = fexecute($ThrInOtherCom);

		while($RThrInOthr = farray_fetch($QThrInOthr)){
			extract($RThrInOthr);
			if ($TeId==$TId) {
				new_alert('fa fa-warning', 'WARNING', 'Teacher in Other Committee Already Exists..!', 'Red', 'close','','','');
			exit();
			}
		}

	}

	// ********* check if already assigned in any other role ********

	// if chairman position exist and again add as chairman
	$chManChk = get_val("SELECT BosFacPosId from BosFacMember where BosFacChId='$BosFacChId' and BosFacMemStat!='0' and BosFacPosId='$BosFacPosId'","BosFacPosId");
	if ($chManChk == 1) {
		new_alert('fa fa-warning', 'WARNING', 'Chairman in Committee Already Exists..!', 'Red', 'close','','','');
			exit();
	}

	// Count member in committee
	$CheckMember = get_val("SELECT COUNT(BosFacChId) from BosFacMember where BosFacChId='$BosFacChId' and BosFacMemStat!='0'","COUNT(BosFacChId)");
	
	if ($CheckMember>=5) {
		new_alert('fa fa-warning', 'WARNING', 'You cant add more than five members in committee..!', 'Red', 'close','','','');
			exit();
	}
	// else{
		// if selected teacher is already member
		$ChkDup = "SELECT TId,BosFacPosId from BosFacMember where BosFacMemStat='1' AND TId='$TId'";
		$Res = fexecute($ChkDup);
		$NumRow = fnum_rows($Res);
			// exit;
		if ($NumRow>0) {
				new_alert('fa fa-warning', 'WARNING', 'Member Already Added/Exists..!', 'Red', 'close','','','');
				exit();
		}
		else
		{
			$InsBosFacMember="INSERT into BosFacMember (`BosFacChId`, `TId`, `BosFacPosId`, `BosFacMemRmk`, `BosFacMemStat`, `EntryStat`, `EntryBy`, `EntryTime`) values ('$BosFacChId', '$TId', '$BosFacPosId', NULL, '1', 'E', '$login_id', '$CurrentTime')";
			$ResInsBosFacMember=fexecute($InsBosFacMember);
			if($ResInsBosFacMember)
			{
				// *** Email ** //
				$EmailId=get_val("select EmailId from TeacherProfile where TId='$TId' ","EmailId");
				if ($BosFacPosId == 1) {
					$RoleName = "Chairman";
				}else{
					$RoleName = "Member";
				}
				
				$comName = get_val("SELECT BosFacName from BosFacChild where BosFacChId='$BosFacChId'","BosFacName");

				$RecipientEmail=$EmailId;
				$Subject="Unfair Means Inquiry committee";
				$Message=
				"Dear Sir / Madam,<br>
				    <pre> I am pleased to inform you that the Board of examination has appointed you as ".$RoleName." in the ".$comName." </pre>

		        From,<br>
		        ". EMAIL_SENDER .".";
				//Function To Send Email...

				$mailSent = EMAIL_MSG($RecipientEmail,$SenderEmail,$SenderName,$Subject,$Message,$Path,$FileName);
				
				// *** Email end ** //

				$ArrBlank=["TeacherSearch", "Mtyp_".$TId];
				foreach($ArrBlank as $Element)
				{
					?><script>$("#<?echo $Element;?>").val("");</script><?
				}
				?>
				<script>
					$(".abc1").hide();
					ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacMemList","",".body_overlay","BosFacMemList");
				</script>
				<?
				new_alert('fa fa-check', 'SUCCESS', $MeetTypeVal.' Member Added Successfully...!', 'green', 'close','','','');
				exit();
			}
			else
			{
				new_alert('fa fa-warning', 'WARNING', 'Unable To Add '. $MeetTypeVal .' Member...!', 'Red', 'close','','','');
				exit();
			}
		}
	// }
}

if($_REQUEST['spcl_value']=='BosFacMemList')
{
	?><script>$(".abc2").hide();</script><?
    if($sel_session!="" and $MeetType!='' and $BosFacChId!='')
	{
        ?><script>$(".abc2").show();</script><?
		require("CreateBosFacMemTbl.php");
    }
}

if($_REQUEST['spcl_value']=='DeleteBosFacMember')
{
	$MeetTypeVal="";
	if($MeetType=='1'){ $MeetTypeVal="BOS"; }
	elseif($MeetType=='2'){ $MeetTypeVal="Faculty"; }

	$BosFacMemId=$del_id;
	$DelBosFacMember="update BosFacMember set BosFacMemStat='0' where BosFacMemId='$BosFacMemId' limit 1";
	$ResDelBosFacMember=fexecute($DelBosFacMember);
	if($ResDelBosFacMember)
	{
		?><script>ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacMemList","",".body_overlay","BosFacMemList");</script><?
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