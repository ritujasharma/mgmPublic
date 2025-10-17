<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

$Url="AssignCourseEligiSave.php";
$FormID="#AssiElg";
$ListRecPhpName="AssignCourseEligiTbl.php";
$disabled1="disabled";
if($m_sel_session!="" and $sel_faculty!="" and $m_sel_course!="") 
{
	$disabled1="";	
	$m_sel_course=$_REQUEST['sel_course']; 
	$sel_faculty=$_REQUEST['sel_faculty'];
	$m_sel_session=$_REQUEST['sel_session'];
	$ActionTyp=$_REQUEST['ActionTyp'];
	$href="AssignCoursePdf.php?sel_course=$m_sel_course&sel_faculty=$sel_faculty&sel_session=$m_sel_session$ActionTyp=$ActionTyp";
	$target="_blank";
}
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
<script type="text/javascript">
	function do_this(chkarr,toggleid)
	{
		var checkboxes = document.getElementsByName(chkarr);
		var button = document.getElementById(toggleid);
		if(button.value == 'Select All')
		{
			button.value = 'Deselect All';
			for (var i in checkboxes)
			{
				checkboxes[i].checked = 'FALSE';
				var a=checkboxes[i].value;
			}
		}
		else
		{
			button.value = 'Select All';
			for (var i in checkboxes)
			{
				checkboxes[i].checked = '';
			}
		}
	}
	
   function ToPdf()
	{
		 document.getElementById("AssiElg").target = "_blank";
		document.AssiElg.action = "AssignCoursePdf.php";
		document.AssiElg.submit();
	}


$(".chosen").chosen();
</script><script src="../js/choosen.js"></script>
</head>
<body>
<form method="post" name="AssiElg" id="AssiElg" autocomplete="off">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Course Eligibility</strong></div>
<div class="panel-body" style="background-color:#eeeeee;padding-bottom: 0px;padding-top: 10px;">
<div class="row">
	
    <div class="col-md-2 form-group" id="td_session" >
        <? $onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivFaculty","",".body_overlay","Faculty");';
        select_session('1','1',$size,'form-control input-sm','0','',$onclick);?>
    </div>
    <div class="col-md-2 form-group" id="DivFaculty" >
    	<?$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivCourse","",".body_overlay","CoursesLevel");';
    	select_faculty($condition,"1","1",$size,'form-control input-sm','0',$onclick,"",$name,$value,'1');?>
    </div>
    
    <div class="col-md-3 form-group" id="DivCourse" >
    	<? 
    	//$onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#DivAction","",".body_overlay","ActionTyp");';	
    	//select_course($condition,"1","1",$size,"form-control input-sm chosen",$disabled,$onclick,'','','','1');
    	 select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl);?>
    </div>
   
	<div class="col-md-2 form-group" id="DivAction">
        <label>Action</label><font style="color: red;">*</font>
        <?  $onclick='ajax_combo3("'.$Url.'","'.$FormID.'","#ListRecList","",".body_overlay","ListRecList");';
        sel_property("ActionTyp","select CdId,CdDesc from " . TABLE_CODES . " WHERE CdType='QuotaTy' order by CdSeq",'CdId','CdDesc',$ActionTyp,'1','0','','form-control input-sm','',$onclick);?>
    </div> 
  
    <div class="col-md-1" id="DivBtn">
    	<input type="button" name="AddCou" id="AddCou" value="Save" style="margin-top:22px; width:100%;" class="btn btn-primary btn-sm" onclick='ajax_combo3("AssignCourseEligiSave.php","#AssiElg","#ListRecList","",".body_overlay","AddEligiCou");'>
    </div>
    <div class="col-md-1">
		 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
	</div>
	 <div class="col-md-1">
		<button name="AddCouPdf" id="AddCouPdf"  onclick='ToPdf();' style="margin-top:22px;"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; margin-top: 3px; height: 20px; font-size: 16px;"></i></button>
	</div>
</div>
</div>
</div>
<div id="ListRecList" class="table-responsive"><? include ($ListRecPhpName);?></div>
</div>   
</form>
</body>
</html>