<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
extract($_POST);
?>
<html>
<head>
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
</style><script src="../js/choosen.js"></script><link rel="stylesheet" href="../css/styles.css">
</head>
<body>
<form method="post" name="FeeManager" id="FeeManager" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" ><strong>Fees Manager</strong>
</div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
    <div class="col-md-2 form-group">
        <label>Action</label><font style="color: red;">*</font>
        <select id="ActionTyp" name="ActionTyp" class="form-control input-sm" onchange='ajax_combo3("FeesManagerSave.php","#FeeManager","#DivSession","",".body_overlay","ActionTyp");'>
	        <option value="">Select</option>
	        <option value="fc_id">Faculty level</option>
	        <option value="co_id">Cource level</option>
	        <option value="ex_id">Exam level</option>
	    </select>
    </div>
	<div class="col-md-2 form-group" id="DivSession"></div>
	<div class="col-md-2 form-group" id="DivExamination"></div>
	<div class="col-md-2 form-group" id="DivFaculty"></div>
	<div class="col-md-2 form-group" id="DivCourceLevel"></div>
	<div class="col-md-2 form-group" id="DivCource"></div>
	<div class="col-md-2 form-group" id="DivBranch"></div>
	<div class="col-md-2 form-group" id="DivExam"></div>
    <!-- <div class="col-md-7 form-group" id="Docname"></div>
    <div class="col-md-2 form-group" id="DivAssLvl"></div>
    <div class="col-md-2 form-group" id="DivSession"></div>
    <div class="col-md-2 form-group" id="DivCourseLvl"></div>
    <div class="col-md-2 form-group" id="DivFaculty"></div>
    <div class="col-md-3 form-group" id="DivCourse"></div>
    <div class="col-md-1 form-group" id="DivAssign" style="padding-top: 25px;"></div>
   <div class="col-md-2 form-group" id="DivAddBtn" style="padding-top: 25px;"></div> -->

</div>
<div class="row">
	<div id="Showinput"></div>
</div>

</div>
</div>

</div>   
</form>
</body>
</html>