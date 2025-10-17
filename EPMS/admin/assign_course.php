<?php
	ini_set("display_errors","0");
	$ShowHeader='1';
	$ShowFooter='1';
	require_once("../shared/shared_files.php");
	$hod_login=$_SESSION['hroleid'];

	if (SHOW_DIVISION=='False') 
	{?>
		<script type="text/javascript">
			$(document).ready(function(){
				$('#div_division').css('display','none');
				$('#div_dist').css('display','none');
			});
		</script><?
	}?>
	<html>
		<head>
		<link rel="stylesheet" href="../css/styles.css">
		<script src="../js/choosen.js"></script>
		<script>
			$(document).ready(function(){
			$("#myInput").on("keyup", function() {
				var value = $(this).val().toLowerCase();
				$("#myTable tr").filter(function() {
				$(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
				});
			});
			});
		</script>
		<style>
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
			.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
			.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
			.table-hover > tbody > tr:hover {
				background: #b9b0b0;
			}
		</style>
								
		<script>
		function assign_prgm()
		{
			var html_elements = ['sel_college','sel_faculty'];
			var html_captions = ['Select College','Select Faculty'];
			for (var i = 0, len = html_elements.length; i < len; i++) {
				var html=html_elements[i];
				var spj=html_captions[i];
				var avg=document.getElementsByName(html)[0].value;
				if(avg=='')
				{
					alert("Please " + spj + "...!");
					document.getElementsByName(html)[0].focus();
					return false;
				}	
			}
	
			var co_code = document.asign_cocolg.elements['approve[]'];
			var co_intake = document.asign_cocolg.elements['intake[]'];
			for(var i=0; i < co_code.length; i++)
			{
				var name=co_code[i].checked;
				if(name == true)
				{
					var intake=co_intake[i].value;
					if(intake=="")
					{
						alert("Please Enter Intake Capacity...!");
						co_intake[i].focus();
						return false;
					}
				}
			}
			//document.asign_cocolg.action="assign_course_save.php";
			return true;
		}

		function assn_prg_do_this()
		{
			var checkboxes = document.getElementsByName('approve[]');
			var textboxes = document.getElementsByName('intake[]');
			var textboxesRec = document.getElementsByName('Recongintake[]');
			var textboxesper = document.getElementsByName('Permitintake[]');
			var textboxYearOfEst = document.getElementsByName('YearOfEst[]');
			var button = document.getElementById('toggle');

			if(button.value == 'Select All'){
				button.value = 'Deselect All';
				for (var i in checkboxes){
					checkboxes[i].checked = 'FALSE';
					var a=checkboxes[i].value;
					if(a!=="" || a!=undefined)
					{
						textboxes[i].removeAttribute("disabled");
						textboxesRec[i].removeAttribute("disabled");
						textboxesper[i].removeAttribute("disabled");
						textboxYearOfEst[i].removeAttribute("disabled");
					
					}
				}
			}
			else{
				button.value = 'Select All';
				for (var i in checkboxes){
					checkboxes[i].checked = '';
					textboxes[i].value='';
					textboxesRec[i].value='';
					textboxesper[i].value='';
					textboxYearOfEst[i].value='';
					textboxes[i].setAttribute("disabled", false);
					textboxesRec[i].setAttribute("disabled", false);
					textboxesper[i].setAttribute("disabled", false);
					textboxYearOfEst[i].setAttribute("disabled", false);
					
				}
			}
		}
		function checkthis(id1, id2,id3,id4,id5)
		{
			var checkBox = document.getElementById(id1);
			
			if (checkBox.checked == true){
				$("#"+id2).prop("disabled",false);
				$("#"+id3).prop("disabled",false);
				$("#"+id4).prop("disabled",false);
				$("#"+id5).prop("disabled",false);
				//document.getElementById(id2).removeAttribute("disabled");
			}else{
				//document.getElementById(id2).value="";
				$("#"+id2).val("");
				$("#"+id3).val("");
				$("#"+id4).val("");
				$("#"+id2).prop("disabled",true);
				$("#"+id3).prop("disabled",true);
				$("#"+id4).prop("disabled",true);
				$("#"+id5).prop("disabled",true);
			}
		}

		function print_cocolg()
		{
			document.asign_cocolg.action="assign_course_print.php";
			return true;
		}
		function PrintExcel()
		{
			document.asign_cocolg.action="assign_course_xl.php";
			return true;
		}
		function ChkIntake(Did)
		{
			var TotalIntake = document.getElementById(Did);
			var Recongintake= $("#222"+Did).val();
			var Permitintake= $("#333"+Did).val();
			if(Permitintake!='' && Recongintake!=''){
				var sum = parseInt(Recongintake)+parseInt(Permitintake);
				$("#"+Did).prop("disabled",false);
			document.getElementById(Did).value = sum;
				/*if(TotalIntake > sum)
				{
					alert("Please enter valid/correct intake capacity");	
				}*/
			}
		}
	</script>
</head>
<body onload="changeHashOnLoad();">
	<form id="asign_cocolg" name="asign_cocolg" method="POST" autocomplete="off">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid" style="margin-top:-05px">
			<div class="panel panel-default"><div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assignment Of Courses To Colleges</strong>
					<div class="form-group" style="float: right;">
    				<label>Search</label>
    				<input style="height:22px;width:200px;" id="myInput" type="text" placeholder="Enter To Search...">
 			</div>
			</div>
				<div class="panel-body" style="background-color:#EEEEEE;">
					<div class="row" style="height:120px;">
						<div class="col-md-2 form-group" id="td_session">
							<? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("assign_course_save.php","#asign_cocolg","#td_faculty","",".body_overlay","session")','1'); ?>
						</div>
						<div class="col-md-4 form-group" id="td_faculty">
							<? $onclick='return ajax_combo3("assign_course_save.php","#asign_cocolg","#sel_lvl","",".body_overlay","faculty");';
							select_faculty("","","","","form-control input-sm",$disabled,'',$label,$name,$value,'1'); ?>
						</div>
						<div class="col-md-2 form-group" id="sel_lvl"><? 
		                    if(SHOW_DIVISION=='False')
							{	
								$onclick='return ajax_combo3("assign_course_save.php","#asign_cocolg","#td_college","",".body_overlay","ShowColg");';
								$Style='style="margin-top:10px;"';
							}
							else
							{
								$Style='style="margin-top:22px;"';
						        $onclick='return ajax_combo3("assign_course_save.php","#asign_cocolg","#div_division","",".body_overlay","ShowDivi");';
							}
		   					select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,'1');?>
		                </div>
						 
						<?if(SHOW_DIVISION=='True')
						{?>
							<div class="col-md-2 form-group" id="div_division">
								<?$onclick='ajax_combo3("assign_course_save.php","#asign_cocolg","#div_dist","",".body_overlay","ShowDist")';
								select_division("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"","0",'1');?>
							</div>
							<div class="col-md-2 form-group" id="div_dist">
								<?$onclick='ajax_combo3("assign_course_save.php","#asign_cocolg","#td_college","",".body_overlay","Act_Fac")';
								select_district("1",$required,$size,"form-control input-sm",$disabled,$condition,$onclick,$dependant,$name,$sel_division, $sel_state, $label,'1');?>
							</div>
						<?}?>

						<div class="col-md-4 form-group" id="td_college">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty' and CfDsId='$sel_district'","",'return ajax_combo3("assign_course_save.php","#asign_cocolg","#TdQuataTy","",".body_overlay","college")','1');?>
						</div>

						<div class="col-md-2 form-group" id="TdQuataTy">
							<?
							 if(PARAM_CONFIG_MODE!='MUHS' and PARAM_CONFIG_MODE!='MGM'){ $condition=" and CdId!='1' ";}else{ $condition="";}
							 SelectCodes($condition,'1',"form-control input-sm","QuataAssiTy",'return ajax_combo3("assign_course_save.php","#asign_cocolg","#td_courselist","",".body_overlay","QuataAssiTy")','1','Intake Type','QuotaTy',$disabled,$multicheckbox,$CustomComboVal,$size); ?>
						</div>

						<div class="col-md-1 form-group" <?echo $Style;?>>
							<input type="button" name="BtnSave" id="BtnSave" class="btn btn-primary btn-sm" onclick='ajax_combo3("assign_course_save.php","#asign_cocolg","#SaveMsg","",".body_overlay","BtnSave")' style="width:100%;" value="Save" />
						</div>
						<div class="col-md-1 form-group" <?echo $Style;?>>
							<input style="width:100%" type="submit" name="btn_print" id="btn_print" class="btn btn-info btn-sm" formtarget="_blank" value="Print" onclick="return print_cocolg();" disabled>
						</div>
						<div class="col-md-1 form-group" <?echo $Style;?>>
							<input style="width:100%" type="submit" name="excel" id="excel" class="btn btn-danger btn-sm" formtarget="_blank" value="Excel" onclick="return PrintExcel();" disabled>
						</div>
					</div>
				</div>
			</div>
			<div id="td_courselist" class="table_responsive"></div>
			<div id="SaveMsg"></div>
		</div>
	</form>
	<script type="text/javascript">
		$(".chosen").chosen();
	</script>
</body>
</html>