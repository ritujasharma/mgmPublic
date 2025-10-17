<?php
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$m_sel_course = $_REQUEST['sel_course'];
$sel_rmkby = $_REQUEST['sel_rmkby'];
$sel_session = $_REQUEST['sel_session'];

$Branch = $_REQUEST['Branch'];
if(!empty($Branch))
{
	$sel_branch=get_val("select CfBrId  from branch where branch_name='$Branch' and CfCoId='$m_sel_course' limit 1","CfBrId");
}
$LevelId =get_val("select CfLevelId from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CfLevelId");
if(!empty($fact_login) or !empty($scrut_login) or !empty($hod_login))
{	
	$CgId=$_REQUEST['sel_college'];
	$sqlCollege="select CfCgType,CgCode from Colleges where CgId='$CgId' limit 1";
	$ResCollege=fexecute($sqlCollege);
	while($Datacollege=farray_fetch($ResCollege))
	{	
		$CfCgType=$Datacollege['CfCgType'];$CgCode=$Datacollege['CgCode'];   
	}
	$sel_faculty=$_REQUEST['sel_faculty'];
	$SqlCourse="select CfCoId from cocolleges where SnNo='$sel_session' and CfCoId in (SELECT CfCoId FROM `Courses` where CfFcId='$sel_faculty' and CfLevelId='$sel_level')";
}
else
{
	$CgId=$_SESSION['CgId'];
	$CgCode=$_SESSION['CgCode'];
	$CfCgType=get_val("select CfCgType from Colleges where CgCode='$CgCode' limit 1","CfCgType");
	$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");//27-06-2019
	$SqlCourse="select CfCoId from cocolleges where CfCgId='$CgId' and SnNo='$sel_session'";
	
}
$ResCourse=fexecute($SqlCourse);
while($DataCourse=farray_fetch($ResCourse))
{	
	$CfCoIdArr[]=$DataCourse['CfCoId'];   
}

?>
<head>
	<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
	<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
	<script type="text/javascript">

	function save(link)
	{
		document.app_list.action=link;
		return true;
	}
	function del_conf_stud(FormNo)
	{
	    $.confirm({
	        icon: 'fa fa-trash',
	        title: 'Delete',
	        content: 'Are You Sure?',
	        type: 'red',
	        typeAnimated: true,
	        buttons: {
	            yes: function () {
	              ajax_combo3("stud_reg_formAjax.php","#app_list","#res","",".body_overlay","GenrOTP",FormNo);
	               
	            },
	            cancel: function () {
	                
	            }
	        }
	    }); 
	}
	</script>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
table tr td 
{
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td 
{
    background: #eee;
}
.inner_table 
{
    overflow-y: auto;
}

.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<body>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="row">
	<div class="col-md-6 col-md-offset-6">
	<?	
		
		if($m_sel_session!="" and $m_sel_course!="" and $sel_branch!='' and $EmId!='')
		{
			$CutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course' and CTypeId='0' and CfCgId='0' and LevelId='$LevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");

			$CutOffDate = date("d-m-Y", strtotime($CutOffDate));

			//college type level cut off date
			$ClgTypCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course'  and CTypeId='$CfCgType' and CfCgId='0' and LevelId='$LevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
			if($ClgTypCutOffDate!='')
			{
				 $CutOffDate = date("d-m-Y", strtotime($ClgTypCutOffDate));
			}

			//college level cut off date
			$ClgCutOffDate=get_val("Select CutoffDate from CtCutoffDate where SnNo='$m_sel_session' and CoId='$m_sel_course'  and CTypeId='$CfCgType' and CfCgId='$CgId' and LevelId='$LevelId'  and CutoffDate >= cast(now() as date) ORDER BY `CutOffDateType`  asc limit 1","CutoffDate");
			if($ClgCutOffDate!='')
			{
				 $CutOffDate = date("d-m-Y", strtotime($ClgCutOffDate));
			}
			$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$m_sel_course' limit 1","branch_name");
			$sql_stud="select stage4,FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,
			CfQuotaId,CfState,CfAdmiDate, Mobile, EMail, password from " . TABLE_ICRREGN . " where CgCode='$CgCode' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session' and EmId='$EmId' order by CfLastName asc";
			$result_stud=fexecute($sql_stud);
			$count_stud=fnum_rows($result_stud);
			date_default_timezone_set('Asia/Kolkata');
			$end_time=date('d-m-Y');
			;
			$GetIntkCap=ChkIntakeLevel($CgCode,$sel_session,$m_sel_course,$sel_branch);//anuja
			
			$seats=$GetIntkCap-$count_stud;
			if(strtotime($end_time)>strtotime($CutOffDate) and $CutOffDate!="" and $CutOffDate!="01-01-1970")
			{
				echo "<font color='red'>Cutoff Date is ". $CutOffDate .". Form Filling Cutoff Date Is Closed...!</font>";
				$href="#"; $btn_name="Cuttoff Date Closed"; $class="btn btn-danger btn-sm";
				$delete="#";
			}
			elseif($CutOffDate!="01-01-1970")
			{
				if($seats<1)
				{
					if(empty($GetIntkCap))
					{
						echo "<font color='red'>Assign Intake Capacity For This Course...!</font>";
					}else{
						echo "<font color='red'>Intake Capacity Full For This Course...!</font>";
					}
					
				}
				else
				{
					echo "<font color='green'>Only ".$seats." Seats Avaliable For This Course & Cutoff Date is ". $CutOffDate ."</font>";
				}
				$href="stud_reg_form.php?mode=add";
				$btn_name="Enroll New Student";
				$class="btn btn-primary btn-sm";
				if($seats<1){$href="#"; $btn_name="Intake Full"; $class="btn btn-danger btn-sm";}
			}
			elseif($CutOffDate=="01-01-1970")
			{
				echo "<font color='red'> Cutoff Date is not Assigned...! </font>";
			}
		}
	?>
	</div>
</div>

<div class="row col-md-12" style="padding-bottom:10px;">

	<div class="col-md-2"><?php select_session('1','1',$size,'form-control input-sm','0','',''); ?></div><?

	if(!empty($_SESSION['froleid']) or !empty($scrut_login) or !empty($hod_login) )
	{ ?>
		<div class="col-md-2"><? select_faculty($condition,"1","","","form-control input-sm","",'');?></div><?
	}?>
	<div class="col-md-2 sel_lvl">
		<? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level");?>
	</div>

		<?if(!empty($_SESSION['froleid']) or !empty($scrut_login) or !empty($hod_login))
	{?>
		<div class="col-md-3">
			<? select_college("1","1","","form-control input-sm","","where CfFcId='$sel_faculty' and  CgId IN (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId='$sel_level')");?>
		</div><?
	}?>

	<div class="col-md-3"><? 
		//select_course(" and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' ) and CfLevelId='$sel_level' ","1","1","","form-control input-sm","");
		select_course(" and CfCoId IN (select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$CgId' and CfLevelId='$sel_level')","1","1","","form-control input-sm","");
	?>

	</div><?


?>
	<div class="col-md-2"><? select_branch("1","0","","form-control input-sm",$disabled,'','');?></div>
	<div class="col-md-3"><? select_exam("1","","","form-control input-sm",$disabled,' and EmSrNo="1"'); ?></div>

	<div class="col-md-2" style="padding-top: 25px;">
		<? 
		if($btn_name)
		{?>
			<input type="submit" name="BtnSave"  value="<? echo $btn_name;?>" class="<? echo $class;?>" onclick="return save('<? echo $href;?>');" <? echo $disabled;?>><? 
		}?>
	</div>

	<div class="col-md-2" style="padding-top: 25px;">
		<input type="button" class="btn btn-primary btn-sm" name="BtnMsg" id="BtnMsg" value="Send Credentials" onclick='ajax_combo3("SendMessage.php","#app_list","#SendMessage","",".body_overlay","SendMessage")' >
	</div>
	<input type="hidden" name="CutOffDate" value="<? echo $CutOffDate;?>">

</div>

<div id="res"></div>
<div class="col-md-12 table-responsive" style="padding:0px;">
	<div class="wrap">
		<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th style="text-align:center">No.</th>
				<th style="padding-left:4px;">Name of the Student</th>
				<th style="text-align:left">Gender</th>
				<th style="text-align:center">Birth Date</th>
				<th style="text-align:center">Admission Date</th>
				<? if($LevelId!='8'){?>
					<th width="07%" style="padding-left:4px;">Quota</th>
				<? }?>
				<th style="padding-left:4px;">Domicile State</th>
				<th style="padding-left:4px;">Student Category</th>
				<th style="padding-left:4px;">Admitted Category</th>
				<? if($LevelId!='8'){?>
				<th style="padding-left:4px;">CET Type</th>
				<th style="padding-left:4px;">CET Marks</th>
				<? }?>
				<th style="text-align:center">Action</th>
				<th style="text-align:center">Message</th>
				<th style="text-align:center">Student Status</th>
			</tr>
			<?php
			$i=1;
			while($fetch=farray_fetch($result_stud))
			{
				$FormNo=$fetch['FormNo'];
				$uniq_id=$fetch['uniq_id'];
				$Name=$fetch['Name'];
				$Father=$fetch['Father'];
				$CfLastName=$fetch['CfLastName'];
				$gender=$fetch['Sex'];
				$uniq_id=$fetch['uniq_id'];
				$Caste=$fetch['Caste'];
				$CfAdmiCate=$fetch['CfAdmiCate'];
				$CfCetType=$fetch['CfCetType'];
				$CfCetMk=$fetch['CfCetMk'];
				$stu_dob1=$fetch['BirthDate'];
				$stu_dob=substr($stu_dob1,0,10);
				$admi_date1=$fetch['CfAdmiDate'];
				$admi_date = date("d-m-Y", strtotime($admi_date1));
				$stu_dob1 = date("d-m-Y", strtotime($stu_dob));
				$QuotaId=$fetch['CfQuotaId'];
				$state_id=$fetch['CfState'];
				$Mobile=$fetch['Mobile'];
				$EMail=$fetch['EMail'];
				$password=$fetch['password'];
				$stage4=$fetch['stage4'];
				$SendMessageVar=base64_encode($Mobile."|".$EMail."|".$password);
				$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
				$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
				$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId' limit 1","QuotaName");
				$domicile=get_val("Select StateName from " . TABLE_STATE . " where StateId='$state_id' limit 1","StateName");
				$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");

				if($delete!='#')
				{
						$delete="delete_form.php?FormNo=".$FormNo."&UniqId=".$uniq_id;
				}
				?>
				<tr>
					<td style="text-align:center"><?php echo $i++;?></td>
					<td style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
					<td style="text-align:left"><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
					<td style="text-align:center"><?php echo $stu_dob1; ?></td>
					<td style="text-align:center"><?php echo $admi_date; ?></td>
					<? if($LevelId!='8'){?>
					<td style="padding-left:4px;"><?php echo $QuotaName; ?></td>
					<? }?>
					<td style="padding-left:4px;"><?php echo $domicile; ?></td>
					<td style="padding-left:4px;"><?php echo $StuCatName; ?></td>
					<td style="padding-left:4px;"><?php echo $AdmiCatName; ?></td>
					<? if($LevelId!='8'){?>
					<td style="padding-left:4px;"><?php echo $EntShName; ?></td>
					<td style="padding-left:4px;"><?php echo $CfCetMk; ?></td>
					<? }?>
					<td style="text-align:center">
						<a href="stud_reg_form.php?page=enroll&mode=view&FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>"><i class="fa fa-eye" aria-hidden="true" style="color:black;font-size:15px;"></i></a><? echo " | "; ?>
						<a href="stu_enrollement_pdf.php?FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>&sel_lvl=<? echo $sel_level;?>" target="_blank"><i class="fa fa-print" aria-hidden="true" style="color:black;font-size:15px;"></i></a></a><? echo " | "; ?>
						<!-- <a href="<? echo $delete; ?>" onclick="return confirm('Are you sure?')"><i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a></a> -->
						
						<a href="#" onclick='del_conf_stud("<? echo $FormNo;?>")'  data-toggle="tooltip" title="Delete Record">
						<i class="fa fa-trash" aria-hidden="true" style="color:#DC143C;font-size:15px;"></i></a><? echo " | "; ?>
						<?if(!empty($fact_login) or !empty($scrut_login))
						{
							$href="EditForm.php?page=enroll&mode=FacEdit&FormNo=$FormNo&UniqId=$uniq_id";
						}
						else
						{
							$href="EditForm.php?page=enroll&mode=edit&FormNo=$FormNo&UniqId=$uniq_id";	
						}
						//if($sel_level!='2') 2,4
						$ArrFacu=array('2','3','13','12','6','5','4','11','9','10','7','8','23');
						$ArrLvl=array('2','4','3','1','10');
						if($sel_faculty=='1' or (in_array($sel_faculty,$ArrFacu) and in_array($sel_level,$ArrLvl)))
						//if($sel_faculty=='1' or ($sel_faculty=='3' and $sel_level=='2'))
						{?>
							<a  target="_BLANK" href="<? echo $href;?>"><i class="fa fa-pencil" aria-hidden="true" style="color:black;font-size:15px;"></i></a> 
						<?}
						?>
						
						
					</td>
					<td style="text-align:center;"><input type="checkbox" name="SendMeg[]" id="SendMeg_<? echo $Mobile; ?>" value="<? echo $SendMessageVar; ?>"></td>

					<td style="text-align:center;"> <? if($stage4=='yes'){ echo "Yes";}else{ echo "No";}?></td>
				</tr>
				<? } ?>
			</table>
		</div>
	</div>
</div>
<div id='SendMessage'></div>
</form>
</div>
</body>
<?php require_once ("../shared/footer.php"); ?>