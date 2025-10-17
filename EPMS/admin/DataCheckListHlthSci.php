<?
/* $ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$disabled1=""; */
$href="DataChkListPdf.php?sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_college=$sel_college&sel_session=$m_sel_session&sel_level=$sel_level";
$target="_blank";
extract($_POST);
$m_sel_session=$_REQUEST['sel_session'];
$CgName=$_SESSION['CgName'];
$SnSrNo=GetSnSrNo($sel_session);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/font-awesome.min.css">
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
padding: 2px;
font-size:12px!important;
text-align:left;
/*width: 100%;*/  
}
table tr td {
border: 1px solid #eee;
font-size:12px!important;

}
table.head tr td {
background: #eee; color: Black;font-family:arial;
}
table tr th{background-color: #d8d6d4;}

.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
.Print {
    border: none;
    background-color: #f5f5f5;
    color: green;
}
.btn-block {
    display: block;
    width: 100%;
    padding-right: 0;
    padding-left: 0;
    padding: 2px 5px;
    font-size: 12px;
    line-height: 2;
}

.caret {
    background: url(../img/carat.png) no-repeat  top right;
    border: 0;
    width: 12px;
    height: 12px;
    float: right;
    margin-top: 10px;
}
</style>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list" >
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Data Check List</strong>
	
</div>
<div class="panel-body" style="background-color:#EEEEEE;">
<div class="col-md-12">
	<div class="col-md-2" ><? select_session('1','1',"",'form-control input-sm','0','','ajax_combo3("DataCheckListAjax.php","#app_list","#sel_faculty","",".body_overlay","Faculty")'); ?>
	</div>
	<div class="col-md-2" id="sel_faculty">
		<? select_faculty("","1","1","","form-control input-sm","",'ajax_combo3("DataCheckListAjax.php","#app_list","#sel_level","",".body_overlay","SelLevel")'); ?>
	</div>
	<div class="col-md-2" id="sel_level"><? select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level",$name,$value,'ajax_combo3("DataCheckListAjax.php","#app_list","#sel_college","",".body_overlay","College")','','','1'); ?>
	</div>
	
	<? if(empty($_SESSION['CgCode'])){?>
	<div class="col-md-2" id="sel_college">
		<label>College</label>
		<select class="form-control input-sm" name="sel_college" id="sel_college" onchange='ajax_combo3("DataCheckListAjax.php","#app_list","#sel_course","",".body_overlay","Course")'>
			<option value="">Select</option>
			<option value="All" <? if($sel_college=="All"){?> selected <?}?> >All</option>
			<? foreach ($ArrCgId as $key2 => $value2)
			{?>
				<option value="<?echo $value2; ?>" <? if($sel_college==$value2){?> selected <?}?> ><?echo $ArrCgName[$key2]; ?></option>
			<?}

			?>
		</select>
	</div>
	<div class="col-md-2" id="sel_course">
		<label>Course</label>
		<?if($sel_college!='All')
		{?>
			<select class="form-control input-sm" name="sel_course" id="sel_course" 0="" required="required">
				<option value="">Select</option>
				<option value="All"  <? if($sel_course=="All"){?> selected <?}?> >All</option>
				<? foreach ($ArrCfCoId as $key => $value) 
				{ ?>
				<option value="<?echo $value; ?>" <? if($sel_course==$value){?> selected <?}?> ><?echo $ArrCoName[$key]; ?></option>
			 <? } ?>
			</select><?
		}
		elseif ($sel_college=='All')
		{
			?>
			<select class="form-control input-sm" name="sel_course" id="sel_course" 0="" required="required">
				<option value="">Select</option>
				<option value="All"  <? if($sel_course=="All"){?> selected <?}?> >All</option>
				<? foreach ($ArrCfCoIdall as $key => $value) 
				{ ?>
					<option value="<?echo $value; ?>" <? if($sel_course==$value){?> selected <?}?> >
						<?echo $ArrCoNameall[$key]; ?></option>
			 <? } ?>
			</select>
	  <?} ?>
	</div>
<? } elseif(!empty($_SESSION['CgCode']))
	{
		$CgCode=$_SESSION['CgCode'];
		?>
		<div class="col-md-2" id="sel_course">
			<label>Course</label>
			<select class="form-control input-sm" name="sel_course" id="sel_course" 0="" required="required">
				<option value="">Select</option>
				<option value="All">All</option>
				<? foreach ($ArrCfCoId as $key => $value) 
				{ ?>
				<option value="<?echo $value; ?>" <? if($sel_course==$value){?> selected <?}?> ><?echo $ArrCoName[$key]; ?></option>
			 <? } ?>
			</select>
		</div><?
	}
?>
 <div class="col-md-2" style="margin-top:25px;">
	<span style="float: right;">
	<input type="button" class="btn btn-primary btn-xs" name="BtnMsg" id="BtnMsg" value="Show" onclick='ajax_combo3("DataCheckListAjax.php","#app_list","#showtable","",".body_overlay","ShowTable")' >&nbsp;
	<button style="float: right;" class="Print" type="submit" formtarget="_blank" onclick="return PrintPdf();"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size:20px;"></i>
	</button>
	</span>
	</div> 
</div>
</div>
</div>
<div id="showtable">
	
</div>
</form>
</div>
<script type="text/javascript">
$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
function PrintPdf()
{
	document.app_list.action="DataChkListPdf.php";
	return true;
}
</script>
</body>
</html>
