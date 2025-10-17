<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
    font-size:12px!important;
}
.wrap table {
    width: 800px;
}
table tr td {
    border: 1px solid #eee;
    font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
</head>
<body>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<form name="IcrFrm" id="IcrFrm" method="POST" autocomplete="off">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign / Extend Cut Off Date</strong>
           		</div>
           		<div class="panel-body" style="background-color:#EEEEEE;">
           			<div class="table-responsive">
           				<div class="col-md-12">
		           			<div class="col-md-2">
							   <label>Action</label><font style="color: red;">*</font>
							   <? sel_property("ActionTyp","select CdId,CdDesc from " . TABLE_CODES . " WHERE CdType='Fac_Type' order by CdSeq",'CdId','CdDesc',$ActionTyp,'1','0','','form-control input-sm','','ajax_combo3("IcrMrksValdSave.php","#IcrFrm","#DivFaculty","",".body_overlay","ActionTyp");')?>
		                    </div>
		                    <div class="col-md-2">
		                        <? select_session("","","","form-control input-sm",$disabled); ?>
							</div>
							<div class="col-md-2 form-group" id="DivFaculty"></div>
							<div class="col-md-2 form-group" id="DivCourseLvl"></div>
							<div class="col-md-2 form-group" id="DivCourse"></div>
							
						   <div class="col-md-2 form-group" id="DivAdmission">
							   <?
							    $SqlAdmitCate="select CatId,CatName from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatCode not in('GEN','STP','STH','MOBC') and IsActive='1'  and IsAdmCate='1'";
								?> <label>Admission</label><font style="color: red;">*</font><?
								sel_property("sel_admi_cat",$SqlAdmitCate,'CatId','CatName',$sel_admi_cat,'1','0','','form-control input-sm',$EditDisabled1,'');
							   ?>
						   </div>
						   <div class="col-md-2 form-group" id="DivPhyHAnd">
							  <? select_yesno("Physically Handicapped","sel_ph",$sel_ph,$disabled,$onclick,"","","1");
							   ?>
						   </div>
						   </div>
           			</div>
           		</div>	
			</div>
		</div>
		<div id="display">
		</div> 
	</form>
<script type="text/javascript">
$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>
</body>
</html>