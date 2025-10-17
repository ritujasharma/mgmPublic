
<?
$ArrSellevel=base64_decode($_REQUEST['sel_level']);
$sel_level=explode("|",$ArrSellevel);
$sel_course=base64_decode($_REQUEST['sel_course']);
$sel_college=base64_decode($_REQUEST['sel_college']);
if($_SESSION['CgCode'])
{
	$CgCode=$_SESSION['CgCode'];
	$sel_college=$_SESSION['CgId'];
	$HideShowColgCombo='display:none';
	$sel_college=$_SESSION['CgId'];
	$ResIdCoLvl="#Cour";
	$SplValCoLvl="Course";
	$Arrsel_college[]=$sel_college;
	//$m_sel_course=explode("|",base64_decode($_REQUEST['sel_course']));
	//echo $condiCourse=" CfCoId IN ( '" . implode($m_sel_course, "', '") . "' )";
}
else
{
	//$sel_college=$_REQUEST['sel_college'];
	$CgCode=get_val("select CgCode from colleges where CgId ='$sel_college' limit 1","CgCode");
	$HideShowColgCombo='';
	$ResIdCoLvl="#Clg";
	$SplValCoLvl="Colg";
	$Arrsel_college=explode("|",base64_decode($_REQUEST['sel_college']));
}


$RemarkSplVal="Rmk";
$ResIdCou="#Rmk"; $SplValCou=$RemarkSplVal;
$sel_faculty=$_REQUEST['sel_faculty'];
//$m_sel_course = $_REQUEST['sel_course'];

$sel_rmkby =$_REQUEST['sel_rmkby']; 
if(count($sel_level) > 1){
	$selectAllActive='1';
}
else
{
	 $selectAllActive='0';
}
$condiLevelId=" CfLevelId IN ( '" . implode($sel_level, "', '") . "' )";
if(!$_SESSION['CgCode'])
{ 
	$ResId="#Fac"; $SplVal="Faculty";
	$CourseCondi="and  $condiLevelId and  CfCoId IN (select CfCoId from cocolleges where CfCgId in( '" . implode($Arrsel_college, "', '") . "' ) and $condiLevelId ) ";//commented on 20-01-2020
}
else
{ 
	$ResId="#Lvl"; $SplVal="CoLVl";
    $CourseCondi="and $condiLevelId and CfCoId IN (select CfCoId from cocolleges where CCgCode='$CgCode')";
}
?>
<head>
	<style type="text/css">
		.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
		    padding: 2px;
			font-size:12px!important;
		}
		table tr td {
		    border: 1px solid #eee;
			font-size:12px!important;
		}
		table.head tr td {
		    background: #eee;
		}
		.table-hover > tbody > tr:hover {
		background:red !important;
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
 

.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
	</style>
	<script src="../js/JsFunctions.js"></script>
	<link rel="stylesheet" href="../css/font-awesome.min.css">
	<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script type="text/javascript">
		$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>
</head>


<div class="container-fluid">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form method="Post" name="app_list" id="app_list">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Unapproved Student List</strong></div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">

	<div class="col-md-2">
		<?$onclick='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResId.'","",".body_overlay","'.$SplVal.'")';
		select_session('1','1',"",'form-control input-sm','0','',$onclick); ?></div><?
  
	if(!$_SESSION['CgCode'])
	{?>
		<div class="col-md-2" id="Fac"><?php 
		$onclickFac='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
		select_faculty("","1","1","","form-control input-sm","0",$onclickFac); ?></div><? 
	}?>

	<div class="col-md-2" id="Lvl"><?php 
		$onclickLvl='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResIdCoLvl.'","",".body_overlay","'.$SplValCoLvl.'")';
		select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclickLvl,$compl,$AllId,"1",$IsLabel,$IsEduDets);?>	
	</div>

	<div class="col-md-3" id="Clg" style="<? echo  $HideShowColgCombo; ?>"><?php 
		if(!empty($sel_faculty))
		{
			$FacultyCondi="CfFcId='$sel_faculty' AND";
		}
		else{
			$FacultyCondi="";
		}
		$onclickClg='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Cour","",".body_overlay","Course")';
		select_college("1","1","","form-control input-sm","","where $FacultyCondi CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where SnNo='$sel_session' and CfLevelId in ( '" . implode($sel_level, "', '") . "' ))","",$onclickClg,"","1","College");?>
	</div>

	<div class="col-md-3" id="Cour"><?php  
		if($selectAllActive=='1')
		{
			if(!$_SESSION['CgCode'])
			{ ?>
				<script type="text/javascript">
					ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","<? echo $RemarkId;?>","",".body_overlay","<? echo $RemarkSplVal;?>");
				</script><?
			}
		}
		$onclickCou='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResIdCou.'","",".body_overlay","'.$SplValCou.'")';
		select_course($CourseCondi,"1","1","","form-control input-sm","",$onclickCou,"",$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses","","",$selectAllActive);
		?>
	</div>

	<div class="col-md-2" id="Rmk">
		<label>Remark By</label><?php 
		sel_property("sel_rmkby","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='RB' order by CdSeq",'CdCode','CdDesc',$sel_rmkby,'1','0','','form-control input-sm',"",'ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList")'); ?>
	</div>
	<div id="ShowBtn">
		<script type="text/javascript">
			ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList");
			ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#ShowBtn","",".body_overlay","ShowBtn");
		</script> 
	</div>
</div>
</div>
</div>
<div class="container-fluid" id="res"></div>
</form>
</div>
