<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CShid=$_REQUEST['CShid'];
$sessione=$_REQUEST['sessione'];
$sessionf=$_REQUEST['sessionf'];

if($m_mode=='edit')
{
    $sql_edit="select * from " . TABLE_SESSION . " where SnNo='$SnNo'";
	$res_edit=fexecute($sql_edit);
	$data=farray_fetch($res_edit);
    $session=$data['SnYear'];
	$sessionf=substr($session,0,4);
	$sessione=substr($session,5,4);
    $session_code=$data['SnCode'];
    $session_name=$data['SnName'];
    $SnSrNo=$data['SnSrNo'];
    $status=$data['SnStatus'];
    $SnNo=$data['SnNo'];
	$disabled=1;
}

?>

<!DOCTYPE html>
<html>
<head>
<style type="text/css">
	.errorMsg {  /* for error messages */
		color: red;
	}
	.errorMsg1 {  /* for error messages */
		color: green;
	}
</style>

<script type="text/javascript">
function session_save()
{
	var html_elements = ["sessionf","sessione","session_name","status"];
	var html_captions = ["Start Year","End Year","Session Name","Session Status"];
	for (var i = 0, len = html_elements.length; i < len; i++) {
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Enter " + spj + "...!");
			return false;
		}	
	}
	
	var start_session= html_elements[0];
	var end_session= html_elements[1];
	var ss=document.getElementsByName(start_session)[0].value;
	var es=document.getElementsByName(end_session)[0].value;
	if(parseInt(es) < parseInt(ss))
	{
		alert("End Year Must Be Greater Than Start Year");
		document.getElementById("sessionf").value="";
		document.getElementById("sessione").value="";
		return false;
	}
	
	document.sessions.action="session_save.php";
	return true;
}
</script> 
</head>
<body>
	<div class="container">
	  	<div class="panel panel-default" style="height:130px;"><div class="panel-heading"><b>Session Form</b></div>
		    <div class="panel-body">
		    	<form method="post" name="sessions" id="sessions" autocomplete="off" class="form-group">
					<div class="form-group col-md-12">
						<div class="col-md-2 form-group">
						<!--	<label>Start Year<font color="red">*</font></label>
							<input type="text" name="sessionf" class="form-control" id="sessionf" value="<?//echo $sessionf;?>" <?// if($m_mode=='edit'){ ?>disabled <? //} ?> /> -->
						<?	
							 select_year('Start Year','sessionf','sessionf','','1');
						?>
						</div>
						
						<div class="col-md-2 form-group">
					<!--		<label>End Year<font color="red">*</font></label>
							<input type="text" name="sessione" class="form-control" id="sessione" value="<?//echo $sessione;?>" <? //if($m_mode=='edit'){ ?>disabled <? //} ?> /> -->
						<?	select_year('End Year','sessione','sessione','','1');
						?>
						</div>
						
						<div class="col-md-2 form-group">
							<label for="Faculty">Session Name<font color="red">*</font></label>
							<? sel_property("session_name","select code,name from " . TABLE_NAMESPACE . " where type='sess_yr'","code","name",$session_name,"","","","form-control",$disabled);?>
						</div>

						<div class="form-group col-md-2" id="PrvSess">
						<?
							$Condition=" order by SnSrNo desc limit 1";
							$disabled="";
							if($m_mode=='edit'){
								$SnSrNo=$SnSrNo-1;
								$sel_session=GetSnNo($SnSrNo);
								$Condition="";
								$disabled="disabled";
								if($sel_session==""){$Condition=" where SnNo='0'";}
							} 
							SelPrevSess($refresh,$required,$size,$m_bootstrap_css,$disabled,$Condition,$onclick,'Previous Session');
							$disabled="";
						?>
						</div>
						
						<div class="col-md-2 form-group">
							<label for="Name">Session Status<font color="red">*</font></label>
							<? 
							if($m_mode=='edit')
							{
							sel_property("status","select code,name from " . TABLE_NAMESPACE . " where type='status_session' and work_order='2'","code","name",$status,"","","","form-control");
							} 
							else 
							{
								$sql="select code,name from " . TABLE_NAMESPACE . " where type='status_session' and work_order='1'";	
								sel_property("status",$sql,"code","name",$status,"","","","form-control");	
							}
													
							?>
						</div>

						
						
						<div class="col-md-2" style="margin-top:25px;">
							<button type="submit" name="btn_save" id="btn_save" onclick="return session_save()" class="btn btn-primary"> Save</button>
							<input type="button" name="btn_cancel" value="Cancel" onclick="window.location.href='list_session.php'" class="btn btn-danger" />

						</div>
					</div>
					<input type="hidden" name="mode" value="<?echo $m_mode; ?>">
					<input type="hidden" name="SnNo" value="<? echo $SnNo; ?>">
				</form>
			</div>
		</div>
	</div>
<? require_once("../shared/footer.php");?>
</body>
</html>