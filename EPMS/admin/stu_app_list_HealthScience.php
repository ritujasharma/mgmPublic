<?php

if($_SESSION['CgCode'])
{
	$CgCode=$_SESSION['CgCode'];
	$sel_college=$_SESSION['CgId'];
}
else
{
	$sel_college=$_REQUEST['sel_college'];
}

$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$sel_faculty=$_REQUEST['sel_faculty'];
$m_sel_course = $_REQUEST['sel_course'];
$sel_rmkby = $_REQUEST['sel_rmkby']; 
$LevelId =get_val("select CfLevelId from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CfLevelId");

?>
<head>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
</style>
<script src="../js/JsFunctions.js"></script>
<script type="text/javascript">
	function Bulkapprov_profile()
	{
		document.app_list.action="upload_doc.php";return true;
	}
</script>
<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Unapproved Student List</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
	<div class="col-md-2"><?php select_session('1','1',"",'form-control input-sm','0','',''); ?></div>
	<?if(!$_SESSION['CgCode'])
	{?>
		<div class="col-md-2"><?php select_faculty("","1","1","","form-control input-sm",""); ?></div><? 
	}
	else
	{ 
		$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
		$SqlCourse="select CfCoId from cocolleges where CCgCode='$CgCode'";
		$ResCourse=fexecute($SqlCourse);
		while($DataCourse=farray_fetch($ResCourse))
		{
			$CfCoIdArr[]=$DataCourse['CfCoId'];
		}
		$cond="and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' )";
	}?>

	<div class="col-md-2"><?php select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level");?></div>
	<? if(!empty($sel_level)){ $cond=$cond . " and CfLevelId='$sel_level' "; }?>
	<div class="col-md-3">
		<?php select_course(" $cond","1","1","","form-control input-sm","",$onclick,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses");?>
	</div><? 

	$m_sel_course=explode('|', $sel_course);
	$condiCourse=" CfCoId IN ( '" . implode($m_sel_course, "', '") . "' )";
	if($CgCode=="")
	{
		$CgCode=get_val("select CgCode from colleges where CgId ='$sel_college' limit 1","CgCode");
		//$sql_cocolleges="select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId='$m_sel_course'";
		$sql_cocolleges="select CfCgId from ". TABLE_COCOLLEGES ." where $condiCourse";
		$res_cocolleges=fexecute($sql_cocolleges);
		unset($Arr_CfCgId);
		while($data_cocolleges=farray_fetch($res_cocolleges))
		{
			$Arr_CfCgId[]=$data_cocolleges['CfCgId'];
		}?>
		<div class="col-md-3">
			<?php 
			select_college("1","1","","form-control input-sm","","where CgId IN ( '" . implode($Arr_CfCgId, "', '") . "' )");
			$college_code=get_val("select CgCode from ". TABLE_COLLEGE ." where CgId='$sel_college' limit 1","CgCode");
			?>
		</div><?	
	}?>

	<div class="col-md-2"><label>Remark By</label><?php sel_property("sel_rmkby","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='RB' order by CdSeq",'CdCode','CdDesc',$sel_rmkby,'1','0','','form-control input-sm')?></div>
	<? 
	if($_REQUEST['sel_session']!='' && $_REQUEST['sel_course']!='' or $_REQUEST['sel_rmkby']='')
	{
		?>
		<div class="col-md-1"> 
			<a href="stu_app_list_pdf.php?sel_session=<?echo $m_sel_session;?>&sel_faculty=<?echo $sel_faculty; ?>&sel_course=<?echo $sel_course; ?>&sel_rmkby=<?echo $sel_rmkby; ?>&sel_college=<? echo $sel_college; ?>&sel_level=<? echo $sel_level;?>" target="_blank"><i class="fa fa-file-pdf-o" style="color:red;font-size: 25px; margin-top: 28px;"></i></a>
		</div>
		<? if(empty($_REQUEST['sel_rmkby'])){
			?>
		<div class="col-md-2" style="padding-top: 25px;"> 
			<input class="btn btn-primary btn-sm" type="submit" name="approv_prof" id="approv_prof" value="Bulk Approve Profile" onclick="return Bulkapprov_profile();">
		</div><? }?>
		<div id="res1"></div>
		<?
	}

	if(count($m_sel_course)=='1')
	{
		//18-05-2019
		$sql_stud="select Branch from " . TABLE_ICRREGN . " where CgId='$sel_college' and $condiCourse and BatchNo='$m_sel_session'";
		$result_stud=fexecute($sql_stud);
		$count_stud=fnum_rows($result_stud);
		unset($ArrBr);
		unset($GetIntkCap);
		$SqlBr="select distinct CfBrId from branch where $condiCourse and CfCoId!=''";
		$ResBr=fexecute($SqlBr);
		while($fetch=farray_fetch($ResBr)){$CfBrId=$fetch['CfBrId'];}

		foreach ($m_sel_course as $key => $valu_sel_course) 
		{
			$GetIntkCap[]=ChkIntakeLevel($CgCode,$m_sel_session,$valu_sel_course,$CfBrId);//anuja
		}

		$SumIntake=array_sum($GetIntkCap);
		$seats=$SumIntake-$count_stud;

		?>
		<div class="col-md-6" style="padding-top: 25px;float: right"> 
			<?echo "<center><font color='green' > Total Seats=". $SumIntake ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Admitted Seats= ". $count_stud ."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;    Vacant Seats= ".$seats."</font></center>";?>
		</div>	<? 
	}?>
</div>
</div>
</div>
	

<div class="container-fluid" >
	<div class="wrap table-responsive">
		<table class="table mytable table-hover table-bordered table-respnsive" >
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th style="text-align:center">Sr. No.</th>
				<th >Subject</th>
				<th style="padding-left:4px;">Name of the Student</th>
				<th style="text-align:center">Gender</th>
				<th style="padding-left:4px;">Birth Date</th>
				<th style="padding-left:4px;">Admission Date</th>
				<? if($LevelId!='8'){?>
				<th style="padding-left:4px;">Quota</th>
				<?}?>
				<th style="padding-left:4px;">Domicile State</th>
				<th style="padding-left:4px;">Student Category</th>
				<th style="padding-left:4px;">Admitted Category</th>
				<? if($LevelId!='8'){?>
				<th style="padding-left:4px;">CET Type</th>
				<th style="padding-left:4px;">CET Marks</th>
				<?}?>
				<th style="text-align:center">Action</th>
				<? if($sel_rmkby=='' ){?>
				<th style="text-align:center"> <input type="button" style="width:80px;" id="toggle" value="Select All" class="btn btn-primary btn-xs" onClick="CheckboxSelectDeselect('Approve[]')" style="padding-top:0px;padding-bottom:0px;"/></th><? }?>
			</tr>
		
			<?php
				if($sel_rmkby=='' and $_SESSION['CgCode']){ $QueryCond="(CfApprovStat='N' or CfApprovStat='')";}
				elseif($sel_rmkby=='C' and $_SESSION['CgCode']){$QueryCond="(CfApprovStat='CR' or CfApprovStat='VCR')";}
				elseif($fact_login=='R2' and $sel_rmkby==''){$QueryCond=" CfApprovStat='C'";}
				elseif($fact_login=='R2' and $sel_rmkby=='F'){$QueryCond="(CfApprovStat='FR' or CfApprovStat='VFR')";}
				elseif($scrut_login=='R3' and $sel_rmkby==''){$QueryCond=" CfApprovStat='F'";}
				elseif($scrut_login=='R3' and $sel_rmkby=='S'){$QueryCond="(CfApprovStat='SR' or CfApprovStat='VSR')";}
				elseif($hod_login=='R4' and $sel_rmkby==''){$QueryCond=" CfApprovStat='S'";}
				elseif($hod_login=='R4' and $sel_rmkby=='H'){$QueryCond="(CfApprovStat='HR' or CfApprovStat='VHR')";}
				elseif($sel_rmkby!=''){$QueryCond=" (CfApprovStat='".$sel_rmkby."R' or CfApprovStat='V".$sel_rmkby."R')";}
				if($sel_rmkby=='CF')
				{ 
					$QueryCond="CfCoId!=''";
				}
				
				if($sel_rmkby=='CF')
				{ 
					//$QuertCouCondi=" and ". $condiCourse . " and stage4='' ";
					$QuertCouCondi=" and ". $condiCourse;
				}
				else
				{
					$QuertCouCondi=" and ". $condiCourse . " and stage4='yes' ";
				}
				
				$sql="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date, CfAdmiDate,CfQuotaId,CfState,Branch,CfCoId,stage4,FullName from " . TABLE_ICRREGN . " where BatchNo='$m_sel_session' and RgNo='' $QuertCouCondi and CgId='$sel_college'  and $QueryCond";
				$result=fexecute($sql);
				$i=1;
				while($fetch=farray_fetch($result))
				{
					$FormNo=$fetch['FormNo'];
					$Name=$fetch['Name'];
					$stage4=$fetch['stage4'];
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
					$QuotaId=$fetch['CfQuotaId'];
					$Branch=$fetch['Branch'];
					$CfCoId=$fetch['CfCoId'];
					$FullName=$fetch['FullName'];
					$CourseName=get_val("SELECT CoName FROM `Courses` where CfCoId='$CfCoId' limit 1","CoName");
					
					$admi_date = date("d-m-Y", strtotime($admi_date1));
					$stu_dob1 = date("d-m-Y", strtotime($stu_dob1));
					$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId'  limit 1","QuotaName");
					$state_id=$fetch['CfState']; 
					$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id'  limit 1","state_name"); 
					$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
					$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
					$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");?>
					<tr>
						<td style="text-align:center"><?php echo $i++;?></td>
						<td style="padding-left:4px;"><?php echo $CourseName ; ?></td>
						<td style="padding-left:4px;"><?php if(empty($FullName)){echo $CfLastName.' '. $Name .' '.$Father;}else{ echo $FullName;} ?></td>
						<td style="text-align:center"><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
						<td style="padding-left:4px;"><?php echo $stu_dob1; ?></td>
						<td style="padding-left:4px;"><?php echo $admi_date; ?></td>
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

						<td style="text-align:center"><a href="stud_reg_form.php?mode=view&FormNo=<? echo $FormNo; ?>&UniqId=<? echo $uniq_id;?>" >View</a></td>
						
						<? if($sel_rmkby=='' and $stage4=='yes'){?>
							<td style="text-align:center">
								<input type="checkbox" name="Approve[]" id="Approve" value="<? echo $FormNo; ?>">
							</td>
						<? }?>
							<input type="hidden" name="ArrUniqId[]" value="<? echo $uniq_id;?>">
							<input type="hidden" name="ArrFormNo[]" value="<? echo $FormNo;?>">
						
					</tr>
				<? } ?>
				<input type="hidden" name="faculty" value="<? echo $sel_faculty;?>">
				<input type="hidden" name="CfCgId" value="<? echo $sel_college;?>">
				<input type="hidden" name="LevelId" value="<? echo $sel_level;?>">
			</table>
		</div>
	</div>	
</div>
</form>
</div>