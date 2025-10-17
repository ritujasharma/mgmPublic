
<?
require_once("../shared/shared_files.php");
$spcl_value=$_REQUEST['spcl_value'];
$last_updated=date('Y-m-d h:i:s');
$CounterFor="PRN";	
extract($_POST);
$UsrRoleId='|'.$_SESSION['UsrRoleId'].'|';

if($spcl_value=='Faculty')
{
	$phparray=array('#sel_faculty','#sel_level','#State','#sel_branch','#PRNTYP');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_course').val('').trigger('chosen:updated');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	$onclickFac='ajax_combo3("GenratePrnSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
	select_faculty("","1","1","","form-control input-sm","0",$onclickFac,'','','','1');
}
elseif($spcl_value=='CoLVl') 
{
	$phparray=array('#sel_level','#sel_branch','#PRNTYP','#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_course').val('').trigger('chosen:updated');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	$onclickLvl='ajax_combo3("GenratePrnSave.php","#app_list","#Cour","",".body_overlay","Course")';
	select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level","","",$onclickLvl);
}
elseif($spcl_value=='Course')
{
	$phparray=array('#PRNTYP','#sel_branch','#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_course').val('').trigger('chosen:updated');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	$onclickCou='ajax_combo3("GenratePrnSave.php","#app_list","#Clg","",".body_overlay","Colg")';
	if(!$_SESSION['CgCode'])
	{
		$onclickCou='ajax_combo3("GenratePrnSave.php","#app_list","#Clg","",".body_overlay","Colg")';
	}
	else{
		$onclickCou='ajax_combo3("GenratePrnSave.php","#app_list","#PRN","",".body_overlay","PRNType")';
	}
	if($_SESSION['CgId']!='')
    {
        $sel_college=$_SESSION['CgId'];$Condition='';
         $Condition=$Condition." and CfCoId in (select CfCoId from cocolleges where SnNo='$sel_session' and CfIntkLvl='2' and CfCgId='$sel_college' AND EntryStat='1')";
    }
	select_course(" and CfLevelId='$sel_level' ". $Condition,"1","1","","form-control input-sm chosen","",$onclickCou,'','','','1');	
}


elseif($spcl_value=='Colg')
{
	$phparray=array("#PRNTYP",'#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
			$('#sel_college').val('').trigger('chosen:updated');
		</script><?
	}
	if(STATE_IN_PRN_GENRATION=='true')
	{
		$onclickClg='ajax_combo3("GenratePrnSave.php","#app_list","#State","",".body_overlay","State")';
	}
	else{
		$onclickClg='ajax_combo3("GenratePrnSave.php","#app_list","#PRN","",".body_overlay","PRNType")';
	}
	
	select_college("1","1","","form-control input-sm chosen","","where CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId ='$sel_course')","",$onclickClg,"1","1","College");
}
elseif($spcl_value=='State')
{
	$State='';
	$phparray=array("#PRNTYP",'#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
		</script><?
	}
	SelectCodes(" AND CdCode!='MKB' ",'1',"form-control input-sm","State",'ajax_combo3("GenratePrnSave.php","#app_list","#PRN","",".body_overlay","PRNType")','1',"State","DO",$disabled,$multicheckbox);
}
elseif($spcl_value=='PRNType')
{
	$phparray=array("#PRNTYP",'#State');Valuesflush($phparray);
	foreach($phparray as $ArrVal)
	{
		?><script> 
			$('<? echo $ArrVal;?>').val('');
		</script><?
	}
	SelectCodes(" AND CdSpFlag LIKE '%$UsrRoleId%' ","1","form-control input-sm","PRNTYP",'ajax_combo3("GenratePrnSave.php","#app_list","#res1","",".body_overlay","ShowTbl")','1',"PRN Type","PRNTYP",$disabled,$multicheckbox);?>
	<script type="text/javascript">
	ajax_combo3("GenratePrnSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
	</script><?
}
elseif($spcl_value=='Approve')
{
	
	$ValidArray=['sel_faculty','sel_level','sel_course','sel_session','PRNTYP'];
	if(!$_SESSION['CgCode']){ array_push($ValidArray,'sel_college'); }
    foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
			new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element); 
			exit();
        }
	}
	
	//if(!empty($Approve) and $_SESSION['hroleid'])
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
					ajax_combo3("GenratePrnSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
				</script><?exit(); 
			}
		}
		if($_SESSION['CgId']!='')
    	{
			$sel_college=$_SESSION['CgId'];
		}
		if($PRNTYP=='1' or $PRNTYP=='2')
		{
			$response=GenratePRNNo($sel_session,$sel_course,$CounterFor,$Approve,$ArrUniqid,$ApprovStat,$sel_level,$ArrRemk,$is_provi,$ArrFormNo,$ArrStuId,$sel_college);
			$res=$response[0];
			$AlertMsg="PRNo. Generated Successfully...!!";
		}
		elseif($PRNTYP=='3' or $PRNTYP=='4')
		{
			foreach($Approve as $key => $FormNo)
			{
				$KeyForUniq=array_search($FormNo,$ArrFormNo);
				$m_uniq_id=$ArrUniqid[$KeyForUniq];
				$Remk=$ArrRemk[$KeyForUniq];
				$sqlicr="SELECT CfEligiTrack FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
				$resicr=fexecute($sqlicr);
				$dataicr=farray_fetch($resicr);
				extract($dataicr);
				if(empty($CfEligiTrack))
				{
					$CfEligiTrack="|".$is_provi."*".$last_updated."|";
				}
				else
				{
					$CfEligiTrack=$CfEligiTrack.$is_provi."*".$last_updated."*".$Remk."|";
				}
				$sql_prn="Update icrregnforms SET CfProvPrnRmk='$Remk', CfIsProv='$is_provi', CfEligiDate='$last_updated',CfEligiTrack='$CfEligiTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' limit 1";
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
				$KeyForUniq=array_search($FormNo,$ArrFormNo);
				$m_uniq_id=$ArrUniqid[$KeyForUniq];
				
				$sqlicr="SELECT CfEligiTrack FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
				$resicr=fexecute($sqlicr);
				$dataicr=farray_fetch($resicr);
				extract($dataicr);
				if(empty($CfEligiTrack))
				{
					$CfEligiTrack="|".$CfApprovStat."*".$last_updated."|";
				}
				else
				{
					$CfEligiTrack=$CfEligiTrack.$CfApprovStat."*".$last_updated."|";
				}
				$sql_prn="Update icrregnforms SET  CfApprovStat='$CfApprovStat',CfEligiDate='$last_updated',CfEligiTrack='$CfEligiTrack' where FormNo='$FormNo'  and uniq_id='$m_uniq_id' limit 1";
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
				$KeyForUniq=array_search($FormNo,$ArrFormNo);
				$m_uniq_id=$ArrUniqid[$KeyForUniq];
				$sqlicr="SELECT CfEligiTrack FROM `icrregnforms` where  FormNo='$FormNo' and uniq_id='$m_uniq_id' limit 1";
				$resicr=fexecute($sqlicr);
				$dataicr=farray_fetch($resicr);
				extract($dataicr);
				if(empty($CfEligiTrack))
				{
					$CfEligiTrack="|".$CfApprovStat."*".$last_updated."*".$reasontyp."|";
				}
				else
				{
					$CfEligiTrack=$CfEligiTrack.$CfApprovStat."*".$last_updated."*".$reasontyp."|";
				}
				$sql_prn="Update icrregnforms SET  CfApprovStat='$CfApprovStat',CfEligiDate='$last_updated',CfEligiTrack='$CfEligiTrack',CfProvPrnRmk='$reasontyp'  where FormNo='$FormNo'  and uniq_id='$m_uniq_id' limit 1";
				$res=fexecute($sql_prn);
				
			}
		}
		
			
		if($res)
		{?>
			<script type="text/javascript">
				ajax_combo3("GenratePrnSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
			</script><?
		
			new_alert('fa fa-Sucess','SUCCESS',$AlertMsg, 'Green', 'close','','','',$Element);exit();
		}
		else
		{?>
			<script type="text/javascript">
				ajax_combo3("GenratePrnSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
			</script><?
			new_alert('fa fa-warning','WARNING',"OOPS Something Went Wrong...!", 'Red', 'close','','','',$Element);exit();
		}
		
	}
	else
	{?>
		<script type="text/javascript">
			ajax_combo3("GenratePrnSave.php","#app_list","#res1","",".body_overlay","ShowTbl");
		</script><?
		new_alert('fa fa-warning','WARNING',"Please check the checkbox for Approval...!", 'Red', 'close','','','',$Element);exit();
	}
}
elseif($spcl_value=='ShowReason')
{
	SelectCodes("",$refresh,"multiselect-ui form-control input-sm","PRNRES",$onclick,$compl,"Reason Type","PRNRES",$disabled,"1");
	//SelectCodes("",$refresh,"multiselect-ui form-control input-sm","PRNRES",$onclick,$compl,"Reason Type","PRNRES",$disabled,"1");
}
elseif($spcl_value=='ShowTbl')
{
	if($PRNTYP=='7')
	{
		unset($PRNRES);
		?>
		<script type="text/javascript">
		//$("#PRNRES option:selected").removeAttr("selected");
		$("#PRNRES").multiselect("clearSelection");
			$("#Reason").css("display","block");
			//ajax_combo3("GenratePrnSave.php","#app_list","#Reason","",".body_overlay","ShowReason");
		</script><?
	}
	else
	{
		unset($PRNRES);?>
		<script type="text/javascript">$("#Reason").css("display","none");//$('#Reason').empty()</script><?
	}
	?>
	<div class="col-md-12 table-responsive" style="padding:0px; text-align:center;">
	<div class="wrap">
	<div class="inner_table11">
	<table id="myTable" class="table mytable table-hover table-bordered table-inverse"><?
		if($_SESSION['CgCode'])
		{
			$sel_college=$_SESSION['CgId'];
		}
		$Arrcollege=explode('|', $sel_college);
		$sel_college="'".implode("','", $Arrcollege)."'";

		$SqlState="SELECT StateId,StateName FROM `CtState`";
		$RsState=fexecute($SqlState);
		$CtState=array();
		while($DataState=farray_fetch($RsState))
		{
			extract($DataState);
			$CtState[$StateId]=$StateName;
		}
		$Gender=array();
		$Gender['M'] = 'Male';$Gender['F'] = 'Female';$Gender['T'] = 'TransGender';
		$PRNTYPCondi="";
		if($PRNTYP=='3')
		{
			$ApproveCondi='';
			if(COLLEGE_MASTER_MODE=='TECHNICAL')
			{
				$ApproveCondi=" and StuId in ( SELECT p.StuId FROM `TabStuPersonal`  as p join TabStuAcademic as a  on p.StuId=a.StuId where p.StuStat='1' and p.EntryStat='A' and StuAcadFacId='$sel_faculty' and StuAcadCoId='$sel_course' and StuAcadCgId in ($sel_college) and a.StuStat='1' )";
			}
			$PRNTYPCondi=" and CfIsProv='Y' and RgNo!='' and CfApprovStat='H' $ApproveCondi";
		}
		elseif($PRNTYP=='4')
		{
			$PRNTYPCondi=" and CfIsProv='N' and RgNo!='' and CfApprovStat='H'";
		}
		elseif($PRNTYP=='5')
		{
			$PRNTYPCondi=" and RgNo!='' and CfApprovStat='H'";
		}
		elseif($PRNTYP=='6')
		{
			$PRNTYPCondi=" and RgNo!='' and CfApprovStat='NE'";
		}
		else 
		{
			$PRNTYPCondi=" and RgNo='' and CfApprovStat='H'";	
		}
		$StateCondi="";
		if($State=='1' and STATE_IN_PRN_GENRATION=='true')
		{
			$StateCondi=" and CfState='27' ";
		}
		if($State=='3' and STATE_IN_PRN_GENRATION=='true')
		{
			$StateCondi=" and CfState!='27' ";
		}
		$sql="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,
		CfQuotaId,CfState,Branch,FullName,RgNo,StuId,CfProvPrnRmk,CfIsProv,CgId,EmId from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session'  and CfCoId='$m_sel_course' and CgId in ($sel_college) and stage4='yes'  $PRNTYPCondi $StateCondi ORDER BY FullName,Name asc ";
		$result=fexecute($sql);
		$numrows=mysqli_num_rows($result);
		if($numrows!='0')
		{
			?>
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial; font-weight:bold;">
				<td style="text-align:center">No.</td>
				<td style="text-align:center">PR No.</td>
				<td>Name of the Student</td>
				<td style="text-align:center">Gender</td>
				<td style="text-align:center">Birth Date</td> 
				<? if(STATE_IN_PRN_GENRATION=='true'){ ?><td>State</td> <? }?>
				<td style="text-align:center">Admission Date</td> 
				<td>Branch</td>
				<td>Student Category</td><?
				if($LevelId!='8' and PARAM_CONFIG_MODE=='MUHS')
				{?>
					<td>Quota</td>
					<td>CET Type</td>
					<td style="text-align:center">CET Marks</td><?
				}
				if(PARAM_CONFIG_MODE=='MUHS')
				{?>
					<td>Domicile State</td>
					<td>Admitted Category</td>
					
					<td style="text-align:center">Action</td>
				<? }
				if($PRNTYP!='7')
				{?>
					<td>Remark</td><?
				}
				if(PARAM_CONFIG_MODE=='SRTMU')
				{ ?>
					<td>Student Profile</td>
				<? } ?>
				<td style="text-align:center"><input type="button" style="width:80px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="AssignPRNDoThis()" style="padding-top:0px;padding-bottom:0px;"/> </td>
			</tr>
			<script type="text/javascript">$("#btn_approve").prop("disabled",false);</script><?
		}else
		{
			echo "<span style='color:red'>Data Not Found...!</span>";
		}
		$i=1;
		$ArrStateId=array();
		$ArrStateName=array();
		while($fetch=farray_fetch($result))
		{
			$FormNo=$fetch['FormNo'];
			$RgNo=$fetch['RgNo'];
			$Name=$fetch['Name'];
			$StuId=$fetch['StuId'];
			$Father=$fetch['Father'];
			$CfLastName=$fetch['CfLastName'];
			$gender=$fetch['Sex'];
			$uniq_id=$fetch['uniq_id'];
			$CgId=$fetch['CgId'];
			$EmId=$fetch['EmId'];
			$FullName=$fetch['FullName'];
			$Caste=$fetch['Caste'];
			$CfAdmiCate=$fetch['CfAdmiCate'];
			$CfCetType=$fetch['CfCetType'];
			$CfCetMk=$fetch['CfCetMk'];
			$stu_dob1=$fetch['BirthDate'];
			$admi_date1=$fetch['app_date'];
			$admi_date=substr($admi_date1,0,10);
			$QuotaId=$fetch['CfQuotaId'];
			$Branch=$fetch['Branch'];
			$CfProvPrnRmk=$fetch['CfProvPrnRmk'];
			$CfIsProv=$fetch['CfIsProv'];
			$PROV_PRN_IDENTIFIER='';
			
			if (PARAM_CONFIG_MODE == 'BATU')
			{
				$StudPaidFeesSql = "SELECT PaymentAmnt from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId and EmId=StuAdmPayEmId  where Module='AF' and StuAdmPayModule='AF' and PaymentStat='1' and StuId='$StuId' and StuAdmPayStuId='$StuId' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPaySnNo='$sel_session' and SnNo='$sel_session' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$EmId' and EmId='$EmId'";
				$StudPaidFees = get_val($StudPaidFeesSql,"PaymentAmnt");
				if ($StudPaidFees=="") { continue; }
			}
            if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
            {
                $PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
            }
			$admi_date = date("d-m-Y", strtotime($admi_date));
			$stu_dob1 = date("d-m-Y", strtotime($stu_dob1));
			
			if(in_array($QuotaId,$ArrQuotaId))
			{
				$QuotaName=$ArrQuotaName[array_search($QuotaId,$ArrQuotaId)];
			}
			else 
			{
				$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId' limit 1","QuotaName"); 
				$ArrQuotaId[]=$QuotaId;
				$ArrQuotaName[]=$QuotaName;
			}
			
			$state_id=$fetch['CfState']; 
			
			if(in_array($state_id,$ArrStateId))
			{
				$domicile=$ArrStateName[array_search($state_id,$ArrStateId)];
			}
			else 
			{
				$domicile=get_val("Select StateName from " . TABLE_STATE . " where StateId='$state_id'  limit 1","StateName");
				$ArrStateId[]=$state_id;
				$ArrStateName[]=$domicile;
			}
			
			if(in_array($CfAdmiCate,$ArrAdmCasteId))
			{
				$AdmiCatName=$ArrAdmCasteName[array_search($CfAdmiCate,$ArrAdmCasteId)];
			}
			else 
			{
				$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
				$ArrAdmCasteId[]=$CfAdmiCate;
				$ArrAdmCasteName[]=$AdmiCatName;
			}
			
			if(in_array($Caste,$ArrCasteId))
			{
				$StuCatName=$ArrCasteName[array_search($Caste,$ArrCasteId)];
			}
			else 
			{
				$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
				$ArrCasteId[]=$Caste;
				$ArrCasteName[]=$StuCatName;
			}
			
			if(in_array($CfCetType,$ArrEntId))
			{
				$EntShName=$ArrEntName[array_search($CfCetType,$ArrEntId)];
			}
			else 
			{
				$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");
				$ArrEntId[]=$CfCetType;
				$ArrEntName[]=$EntShName;
			}
			?>
			<tr>
				<td style="text-align:center"><?php echo $i++;?></td>
				<td style="text-align:center"><?php echo $PROV_PRN_IDENTIFIER.$RgNo;?></td>
				<td ><? 
					if(empty($FullName))
					{
						echo $Name .' '.$Father.' '. $CfLastName ;
					}
					else
					{ 
						echo $FullName;
					} ?>
				</td>
				<td  style="text-align:center"><? echo $Gender[$gender];?></td>
				<td style="text-align:center"><?php echo $stu_dob1; ?></td>
				
				<?if( STATE_IN_PRN_GENRATION=='true'){ ?><td>  <?echo $CtState[$state_id]; ?> </td> <? }?>
				<td style="text-align:center"><?php echo $admi_date; ?></td>
				<td ><?php echo $Branch; ?></td>
				<td ><?php echo $StuCatName; ?></td><?
				if($LevelId!='8' and PARAM_CONFIG_MODE=='MUHS')
				{?>
					<td ><?php echo $QuotaName; ?></td>
					<td ><?php echo $EntShName; ?></td>
					<td style="text-align:center"><?php echo $CfCetMk; ?></td><?
				}
				if(PARAM_CONFIG_MODE=='MUHS')
				{?>
					<td ><?php echo $domicile; ?></td>
					<td ><?php echo $AdmiCatName; ?></td>
					<td style="text-align:center"><a  href="stud_reg_form.php?mode=view&FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>" ><i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:15px;"></i></a></td><?
				}
				if($PRNTYP!='7')
				{?>
				<td><input type="text" name="ArrRemk[]" style="width:100%" maxlength="500" value="<? echo $CfProvPrnRmk;?>"> </td><?
				}
				if(PARAM_CONFIG_MODE=='SRTMU')
				{ 
					$CfBrId=get_val("SELECT CfBrId FROM `branch` where branch_code='$Branch' and CfCoId='$sel_course' limit 1","CfBrId");
            
					?>
					<td style="text-align:center">
						<a href="BulkEnrollFormPdf.php?A=<? echo base64_encode($uniq_id); ?>&sel_session=<? echo $sel_session; ?>&DD=<?=base64_encode($StuId);?>&FacId=<? echo $sel_faculty; ?>&sel_level=<? echo $sel_level; ?>&sel_course=<? echo $sel_course; ?>&sel_branch=<? echo $CfBrId; ?>&EmId=<? echo $EmId; ?>&sel_college=<? echo $CgId; ?>" target="_blank" style="color:red; text-decoration:none;" title=""><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
					</td>
					
				<? } ?>
				<td style="text-align:center"> 
					<input type="checkbox" name="Approve[]" id="" value="<? echo $FormNo; ?>">
					<input type="hidden" name="ArrUniqid[]" value="<? echo $uniq_id; ?>">
					<input type="hidden" name="ArrStuId[]" value="<? echo $StuId; ?>">
					<input type="hidden" name="ArrFormNo[]" value="<? echo $FormNo; ?>">
				</td>
			</tr><? 
		} ?>
		
	</table>
</div>
</div>
</div><?
}?>
<script type="text/javascript">
	$(".chosen").chosen();
</script>