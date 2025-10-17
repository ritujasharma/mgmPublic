<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$TblArray[]='SpecializationMaster';
?>
<style>
table tr tr {
	background-color:#d8d6d4;
}
table thead tr th
{
    text-align: center;
}
table tr th {
	font-size:1px;
	padding:3px !important;
	padding-left:05px !important;
}
table tbody td {
	font-size:12px;
	padding:2px !important;
	padding-left:05px !important;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
    <form name="SpecializationMaster" id="SpecializationMaster" method="post" autocomplete="off">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Specialization Master</strong>
				</div>
				<div class="panel-body" style="background-color:#eeeeee; font-size:14px !important;">
					<div class="row">
						<div class="col-md-2">
							<? select_faculty($condition,"1","","","form-control input-sm","",'ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#td_course","",".body_overlay","ShowCourse")',$label,$name,$value,'1',$IsLabel,$multicheckbox,$AllFaculty);?>
						</div>
						<div class="col-md-3" id="td_course">
							<? select_course("","1","","","form-control input-sm","",'ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#td_branch","",".body_overlay","ShowBranch")',$label,$name,$value,'1',$IsAcad,$IsExam,$IsBoth,$IsLevel,$AllId,$AllLabel,$NoDept,$IsLabel,$selectAllActive,$multicheckbox); 
							?>
						</div>
						<div class="col-md-2" id="td_branch">
							<? select_branch("1","","","form-control input-sm","","",'ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#ShowSpecializationTbl","",".body_overlay","ShowTbl")',$label,'1',$IsLabel,$name); ?>
						</div>
                        <div class="form-group col-md-2">
					        <label>Specialization Code <span style="color:red">*</span></label>
					        <input type="text" name="SpecCode" id="SpecCode" class="form-control input-sm">
				        </div>
                        <div class="form-group col-md-3">
					        <label>Specialization Name <span style="color:red">*</span></label>
					        <input type="text" name="SpecName" id="SpecName" class="form-control input-sm">
				        </div>
                        <div class="col-md-1">
							<div style="margin-top:17px;">
								<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:5px; width:100%;" onclick='return ajax_combo3("SpecializationMasterSave.php","#SpecializationMaster","#MsgDiv","",".body_overlay","SaveSpecialization");'/>
							</div>
				        </div>
				        <div class="col-md-1">
							<div style="margin-top:17px;">
								<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:5px; width:100%;" /></a>
							</div>
				        </div>
					</div>
				</div>
			</div>
		</div>
		<div class="container-fluid" id="ShowSpecializationTbl">
		</div>
		<div class="table-responsive" id="MsgDiv">
		</div>
        <?php $InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database); ?>
        <input type='hidden' id='SpecId' name='SpecId'>
	</form>
</body>
</html>