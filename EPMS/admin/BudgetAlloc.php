<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>

<!DOCTYPE html>
<html>
<head>
	<link rel="stylesheet" href="../css/styles.css">
	<script src="../js/choosen.js"></script>
	<style type="text/css">
    table thead tr {
        background-color:#d8d6d4;
    }
    table thead th {
        font-size:12px;
        padding:3px !important;
        padding-left:05px !important;
    }
    table tbody td {
        font-size:12px;
        padding:2px !important;
        padding-left:05px !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script type="text/javascript">
	$(function()
	{
		$('#amount').hide();
		$('#NonExmDays').hide();
		$('#DayWiseRate').hide();
		$('#StuCount').hide();

	   	$("#sel_session").change(function()
	   	{
	        $("#RenumTyp").val('');
	        $("#sel_role").val('');
	        $("#AuthCriteria").val('');
	        $("#ExmPerTyp").val('');
	        $("#ExmRates").val('');
	        $("#ExtraDays").val('');
	        $("#NonExmRates").val('');
    	});

    	$("#RenumTyp").change(function()
	   	{
	        $("#sel_role").val('');
	        $("#AuthCriteria").val('');
	        $("#ExmPerTyp").val('');
	        $("#ExmRates").val('');
	        $("#ExtraDays").val('');
	        $("#NonExmRates").val('');
    	});

    	$("#sel_role").change(function()
	   	{
	        $("#AuthCriteria").val('');
	        $("#ExmPerTyp").val('');
	        $("#ExmRates").val('');
	        $("#ExtraDays").val('');
	        $("#NonExmRates").val('');
    	});

    	$("#AuthCriteria").change(function()
	   	{
	        $("#ExmPerTyp").val('');
	        $("#ExmRates").val('');
	        $("#ExtraDays").val('');
	        $("#NonExmRates").val('');
    	});

    	$("#ExmPerTyp").change(function()
	   	{
	        $("#ExmRates").val('');
	        $("#ExtraDays").val('');
	        $("#NonExmRates").val('');
    	});
	});
</script>
</head>
<body>
	<form method="post" name="BudgAlloc" id="BudgAlloc" autocomplete="off" class="form-group">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Budget Allocation / Remuneration Master</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="form-group col-md-2">
						<? select_session("","","","","form-control input-sm",$disabled); ?>
						</div>

						<div class="form-group col-md-2">
						<? SelectCodes($condition,$refresh,"form-control input-sm","RenumTyp",$onclick,$compl,"Remuneration For","BUDG",$disabled); ?>
						</div>

						<div class="form-group col-md-2">
							<? select_role('1',$required,$size,"form-control input-sm",$disabled,"where role_type ='EXSQUAD'","Designation/Account",'ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#ResBudgAlloc","",".body_overlay","ShowTbl")'); ?>
						</div>

						<div class="form-group col-md-2">
							<? SelectCodes($condition,$refresh," form-control input-sm","AuthCriteria",$onclick,$compl,"Authorization Criteria","AUTHOCRT",$disabled,''); ?>
						</div>
						<div class="form-group col-md-2">
							<? 
							//$ExamPeriodsCall='ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#DivSession","",".body_overlay","ShowSession")';
							$ExamPeriodsCall='ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#amount","",".body_overlay","ShowAmou");';

							SelectCodes($condition,"1","form-control input-sm","ExmPerTyp",$ExamPeriodsCall,$compl,"Examination Period Type","EXMPERIODS",$disabled); ?>
						</div>

					 <!-- <div class="form-group col-md-2" id="DivSession">
						<? SelectCodes($condition,$refresh,"multiselect-ui form-control input-sm","SessionTyp",$onclick,$compl,"Session For","SESSIONTYP",$disabled,'1');?>
						</div> -->
						
						 <div class="form-group col-md-2" id="amount">g</div>

						<div class="form-group col-md-2" id="DayWiseRate"></div>

						<div class="form-group col-md-2" id="NonExmDays"></div>

						<div class="form-group col-md-2" id="StuCount">ghgh</div>

                   		<div class="form-group col-md-1" style="padding-top: 25px;">
                   			<input type="button" class="btn btn-primary btn-sm" name="BtnMsg" id="BtnMsg" value="Save" onclick='ajax_combo3("BudgetAllocSave.php","#BudgAlloc","#ResBudgAlloc","",".body_overlay","BudgAllocSave")' style=" width:100%;">
                     		
                    	</div>
                    	<div class="form-group col-md-1" style="padding-top: 25px;">
                     		<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style=" width:100%;" /></a>
                    	</div>
					</div>
				</div>
			</div>
			<div id="ResBudgAlloc" class="ResBudgAlloc">

			</div>
			<div id="SaveMsg">
				
			</div>
			<input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
		</div>
	</form>
	<script type="text/javascript">
    	$(".chosen").chosen();
	</script>
</body>
</html>
<script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>