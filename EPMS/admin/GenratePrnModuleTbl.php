<?php
    if($PRNTYP=='7')    
	{
		unset($PRNRES);?>
		<script type="text/javascript">
		    $("#PRNRES").multiselect("clearSelection");
			$("#Reason").css("display","block");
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

		$CategoryMaster="select CatCode,CatId from ". TABLE_CATEMASTER ." WHERE CatType='1'";
		$ResCategoryMaster=fexecute($CategoryMaster);
		$CategoryMaster=array();
		while($DataCategory=farray_fetch($ResCategoryMaster))
		{
			extract($DataCategory);
			$CategoryMaster[$CatId]=$CatCode;
		}
		if( PARAM_CONFIG_MODE=='MUHS'){
			
			$QueryEntranceExm="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms  where BatchNo='$m_sel_session'  and CfCoId='$m_sel_course' and CgId in ($sel_college) and stage4='yes') ";
			$ResEntranceExm=fexecute($QueryEntranceExm);
			$EntranceMaster=array();
			while($DataEntranceExm=farray_fetch($ResEntranceExm))
			{
				extract($DataEntranceExm);
				$EntranceMaster[$EntId]=$EntName;
			}
			
			$QuotaQuery="Select QuotaName,QuotaId from " . TABLE_QUOTA."";
			$ResQuotaQuery=fexecute($QuotaQuery);
			$QuotaMaster=array();
			while($DataResQuotaQuery=farray_fetch($ResQuotaQuery))
			{
				extract($DataResQuotaQuery);
				$QuotaMaster[$QuotaId]=$QuotaName;
			}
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
		if(STATE_IN_PRN_GENRATION=='true' or PARAM_CONFIG_MODE=='MUHS'){
			
			$SqlState="SELECT StateId,StateName FROM `CtState` where StateId in (select distinct CfState from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session'  and CfCoId='$m_sel_course' and CgId IN ('" . implode($Arrcollege, "', '") . "')  and stage4='yes' and EmId='$EmId' $PRNTYPCondi $StateCondi )";
			$RsState=fexecute($SqlState);
			$CtState=array();$DomicileMaster=array();
			while($DataState=farray_fetch($RsState))
			{
				extract($DataState);
				$CtState[$StateId]=$StateName;
				$DomicileMaster[$StateId]=$StateName;
			}
		}
		if (PARAM_CONFIG_MODE == 'BATU')
		{
			$SqlPaymentResponse = "SELECT PaymentAmnt,StuId from PaymentResponse  JOIN StuAdmPaymentDetails  ON StuId=StuAdmPayStuId and PaymentId=StuAdmPayResId and EmId=StuAdmPayEmId  where StuAdmPaySnNo='$sel_session' and SnNo='$sel_session' and Module='AF' and StuAdmPayModule='AF' and PaymentStat='1' and StuAdmPaidStat='1' and StuAdmPayStat='1' and StuAdmPayCoId='$sel_course' and StuAdmPayEmId='$EmId' and EmId='$EmId'";
			$ResSqlPaymentResponse=fexecute($SqlPaymentResponse);
			$CtState=array();
			while($DataPaymentResponse=farray_fetch($ResSqlPaymentResponse))
			{
				extract($DataPaymentResponse);
				$PaymentDetails[$StuId]=$PaymentAmnt;
			}
		}
		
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
			</tr><?
		unset($Arrnumrows);	$i=1;	
		foreach ($Arrcollege as $key => $SingleClg) 
		{
			$sql="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,
			CfQuotaId,CfState,Branch,FullName,RgNo,StuId,CfProvPrnRmk,CfIsProv,CgId,EmId from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session'  and CfCoId='$m_sel_course' and CgId in ($SingleClg) and stage4='yes' and EmId='$EmId' $PRNTYPCondi $StateCondi ORDER BY FullName,Name asc ";
			$result=fexecute($sql);
			$Arrnumrows[]=mysqli_num_rows($result);
			
			$ArrStateId=array();
			$ArrStateName=array(); unset($ClgWiseStudent);
			while($fetch=farray_fetch($result))
			{
				extract($fetch);
				$gender=$Sex;
				$stu_dob1=$BirthDate;
				$admi_date1=$app_date;
				$admi_date=substr($admi_date1,0,10);
				$QuotaId=$CfQuotaId;
				$PROV_PRN_IDENTIFIER='';
				$state_id=$CfState; 
			
				if (PARAM_CONFIG_MODE == 'BATU')
				{
					$StudPaidFees =$PaymentDetails[$StuId];
					if ($StudPaidFees=="") { continue; }
				}
				if(SHOW_PROV_PRN_IDENTIFIER=='True' and $CfIsProv=='Y')
				{
					$PROV_PRN_IDENTIFIER=PROV_PRN_IDENTIFIER;
				}
				$admi_date = date("d-m-Y", strtotime($admi_date));
				$stu_dob1 = date("d-m-Y", strtotime($stu_dob1));
				$QuotaName=$QuotaMaster[$QuotaId];
				$domicile=$DomicileMaster[$state_id];
				$AdmiCatName=$CategoryMaster[$CfAdmiCate];
				$StuCatName=$CategoryMaster[$Caste];
				$EntShName=$EntranceMaster[$EntId];?>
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
						<td><input type="text" name="ArrRemk[<? echo $FormNo; ?>]" style="width:100%" maxlength="500" value="<? echo $CfProvPrnRmk;?>"> </td><?
					}
					if(PARAM_CONFIG_MODE=='SRTMU')
					{ 
						$CfBrId=get_val("SELECT CfBrId FROM `branch` where branch_code='$Branch' and CfCoId='$sel_course' limit 1","CfBrId");?>
						<td style="text-align:center">
							<a href="BulkEnrollFormPdf.php?A=<? echo base64_encode($uniq_id); ?>&sel_session=<? echo $sel_session; ?>&DD=<?=base64_encode($StuId);?>&FacId=<? echo $sel_faculty; ?>&sel_level=<? echo $sel_level; ?>&sel_course=<? echo $sel_course; ?>&sel_branch=<? echo $CfBrId; ?>&EmId=<? echo $EmId; ?>&sel_college=<? echo $CgId; ?>" target="_blank" style="color:red; text-decoration:none;" title=""><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:18px;"></i></a>
						</td><? 
					} ?>
					<td style="text-align:center"> 
						<input type="checkbox" name="Approve[]" id="" value="<? echo $FormNo; ?>">
					</td>
				</tr><? 
				$ClgWiseStudent[]=$FormNo;
			}?>
			<input type="hidden" name="StudentList[<? echo $SingleClg;?>]" id="" value="<? echo implode('|',$ClgWiseStudent); ?>"><?
		}
		$Arrnumrows=array_unique($Arrnumrows);
		if(in_array(0,$Arrnumrows) and sizeof($Arrnumrows)=='1')
		{
			echo "<span style='color:red'>Data Not Found...!</span>";
		}
		else
		{
			?><script type="text/javascript">$("#btn_approve").prop("disabled",false);</script><?
		}
		?>
	</table>
</div>
</div>
</div>
