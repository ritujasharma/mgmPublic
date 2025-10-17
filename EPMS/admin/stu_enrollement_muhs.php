<?php
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

//echo "SELECT FormNo,DocId,count(DocId),FileName FROM `doc_upload` where FormNo !=0 group by FormNo,DocId having count(DocId) > 1 ORDER BY `doc_upload`.`FormNo` desc limit 50 ";

$SqlDocUpload="SELECT FormNo FROM `doc_upload` where FormNo !=0 group by FormNo,DocId having count(DocId) > 1 ORDER BY `doc_upload`.`FormNo` desc limit 4000";
$ResSqlDocUpload=fexecute($SqlDocUpload);
unset($ArrFormNo);
while($DataResDocUpload=farray_fetch($ResSqlDocUpload))
{
	extract($DataResDocUpload);
	$ArrFormNo[]=$FormNo;
}
$ArrFormNo=array_unique($ArrFormNo);

$SqlDocForm= "SELECT * FROM `doc_upload` where FormNo IN ('" . implode($ArrFormNo, "', '") . "')  ORDER BY `doc_upload`.`id` DESC";
$ResDocForm=fexecute($SqlDocForm);
$DocumentArray=array();
$DeleteArray=array();
while($FormData=farray_fetch($ResDocForm))
{
	extract($FormData);
	$Key=$FormNo.'_'.$DocId;
	if(!empty($FileName))
	{
		if (array_key_exists($Key,$DocumentArray))
		{
			$DeleteArray[$Key]=$id;
			$Insert="INSERT INTO `Dupli_doc_upload`(`id`, `FormNo`, `RgNo`, `uniq_id`, `FileName`, `DocId`, `DocName`, `LastUpload`, `Remark`, `RmkStatus`, `RmkBy`) VALUES ('$id','$FormNo','$RgNo','$uniq_id','$FileName','$DocId','$DocName','$LastUpload','$Remark','$RmkStatus','$RmkBy')";
			$ResInsert=fexecute($Insert);
			$Delete="delete from doc_upload where id='$id' limit 1";
			$ResDelete=fexecute($Delete);
		}
		else
		{
			$DocumentArray[$Key]=$id;
		}
	}
	else
	{
		$SqlSelect=get_val("select a.id as Ids FROM doc_upload a inner join doc_upload b where a.FormNo=b.FormNo and a.uniq_id=b.uniq_id and a.DocId=b.DocId and a.FormNo='$FormNo' and a.FileName='' and a.uniq_id='$uniq_id' and a.id!=b.id and a.DocId='$DocId' limit 1","Ids");
        if(!empty($SqlSelect))
        {
            $SqlDelete="delete FROM doc_upload where id='$SqlSelect' limit 1";
            $ResDelete=fexecute($SqlDelete);
        }
	}
}
// echo "<br>DeleteArray"; print_r($DeleteArray);
// echo "<br>DocumentArray"; print_r($DocumentArray);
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
	              ajax_combo3("stud_reg_formAjax.php","#app_list","#res","",".body_overlay","DelRegForm",FormNo);
	               
	            },
	            cancel: function () {
	                
	            }
	        }
	    }); 
	}
	// ajax_combo3("stud_reg_formAjax.php","#app_list","#res","",".body_overlay","GenrOTP",FormNo); while send otp use this ajax call 15-11-21 - Yogeeraj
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
.body_overlay1 {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 500%;display: none;}
.body_overlay1 div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<body>
	<form method="post" name="app_list" id="app_list" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="body_overlay1"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<strong>Student Enrollment</strong>
					<span style="padding-left:950px;"> <a href="../Notification/AnnexureC.pdf" style="color: blue;" target="_BLANK"> <b> Download Annexure - C </b></a></span>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="col-md-2 form-group"><?php 
						if(empty($_SESSION['CgId']))
						{
							$SessionOnclick='ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#FacultyDiv","",".body_overlay","faculty")';
						}
						else
						{
							$SessionOnclick='ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#LvlDiv","",".body_overlay","CourseLevl")';
						}
						select_session('1','1',$size,'form-control input-sm','0','',$SessionOnclick,'1'); ?>
					</div><?
					if(!empty($_SESSION['froleid']) or !empty($scrut_login) or !empty($hod_login) or $_SESSION['UsrRoleId']=='R99' )
					{ ?>
						<div class="col-md-2 form-group" id="FacultyDiv"><? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#LvlDiv","",".body_overlay","CourseLevl");',$label,$name,$value,'1');?></div><?
					}?>
					<div class="col-md-2 sel_lvl form-group" id="LvlDiv">
						<? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("stu_enrollement_muhsSave.php","#app_list",'.$CoLvlSpclId.',"",".body_overlay",'.$CoLvlSpclValue.');','1',$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql);?>
					</div>
					<?if(!empty($_SESSION['froleid']) or !empty($scrut_login) or !empty($hod_login) or $_SESSION['UsrRoleId']=='R99')
					{?>
						<div class="col-md-3 form-group" id="ClgDiv">
							<? select_college("1","1","","form-control input-sm","","where CfFcId='$sel_faculty' and  CgId IN (select distinct CfCgId from cocolleges where SnNo='$sel_session' and CfLevelId='$sel_level' and EntryStat='1')",$label,'ajax_combo3("stu_enrollement_muhsSave.php","#app_list",'.$CoLvlSpclId.',"",".body_overlay",'.$CoLvlSpclValue.');','1',$AllId,$AllLabel,$IncludeCgCode,$name,$IsLabel,$NonAff_CgId);
							?>
						</div><?
					}?>

					<div class="col-md-3 form-group" id="CourseDiv"><? 
						select_course(" and CfCoId IN (select CfCoId from cocolleges where SnNo='$sel_session' and CfCgId='$sel_college' and CfLevelId='$sel_level' and EntryStat='1')","1","1","","form-control input-sm","",$onclick,$label,$name,$value,'1');?>
					</div>
					<div class="col-md-2 form-group" id="BranchDiv"><? 
						select_branch("1","0","","form-control input-sm",$disabled,'','',$label,'1');?>
					</div>
					<div class="col-md-3 form-group" id="ExamDiv"><? select_exam("1","","","form-control input-sm",$disabled,' and EmSrNo="1"',$onclick,$label,$value,$IsLabel,'1'); ?></div>

					<div class="col-md-2 form-group" style="padding-top: 25px;">
						<input type="submit" name="BtnSave"  id="BtnSave" value="<? echo $btn_name;?>" class="<? echo $class;?>" onclick="return save('<? echo $href;?>');" <? echo $disabled;?> style="display:none;">
					</div>
					<div class="col-md-2 form-group" style="padding-top: 25px;">
						<input type="button" class="btn btn-primary btn-sm" name="BtnMsg" id="BtnMsg" value="Send Credentials" onclick='ajax_combo3("SendMessage.php","#app_list","#SendMessage","",".body_overlay","SendMessage")' >
					</div>
					<div class="col-md-1 form-group" style="padding-top: 25px;">
						<input type="button" class="btn btn-danger btn-sm" value="Back" onclick="window.location.href='univ_home.php'" >
					</div>
					<input type="hidden" name="CutOffDate"  id="CutOffDate" value="<? echo $CutOffDate;?>">
					<div id="res"></div>
					

					</div>
					
				</div>
				
			</div>
			<div class="col-md-12 table-responsive" style="padding:0px;"><div class="wrap"  id="EnrollList"></div></div>
		<div id='SendMessage'></div>
		</div>
		<? 
		if(!empty($_REQUEST['XXC']))
		{
			$BranchId=$_REQUEST['XXB'];
			?>
			<script>
				$(".body_overlay1").show();	
				$('#sel_session').val('<? echo $_REQUEST['XXS'];?>');
					
					$('#sel_level').val('<? echo $_REQUEST['XXL'];?>');
					ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#ClgDiv","",".body_overlay","College");
					$('#sel_college').val('<? echo $_REQUEST['sel_college'];?>');
				setTimeout(function(){
					ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#CourseDiv","",".body_overlay","Course");
				}, 5000);
				
				
				
				setTimeout(function(){  
					$('#sel_course').val('<? echo $_REQUEST['XXC'];?>');
					ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#BranchDiv","",".body_overlay","Branch");
				}, 7000);
				
				setTimeout(function(){  
					$('#sel_branch').val('<? echo $BranchId;?>');
					ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#ExamDiv","",".body_overlay","Exam");
				}, 8000);
				setTimeout(function(){  
					$('#EmId').val('<? echo $_REQUEST['XXE'];?>');
					ajax_combo3("stu_enrollement_muhsSave.php","#app_list","#EnrollList","",".body_overlay","ShowEnrollList");
					$(".body_overlay1").hide();
				}, 9000);
			</script><?
		}?>
	</form>
</body><br></br>
<?php require_once ("../shared/footer.php"); ?>