<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
function ChkCB()
{
	var CgId=$("#sel_college").val();
	$("#CB_Delete").prop("disabled", false);
	if(CgId!="")
	{
		$("#CB_Delete").prop("disabled", true);
	}
}
function ChkSel()
{
	$("#sel_college").prop("disabled",false);
	if($("#CB_Delete").is(":checked"))
	{
		$("#sel_college").prop("disabled", true);
	}
}
</script>
<div class="modal fade" id="myModal" role="dialog">
	<div class="modal-dialog" style='left: 0px;'>
		<div class="modal-content">
			<div class="modal-header">
			  <button type="button" class="close" data-dismiss="modal">&times;</button>
			  <h4 class="modal-title" style="font-size:20; text-align:left;"><b>Map / Delete College</b></h4>
			</div>
			<div class="modal-body" style="height:170px;">
				<h4 style="margin-top:0px; text-align:left;" id="Name"></h4>
					<div class="table-responsive">
						<table width="100%" style="margin-bottom:10px;">
							<tr>
								<td style="padding-left:0px !important;">
									<? $label_name="Map To Below College"; 
										select_college("1","","","form-control input-sm",$disabled," where CfCgAffStat!='VE' and CfCgActiveStat!='0'",$label_name,'return ChkCB();','','','','1'); ?>
								</td>
							</tr>
							<tr>
								<td style="padding-left:0px !important;">
									<br>
									<input type="checkbox" value="Y" onclick="return ChkSel();" name="CB_Delete" id="CB_Delete">&nbsp;&nbsp;<strong style="color: red;">Click On Checkbox To Delete The College And All Related Records Permanentally...!</strong>
								</td>
							</tr>
						</table>
					</div>
				<input type="hidden" name="Id" id="Id" />
            </div>
			<div class="modal-footer">
				<div align="right">
					<input type="button" name="btn_reg" id="btn_reg" value="Procced" class="btn btn-primary btn-sm" onclick='ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#SaveMsg","",".body_overlay","CollegeMapping")' >
					<input type="button" name="btn_cncl" id="btn_cncl" value="Close" class="btn btn-danger btn-sm" data-dismiss="modal">
				</div>		
			</div>	
		</div>
	</div>
</div>
<script type="text/javascript">
    $(".chosen").chosen();
</script>