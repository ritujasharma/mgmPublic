<?extract($_POST);
	$sel_levelimplode="|".implode("|",$sel_level)."|";
	$Querystring="&sel_level=".base64_encode($sel_levelimplode)."&sel_college=".base64_encode($sel_college)."&sel_course=".base64_encode($sel_course)."&sel_rmkby=".$sel_rmkby;
	$fact_login=$_SESSION['froleid'];
	$scrut_login=$_SESSION['scroleid'];
	$hod_login=$_SESSION['hroleid'];

	$SqlQuota="Select QuotaName,QuotaId from " . TABLE_QUOTA ."";
	$ResSqlQuota=fexecute($SqlQuota);
	$ArrQuotaName=array();
	while($DataResSqlQuota=farray_fetch($ResSqlQuota))
	{
		extract($DataResSqlQuota);
		$ArrQuotaName[$QuotaId]=$QuotaName;
	}
	$SqlCate="select CatCode,CatId from ". TABLE_CATEMASTER ." WHERE CatType='1' ";
	$ResSqlCate=fexecute($SqlCate);$ArrCatCode=array();
	while($DataResSqlCate=farray_fetch($ResSqlCate))
	{
		extract($DataResSqlCate);
		$ArrCatCode[$CatId]=$CatCode;
	}
	$SqlEnt="select EntName,EntId from ". TABLE_EntranceExm ." where EntId in (select distinct CfCetType from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty')";
	$ResSqlEnt=fexecute($SqlEnt);
	$ArrEntName=array();
	while($DataResSqlEnt=farray_fetch($ResSqlEnt))
	{
		extract($DataResSqlEnt);
		$ArrEntName[$EntId]=$EntName;
	}
	
	$SqlState="Select StateName,StateId from " . TABLE_STATE . " where StateId in (select distinct CfState from icrregnforms where BatchNo='$m_sel_session' and CfFcId='$sel_faculty')";
	$ResSqlState=fexecute($SqlState);
	$ArrStateName=array();
	while($DataResSqlState=farray_fetch($ResSqlState))
	{
		extract($DataResSqlState);
		$ArrStateName[$StateId]=$StateName;
	}

	$m_sel_course=explode('|', $sel_course);
	$i=1;
	foreach($Arrsel_college as $CgId)
	{
		foreach($m_sel_course as $CoId)
		{
			if($sel_rmkby=='' and $_SESSION['CgCode']){ $QueryCond="(CfApprovStat='N' or CfApprovStat='')";}
			elseif($sel_rmkby=='C' and $_SESSION['CgCode']){$QueryCond="(CfApprovStat='CR' or CfApprovStat='VCR')";}
			elseif($fact_login=='R2' and $sel_rmkby==''){$QueryCond=" CfApprovStat='C'";}
			elseif($fact_login=='R2' and $sel_rmkby=='F'){$QueryCond="(CfApprovStat='FR' or CfApprovStat='VFR')";}
			elseif($scrut_login=='R3' and empty($sel_rmkby)){$QueryCond=" (CfApprovStat='C' or  CfApprovStat='F') ";}
			elseif($scrut_login=='R3' and $sel_rmkby=='S'){$QueryCond="(CfApprovStat='SR' or CfApprovStat='VSR')";}
			elseif($hod_login=='R4' and $sel_rmkby==''){$QueryCond=" CfApprovStat='S'";}
			elseif($hod_login=='R4' and $sel_rmkby=='H'){$QueryCond="(CfApprovStat='HR' or CfApprovStat='VHR')";}
			elseif($sel_rmkby!=''){$QueryCond=" (CfApprovStat='".$sel_rmkby."R' or CfApprovStat='V".$sel_rmkby."R')";}

			if($sel_rmkby=='CF'){ $QueryCond="CfCoId!=''";}
						
			if($sel_rmkby=='CF')
			{ 
				$QuertCouCondi=" and CfCoId='$CoId'";
			}
			else
			{
				$QuertCouCondi=" and CfCoId='$CoId' and stage4='yes' ";
			}

			echo $sql="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date, CfAdmiDate,CfQuotaId,CfState,Branch,CfCoId,stage4,FullName from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo='' $QuertCouCondi  and CgId='$CgId' and $QueryCond order by FullName ,Name asc";
			$ResGetStud=fexecute($sql);
			$IsData=mysqli_num_rows($ResGetStud);
			
			if($IsData!=0)
			{
				$clg_name=get_val("select concat(CgCode,'-',CgName) as clg from Colleges where CgId='$CgId' limit 1","clg");
				$course_name=get_val("select CoName from Courses where CfCoId='$CoId' limit 1","CoName");
				$intake=get_val("select sum(Intake) as Intake from cocolleges where SnNo='$sel_session' And CfCoId='$CoId' And CfCgId='$CgId'","Intake");
				//$intake=ChkIntakeLevel($CgCode,$sel_session,$CoId,$sel_branch);//anuja
				?>
				<table id="myTable" class="table mytable table-hover table-bordered table-inverse">
					<tr>
						<th colspan="7" style="text-align:left;font-size:14px !important;">College Name: <? echo $clg_name;?> </th>
						<th colspan="7" style="text-align:left;font-size:14px !important;">Course Name: <? echo $course_name;?> </th>
					</tr>
					<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
						<th align="center">Sr. No.</th>
						<th>Name of the Student</th>
						<th>Gender</th>
						<th width="6%">Birth Date</th>
						<th width="8%">Admission Date</th>
						<?if($LevelId!='8'){?><th width="7%">Quota</th><?}?>
						<th>Domicile State</th>
						<th>Student Category</th>
						<th>Admitted Category</th><? 
						if($LevelId!='8')
						{?>
							<th width="5%">CET Type</th>
							<th align="center">CET Marks</th><?
						}?>
						<th style="text-align:center">Action</th><? 
						if($sel_rmkby=='' )
						{?>
							<th style="text-align:center"> <input type="button" style="width:80px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="CheckboxSelectDeselect('Approve[]')" style="padding-top:0px;padding-bottom:0px;"/></th><? 
						}?>
					</tr><?
					$CountOfGrant=0;$NotGrantedCount=0;
					while($GetResult=farray_fetch($ResGetStud)) 
					{
						extract($GetResult);
						$stu_dob=substr($BirthDate,0,10);
						$stu_dob1 = date("d-m-Y", strtotime($stu_dob));
						$admi_date = date("d-m-Y", strtotime($CfAdmiDate));	?>
						
						<tr>
							<td style="text-align:center"><?php echo $i++;?></td>
							<td><?php if(empty($FullName)){echo $CfLastName.' '. $Name .' '.$Father;}else{ echo $FullName;} ?></td>
							<td style="text-align:center"><?php if($Sex=='M'){ echo "Male";}elseif($Sex=='F'){echo "Female";}elseif($Sex=='T'){echo "TransGender";}?></td>
							<td><?php echo $stu_dob1; ?></td>
							<td><?php echo $admi_date; ?></td>
							<? if($LevelId!='8')
							{?>
								<td><?php echo $ArrQuotaName[$CfQuotaId]; ?></td><? 
							}?>
							<td><?php echo $ArrStateName[$CfState]; ?></td>
							<td><?php echo $ArrCatCode[$Caste]; ?></td>
							<td><?php echo $ArrCatCode[$CfAdmiCate]; ?></td>
							<? if($LevelId!='8')
							{?>
								<td><?php echo $ArrEntName[$CfCetType]; ?></td>
								<td align="center"><?php echo $CfCetMk; ?></td><? 
							}?>
							<td style="text-align:center">
								<a href="stud_reg_form.php?mode=view&FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id.$Querystring;?>" >View</a>
							</td>
						
							<? if($sel_rmkby=='' and $stage4=='yes')
							{?>
								<td style="text-align:center">
									<input type="checkbox" name="Approve[]" id="Approve" value="<? echo $FormNo; ?>">
								</td><? 
							}?>
							<input type="hidden" name="ArrUniqId[]" value="<? echo $uniq_id;?>">
							<input type="hidden" name="ArrFormNo[]" value="<? echo $FormNo;?>">
						</tr><?
					}
				?>
				<input type="hidden" name="faculty" value="<? echo $sel_faculty;?>">
				<input type="hidden" name="CfCgId" value="<? echo $sel_college;?>">
				<input type="hidden" name="LevelId" value="<? echo $sel_level;?>">
			</table>
			<?
		}
	}
} 
?>