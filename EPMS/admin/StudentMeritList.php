<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgCode=$_SESSION['CgCode'];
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

$CgId=$_SESSION['CgId'];
$sel_faculty=get_val("select CfFcId from Colleges where CgCode='$CgCode' limit 1","CfFcId");
$CfCgType=get_val("select CfCgType from Colleges where CgCode='$CgCode' limit 1","CfCgType");
$LevelId =get_val("select CfLevelId from ". TABLE_COURSES ." where CfCoId='$m_sel_course' limit 1","CfLevelId");
$SqlCourse="select CfCoId from cocolleges where CfCgId='$CgId' and SnNo='$sel_session'";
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
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Student Merit List (Top 5 Students)</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
	<div class="col-md-6 col-md-offset-6">
	<?	
		
		if($m_sel_session!="" and $m_sel_course!="" and $sel_branch!='' and $EmId!='' and $sel_quota!='')
		{
			$branch_name=get_val("select branch_name from ". TABLE_BRANCH ." where CfBrId='$sel_branch' and CfCoId='$m_sel_course' limit 1","branch_name");
			$sql_stud="select FormNo,Name,Father,CfLastName,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,
			CfQuotaId,CfState,CfAdmiDate, Mobile, EMail, password from " . TABLE_ICRREGN . " where CfQuotaId='$sel_quota' and CgCode='$CgCode' and CfCoId='$m_sel_course' and BatchNo='$m_sel_session' and EmId='$EmId' order by CfCetMk desc limit 5";
			$result_stud=fexecute($sql_stud);
			$count_stud=fnum_rows($result_stud);
			date_default_timezone_set('Asia/Kolkata');
			$end_time=date('d-m-Y');
			$GetIntkCap=ChkIntakeLevel($CgCode,$sel_session,$m_sel_course,$sel_branch);//anuja
			$seats=$GetIntkCap-$count_stud;
		}
	?>
	</div>
</div>

<div class="row" style="padding-bottom:0px;">
<div class='col-md-12'>
	<div class="col-md-2"><?php select_session('1','1',$size,'form-control input-sm','0','',''); ?></div>
	<div class="col-md-2 form-group sel_lvl">
        <? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level");?>
    </div>

	<div class="col-md-2"><? select_course(" and CfCoId IN ( '" . implode($CfCoIdArr, "', '") . "' ) and 	CfLevelId='$sel_level' ","1","1","","form-control input-sm","");?></div>
	<div class="col-md-2"><? select_branch("1","0","","form-control input-sm",$disabled,'','');?></div>
	<div class="col-md-2"><? select_exam("1","","","form-control input-sm",$disabled,' and EmSrNo="1"'); ?></div>
	<div class="col-md-2"><? select_quota('1','1',$size,"form-control input-sm",$disabled,$condition); ?></div>
</div>
</div>
</div>
</div>

<div id="res"></div>
<div class="col-md-12 table-responsive" style="padding:0px;">
	<div class="wrap">
		<table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
			<tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
				<th style="text-align:center">No.</th>
				<th style="padding-left:4px;">Name of the Student</th>
				<th style="text-align:center">Gender</th>
				<th style="text-align:center">Birth Date</th>
				<th style="text-align:center">Admission Date</th>
				<? if($LevelId!='8'){?>
					<th width="07%" style="padding-left:4px;">Quota</th>
				<? }?>
				<th style="padding-left:4px;">Domicile State</th>
				<th style="text-align:center">Student Category</th>
				<th style="text-align:center">Admitted Category</th>
				<? if($LevelId!='8'){?>
				<th style="text-align:center">CET Type</th>
				<th style="text-align:center">CET Marks</th>
				<? }?>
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
				$SendMessageVar=base64_encode($Mobile."|".$EMail."|".$password);
				$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate' limit 1","CatCode");
				$StuCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$Caste' limit 1","CatCode");
				$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$QuotaId' limit 1","QuotaName");
				$domicile=get_val("Select state_name from " . TABLE_STATE . " where state_id='$state_id' limit 1","state_name");
				$EntShName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType' limit 1","EntName");

				if($delete!='#')
				{
						$delete="delete_form.php?FormNo=".$FormNo."&UniqId=".$uniq_id;
				}
				?>
				<tr>
					<td style="text-align:center"><?php echo $i++;?></td>
					<td style="padding-left:4px;"><?php echo $CfLastName.' '. $Name .' '.$Father; ?></td>
					<td style="text-align:center"><?php if($gender=='M'){ echo "Male";}elseif($gender=='F'){echo "Female";}elseif($gender=='T'){echo "TransGender";}?></td>
					<td style="text-align:center"><?php echo $stu_dob1; ?></td>
					<td style="text-align:center"><?php echo $admi_date; ?></td>
					<? if($LevelId!='8'){?>
					<td style="padding-left:4px;"><?php echo $QuotaName; ?></td>
					<? }?>
					<td style="padding-left:4px;"><?php echo $domicile; ?></td>
					<td style="text-align:center"><?php echo $StuCatName; ?></td>
					<td style="text-align:center"><?php echo $AdmiCatName; ?></td>
					<? if($LevelId!='8'){?>
					<td style="text-align:center"><?php echo $EntShName; ?></td>
					<td style="text-align:center"><?php echo $CfCetMk; ?></td>
					<? }?>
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