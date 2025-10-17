<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
<form method="post" name="DefineExamMaster" id="DefineExamMaster" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Define Examination</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
			<?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
			<div class="table-responsive">
				<div class="form-group col-md-2">
                    <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#DefExmDisplay","",".body_overlay","ShowDefExams");','1'); ?>
				</div>
				<div class="form-group col-md-2">
                    <? select_season('','',$size,"form-control input-sm",'',$condition,$onclick,'1'); ?>
				</div>
				<div class="form-group col-md-2">
                    <? select_phase('','',$size,"form-control input-sm",'',$condition,$onclick,'1'); ?>
				</div>
				<div class="form-group col-md-4">
                    <label id="">Name of Examination <span style="color:red">*</span></label>
					<input type="text" name="ExmName" id="ExmName" value="<? echo $ExmName;?>" class="form-control input-sm" maxlength='200'>
				</div>
				<div class="form-group col-md-2">
                    <label id="">Short Name of Examination</label>
					<input type="text" name="ExmShName" id="ExmShName" value="<? echo $ExmShName;?>" class="form-control input-sm" maxlength='200'>
				</div>
				<div class="form-group col-md-2">
					<? select_yesno('Examination Active','ExmStat','ExmStat',$disabled,$onclick,$ymsg,$nmsg,'1'); ?>
				</div>
				<div class="form-group col-md-2">
					<? select_yesno('Publish Examination','ExmPub','ExmPub',$disabled,$onclick,$ymsg,$nmsg,'1'); ?>
				</div>
				<div class="form-group col-md-2" id="PrvExm">
				<? //echo "select ExmId, ExmFullName from  CtDefExam order by ExmSrNo desc limit 1";
				select_exm_def($refresh,$required,$size,$m_bootstrap_css,$disabled,' order by ExmSrNo desc limit 1',$onclick,'Previous Examination','1'); 
				
				?>
				</div>
				<div class="form-group col-md-2" id="ExmType">
					<?
					$SqlExmType="select CdDesc, CdCode from codes where CdType='ExmType' order by CdSeq limit 4";
					$ResExmType=fexecute($SqlExmType);
					while($GetExmType=farray_fetch($ResExmType))
					{
						extract($GetExmType);
						?>
						<input type="checkbox" class="EXMTYPECLASS"  name="ArrExmType[]" id="<? echo $CdCode; ?>" value="<? echo $CdCode; ?>"> <? echo $CdDesc; ?></br>
						<?
					}
					?>
				</div>
				<?php if(OLD_DATA_IMPORT=='ON'){ ?>
				<div class="col-md-2 form-group" id="session_status">
					<input type="checkbox" id="BackendSession" name="BackendSession" value="1" style="margin-top:22px;"> <font color='red'><b>Old Examination Session (For old marks data import only)</b></font>
				</div>
				<?php } ?>
				<div class="col-md-1">
					<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("DefineExamMasterSave.php","#DefineExamMaster","#DefExmDisplay","",".body_overlay","SaveDefExam");'/>
				</div>
				<div class="col-md-1">
					 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
				</div>
			</div>
		</div>
	</div>
	<div id="DefExmDisplay">
	</div>
</div>
<?
$GetExamId=get_val("select ExmId from CtDefExam order by ExmSrNo desc limit 1","ExmId");
if($GetExamId=='')
{
	?><script type="text/javascript">$("#ExmId").prop("disabled",true);</script><?
}
?>
</form>
<script>
	$(".EXMTYPECLASS").on('change',function()
	{
		var Currentid=this.value;
		$('.EXMTYPECLASS').each(function() {
			var id=this.value;
			var Ischecked=$('#'+id).is(":checked");
			if(Ischecked==true && (id=='RM' || id=='C') )
			{
				$('.EXMTYPECLASS').prop('checked', false); // Unchecks it
				$('#'+Currentid).prop('checked', true); // Unchecks it
			}

});
	
	});
	
</script>
</body>
</html>