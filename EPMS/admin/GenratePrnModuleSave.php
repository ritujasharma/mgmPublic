
<?
require_once("../shared/shared_files.php");
$spcl_value=$_REQUEST['spcl_value'];
$last_updated=date('Y-m-d h:i:s');
$CounterFor="PRN";	
extract($_POST);
$UsrRoleId='|'.$_SESSION['UsrRoleId'].'|';
if($_SESSION['CgId']!='')
{
	$sel_college=$_SESSION['CgId'];
}
if($spcl_value=='Faculty')
{
	$phparray=array('#sel_faculty','#sel_level','#State','#sel_branch','#PRNTYP',"#sel_branch","#EmId");Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_course').val('').trigger('chosen:updated');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	$onclickFac='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
	select_faculty("","1","1","","form-control input-sm","0",$onclickFac,'','','','1');
}
elseif($spcl_value=='CoLVl') 
{
	$phparray=array('#sel_level','#PRNTYP','#State',"#sel_branch","#EmId");Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_course').val('').trigger('chosen:updated');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	$onclickLvl='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Cour","",".body_overlay","Course")';
	select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level","","",$onclickLvl);
}
elseif($spcl_value=='Course')
{
	$phparray=array('#PRNTYP','#State',"#sel_branch","#EmId");Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_course').val('').trigger('chosen:updated');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	
	if($_SESSION['CgId']!='')
    {
        $sel_college=$_SESSION['CgId'];$Condition='';
        $Condition=$Condition." and CfCoId in (select distinct CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' AND EntryStat='1')";
    }
	select_course(" and CfLevelId='$sel_level' ". $Condition,"1","1","","form-control input-sm chosen","",'ajax_combo3("GenratePrnModuleSave.php","#app_list","#DivBranch","",".body_overlay","ShowBranch")','','','','1');	
}
elseif($spcl_value=='ShowBranch')
{
	$phparray=array('#PRNTYP','#State',"#sel_branch","#EmId");Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
    $onclickBr='ajax_combo3("GenratePrnModuleSave.php","#app_list","#DivExam","",".body_overlay","ShowExam")';
	
    select_branch("1","","","form-control input-sm",$disabled,"",$onclickBr,"",'1',"1","");
}
elseif($spcl_value=='ShowExam')
{
	$phparray=array('#PRNTYP','#State',"#EmId");Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
    $onclickEm='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Clg","",".body_overlay","Colg")';
	if(!$_SESSION['CgCode'])
	{
		$onclickEm='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Clg","",".body_overlay","Colg")';
	}
	else{
		$onclickEm='ajax_combo3("GenratePrnModuleSave.php","#app_list","#PRN","",".body_overlay","PRNType")';
	}
	select_exam("1","1","","form-control input-sm",$disabled,"",$onclickEm,"Exam","","","1");
}
elseif($spcl_value=='Colg')
{
	$phparray=array("#PRNTYP",'#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');	$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	if(STATE_IN_PRN_GENRATION=='true')
	{
		$onclickClg='ajax_combo3("GenratePrnModuleSave.php","#app_list","#State","",".body_overlay","State")';
	}
	else{
		$onclickClg='ajax_combo3("GenratePrnModuleSave.php","#app_list","#PRN","",".body_overlay","PRNType")';
	}
	select_college("1","1","","form-control input-sm chosen","","where CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId ='$sel_course')","",$onclickClg,"1","1","College");
}
elseif($spcl_value=='State')
{
	$State='';
	$phparray=array("#PRNTYP",'#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 	$('<? echo $ArrVal;?>').val('');</script><?
	}
	SelectCodes(" AND CdCode!='MKB' ",'1',"form-control input-sm","State",'ajax_combo3("GenratePrnModuleSave.php","#app_list","#PRN","",".body_overlay","PRNType")','1',"State","DO",$disabled,$multicheckbox);
}
elseif($spcl_value=='PRNType')
{
	$phparray=array("#PRNTYP",'#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 	$('<? echo $ArrVal;?>').val('');	</script><?
	}
	SelectCodes(" AND CdSpFlag LIKE '%$UsrRoleId%' ","1","form-control input-sm","PRNTYP",'ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","ShowTbl")','1',"PRN Type","PRNTYP",$disabled,$multicheckbox);?>
	<script type="text/javascript">ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","ShowTbl");</script><?
}
elseif($spcl_value=='Approve')
{
	?><script>$('.body_overlay1').show();</script><?
	$ValidArray=['sel_faculty','sel_level','sel_course','sel_session','PRNTYP',"sel_branch"];
	if(!$_SESSION['CgCode']){ array_push($ValidArray,'sel_college'); }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
			new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); exit();
        }
	}
	if(!empty($Approve))
	{
		//function to genrate PRN Number shared/CustomFunctions.php
		if($PRNTYP=='2' or $PRNTYP=='4')
		{
			$is_provi='Y';
			$ParaForAlertTo="Provisional";
			$ParaForAlertFrom="Permanent";
		}
		elseif($PRNTYP=='1' or $PRNTYP=='3')
		{
			$is_provi='N';
			$ParaForAlertTo="Permanent";
			$ParaForAlertFrom="Provisional";
		}
		elseif($PRNTYP=='7')
		{
			if(empty($PRNRES))
			{
				new_alert('fa fa-check', 'WARNING', 'Please Select Reason Type...!', 'Red', 'close','','','','PRNRES'); ?>
				<script type="text/javascript">
					ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
				</script><?exit(); 
			}
		}
		if($PRNTYP!='1' and  $PRNTYP!='2')
		{
			$sqlIcr="SELECT CfEligiTrack,FormNo FROM `icrregnforms` where FormNo IN ('" . implode($Approve, "', '") . "') ";
			$RessqlIcr=fexecute($sqlIcr);
			while($DataRessqlIcr=farray_fetch($RessqlIcr))
			{
				extract($DataRessqlIcr);
				$FormWiseEligiTrack[$FormNo]=$CfEligiTrack;
			}
		}
		
		if($PRNTYP=='1' or $PRNTYP=='2')
		{
			//$response=GenratePRNNo($sel_session,$sel_course,$CounterFor,$Approve,$ArrUniqid,$ApprovStat,$sel_level,$ArrRemk,$is_provi,$ArrFormNo,$ArrStuId,$sel_college);
			$PrnInfoDet=array("SnNO"=>$sel_session,"CoId"=>$sel_course,"BrId"=>$sel_branch,"CoLvl"=>$sel_level,"EmId"=>$EmId,"is_provi"=>$is_provi);
			$response=GenratePRNNew($PrnInfoDet,$Approve,$StudentList,$ArrRemk);
			$res=$response[0];
			$AlertMsg="PRNo. Generated Successfully...!!";
		}
		elseif($PRNTYP=='3' or $PRNTYP=='4')
		{
			foreach($Approve as $key => $FormNo)
			{
				$Remk=$ArrRemk[$FormNo];
				$CfEligiTrack=$FormWiseEligiTrack[$FormNo];
				if(empty($CfEligiTrack))
				{
					$CfEligiTrack="|".$is_provi."*".$last_updated."|";
				}
				else
				{
					$CfEligiTrack=$CfEligiTrack.$is_provi."*".$last_updated."*".$Remk."|";
				}
				$sql_prn="Update icrregnforms SET CfProvPrnRmk='$Remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfEligiTrack' where FormNo='$FormNo'  limit 1";
				$res=fexecute($sql_prn);
			}
			$AlertMsg="Students Eligible from $ParaForAlertFrom To $ParaForAlertTo Successfully...!!";
		}
		elseif($PRNTYP=='5' or $PRNTYP=='6')
		{
			if($PRNTYP=='5')
			{
				$CfApprovStat='NE';
				$AlertMsg="Students Eligibility Canceled  Successfully...!!";
			}
			elseif($PRNTYP=='6')
			{
				$CfApprovStat='H';
				$AlertMsg="Students Eligibility Granted  Successfully...!!";
			}
			
			foreach($Approve as $key => $FormNo)
			{
				$CfEligiTrack=$FormWiseEligiTrack[$FormNo];
				if(empty($CfEligiTrack))
				{
					$CfEligiTrack="|".$CfApprovStat."*".$last_updated."|";
				}
				else
				{
					$CfEligiTrack=$CfEligiTrack.$CfApprovStat."*".$last_updated."|";
				}
				$sql_prn="Update icrregnforms SET  CfApprovStat='$CfApprovStat',CfEligiDate='$last_updated',CfEligiTrack='$CfEligiTrack' where FormNo='$FormNo' limit 1";
				$res=fexecute($sql_prn);
			}
		}
		elseif($PRNTYP=='7')
		{
			$reasontyp='/'.implode('/',$PRNRES).'/';
			$CfApprovStat='R';
			$AlertMsg="Students Rejected Successfully...!!";
			foreach($Approve as $key => $FormNo)
			{
				$CfEligiTrack=$FormWiseEligiTrack[$FormNo];
				if(empty($CfEligiTrack))
				{
					$CfEligiTrack="|".$CfApprovStat."*".$last_updated."*".$reasontyp."|";
				}
				else
				{
					$CfEligiTrack=$CfEligiTrack.$CfApprovStat."*".$last_updated."*".$reasontyp."|";
				}
				$sql_prn="Update icrregnforms SET  CfApprovStat='$CfApprovStat',CfEligiDate='$last_updated',CfEligiTrack='$CfEligiTrack',CfProvPrnRmk='$reasontyp'  where FormNo='$FormNo' limit 1";
				$res=fexecute($sql_prn);
			}
		}?>
		<script type="text/javascript">	
		ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
		//setTimeout(function(){ $('.body_overlay1').hide(); }, 2000);</script><?	
		?>
		<script>
		
		</script><?
		if($res)
		{
			new_alert('fa fa-Sucess','SUCCESS',$AlertMsg, 'Green', 'close','','','',$Element);exit();
		}
		else
		{
			new_alert('fa fa-warning','WARNING',"OOPS Something Went Wrong...!", 'Red', 'close','','','',$Element);exit();
		}
	}
	else
	{?>
		<script type="text/javascript">ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
		setTimeout(function(){ $('.body_overlay1').hide(); }, 2000);</script><?
		new_alert('fa fa-warning','WARNING',"Please check the checkbox for Approval...!", 'Red', 'close','','','',$Element);exit();
	}
}
elseif($spcl_value=='ShowReason')
{
	SelectCodes("",$refresh,"multiselect-ui form-control input-sm","PRNRES",$onclick,$compl,"Reason Type","PRNRES",$disabled,"1");
}
elseif($spcl_value=='ShowTbl')
{
	?><script>$('.body_overlay1').show();</script><?
	if($PRNTYP=='4' or $PRNTYP=='3')
	{
		?> <script>$("#btn_smssend").prop("disabled", false);</script><?
	}
	else {
		?> <script> $("#btn_smssend").prop("disabled", true); </script><?
	}
	if(!empty($PRNTYP))
	{
		
		include 'GenratePrnModuleTbl.php';
	}?>
	<script>
	setTimeout(function(){ $('.body_overlay1').hide(); }, 2000);
	</script><?
}
elseif($spcl_value=='SendBulkSms')
{
	$Sqlicrregnforms="select RgNo,Mobile,FormNo from icrregnforms WHERE FormNo IN ('" . implode($Approve, "', '") . "') ";
	$Resicrregnforms=fexecute($Sqlicrregnforms);
	$StuMobile=array(); $StuRgNo=array();
	while($Dataicrregnforms=farray_fetch($Resicrregnforms))
	{
        extract($Dataicrregnforms);
		$StuMobile[$FormNo]=$Mobile;
		$StuRgNo[$FormNo]=$RgNo;
	}
	foreach($Approve as $FormNo)
	{
		$RgNo=$StuRgNo[$FormNo];
		$mobile=$StuMobile[$FormNo];
		$Message="Dear student ,You are eligible for enrolled  course and your PRN Number is $RgNo. From ".MSG_SENDER;
    	TEXT_MSG($mobile,$Message);
	}?>
	<script type="text/javascript">ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","ShowTbl");</script><?
	new_alert('fa fa-Sucess','SUCCESS','Sms Send Successfully...!', 'Green', 'close','','','',$Element);exit();
}?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>