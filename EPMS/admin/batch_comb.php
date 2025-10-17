<?php
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
 
$batch_size=$_REQUEST['batch_size'];
$create_batch=$_REQUEST['create_batch'];
$mode=$_REQUEST['mode'];

?>

<!DOCTYPE html>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width: 600px;
}
table tr td {
    border: 1px solid #eee;
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 320px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
function cr_btch() 
{
	
	var html_elements = ['sel_session','ExmId','sel_sup_fact','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','sel_center','batch_size'];
	var html_captions = ['Academic Year','Name Of Examination','Super Faculty','Faculty','Course','Branch','Exam','Subject','Center','Batch Size'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Select " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}
		
	
}

function save() 
{
	
	var html_elements = ['sel_session','ExmId','sel_sup_fact','sel_faculty','sel_course','sel_branch','EmId','sel_pracsubject','batch_size'];
	var html_captions = ['Academic Year','Name Of Examination','Super Faculty','Faculty','Course','Branch','Exam','Subject','Batch Size'];
	for (var i = 0, len = html_elements.length; i < len; i++)
	{
		var html=html_elements[i];
		var spj=html_captions[i];
		var avg=document.getElementsByName(html)[0].value;
		if(avg=='')
		{
			alert("Please Select " + spj + "...!");
			document.getElementById(html).focus();
			return false;
		}	
	}
	document.batch_master.action="batch_comb_save.php?mode=add";
	return true; 
	
}
function update() 
{
	document.batch_master.action="batch_comb_save.php?mode=edit";
	return true; 
	
}
function ChkTime(StartTime, EndTime)
{
    var St = StartTime.value;
    var Et = EndTime.value;
    if(St!="")
    {
        var StartTime2 = moment(St, 'HH:mm a');
    }
    if(Et!="")
    {
        var EndTime2 = moment(Et, 'HH:mm a');
    }
    
    if(!StartTime2.isBefore(EndTime2) && St!="" && Et!="")
    {
		StartTime.value="";
        EndTime.value="";
        StartTime.focus();
        $.alert({
			icon: 'fa fa-warning',
			title: 'Warning',
			content: 'Start Time Must Be Less Than End Time...!',
			type: 'red',
			typeAnimated: true,
			buttons: {
				close: function () {
				}
			}
		});
		return false;
    }
}
</script>
</head>
<body>
<form name="batch_master" id="batch_master" method="POST" autocomplete="off">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Create Batch Master</strong></div>
		<div class="panel-body" style="background-color:#EEEEEE;">
			
			<div class="row">
				<div class="col-md-12 form-group"> 
				
						<div class="col-md-3">	
							<?
								select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("batch_comb_save.php","#batch_master","#td_exam","",".body_overlay","Td_Exam")','1'); 
							?>
						</div>
						
						<div class="col-md-3" id="td_exam">	
							<? select_exm_def("1",0,"","form-control input-sm",$disabled,"where ExmStat='1' and SnNo='$sel_session'",$onclick,'','1'); ?>
						</div>
						
						
						<div class="col-md-3">	
							<? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("batch_comb_save.php","#batch_master","#td_course","",".body_overlay","Td_Course")',"","FacId","FacId","1"); ?>
						</div>
						
						<div class="col-md-3" id="td_course">	
							<? $condition="where CfFcId='$FacId'";
							    select_course($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("batch_comb_save.php","#batch_master","#td_branch","",".body_overlay","Td_Branch");','','','','1','','','','','','','','1');
							    $condition="";?>
						</div>
				</div>
				
				<div class="col-md-12 form-group"> 
				
					<div class="col-md-2" id="td_branch">	
						<? select_branch("1","","","form-control input-sm",$disabled,"",'ajax_combo3("batch_comb_save.php","#batch_master","#DivExam","",".body_overlay","Exam");','','1');?>
					</div>
					
					<div class="col-md-3" id="DivExam">	
						<? select_exam("1","","","form-control input-sm",$disabled," and EmId in (select EmId from Exams where CfCoId='$sel_course' and CfBrId='$sel_branch' and EntryStat='1')",'ajax_combo3("batch_comb_save.php","#batch_master","#Td_Subject","",".body_overlay","Subject");',"","","","1"); ?>
					</div>
					
					<div class="col-md-3" id="Td_Subject">	
						<? select_practicalsubject("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("batch_comb_save.php","#batch_master","#Td_Center","",".body_overlay","Center");','');
						?>
					</div>	
					<div class="col-md-4 form-group" id="Td_Center">
						<? 
						if (PRAM_CONFIG_MODE=='MGM') 
						{
							$FacCond="CfFcId='$sel_faculty' and";
						}
						select_center("1",$required,$size,"form-control input-sm",$disabled,"  where $FacCond CgId IN(SELECT CgId from ". TABLE_ASSIGN_COLLEGE ." where FcId='$sel_faculty' and CoId='$m_sel_course'and BrId='$sel_branch' and EmId='$EmId' and Sub_id like '%|$sel_subject|%' and Centre_type='PR' and ExmId='$ExmId' and EntryStat='1')",'ajax_combo3("batch_comb_save.php","#batch_master","#Td_College","",".body_overlay","CollegeList");','1');
						?>
					</div>		
						
				</div>

			<div class="col-md-12 form-group">	 
				<div class="col-md-3">	
					<label>Batch Size <span style="color:red">*</label>				
					<input type="text" name="batch_size" maxlength="3" id="batch_size" class="form-control input-sm" value="<? echo $batch_size; ?>" onkeypress="javascript:return isNumber(event)">
				</div>	
			   
				<div class="col-md-3">	
					<div style="margin-top:21px;">
                      <button type="button" name="create_batch" onclick='return ajax_combo3("batch_comb_save.php","#batch_master","#Msg","",".body_overlay","CreateBatch");'  class="btn btn-primary btn-sm"  value="CB" id="create_batch">Create Batch</button>
					  <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
					</div>
				</div>
			</div>
	</div>
    </div></div></div>

<div id="Msg">
	
</div>
<div id="ShowList">
	
</div>
<br><br><br><br>	
<br>
</form>
<link rel="stylesheet" href="../css/jquery.timepicker.min.css">
<script src="../js/jquery.timepicker.min.js"></script>
<script src="https://cdn.jsdelivr.net/momentjs/2.13.0/moment.min.js"></script>
<script type="text/javascript">

 function isNumber(evt) {   
    var iKeyCode = (evt.which) ? evt.which : evt.keyCode
    if (iKeyCode != 46 && iKeyCode > 31 && (iKeyCode < 48 || iKeyCode > 57)){
                    alert("Please enter numbers only");
        return false;
                    }
            return true;
        }  

</script>
<footer id="main">
<?include("../shared/footer.php");?>	
</footer>
</body>
</html>