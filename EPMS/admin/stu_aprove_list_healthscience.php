<?php
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];

$sel_faculty=$_REQUEST['sel_faculty'];
$m_sel_course = $_REQUEST['sel_course'];
$sel_rmkby = $_REQUEST['sel_rmkby'];
$sel_level = $_REQUEST['sel_level'];

if($_SESSION['CgCode']) 
{
    $CgCode=$_SESSION['CgCode'];
    $sel_college=$_SESSION['CgId'];
    $ResIdCou="#Rmk"; $SplValCou="Rmk";
    $HideShowColgCombo='display:none';
}
else
{
    $sel_college=$_REQUEST['sel_college'];
    $ResIdCou="#Clg"; $SplValCou="Colg";
    $CgCode=get_val("select CgCode from colleges where CgId ='$sel_college' limit 1","CgCode");
    $HideShowColgCombo='';
}


if(!$_SESSION['CgCode'])
{ 
    $ResId="#Fac"; $SplVal="Faculty";
    $CourseCondi="and CfLevelId='$sel_level'";
}
else
{ 
    $ResId="#Lvl"; $SplVal="CoLVl";
    $CourseCondi="and CfLevelId='$sel_level' and CfCoId IN (select CfCoId from cocolleges where CCgCode='$CgCode')";
}
?>
<head>
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
    font-size:12px!important;
}
.wrap table {
    width: 1295px;  
}
table tr td {
    border: 1px solid #eee;
    font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 440px;
    overflow-y: auto;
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
<link rel="stylesheet" href="../css/multiselect.css" type="text/css">
<script type="text/javascript" src="../js/multiselect.js"></script>
<script type="text/javascript">
        $(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});

function ToPdf()
{
    document.getElementById("app_list").target = "_blank";
    document.app_list.action = "StudApproveList.php";
    document.forms["app_list"].submit();
}
function ToExcel()
{
    document.getElementById("app_list").target = "_blank";
    document.app_list.action = "StudApproveListExl.php";
    document.forms["app_list"].submit();
}
</script>
<link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<div class="container-fluid">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form method="Post" name="app_list" id="app_list">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Approved Student List</strong>
<button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 20px; float: right;"></i></button>
<button name="btn_excel" id="btn_excel" onclick='ToExcel();' style="float: right;font-size: 20px;background-color: #ececec; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true"></i></button>
</div>
<div class="panel-body" style="background-color:#eeeeee;">
<div class="row">
   
    <div class="col-md-2">
        <?
        $onclick='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResId.'","",".body_overlay","'.$SplVal.'")';
        select_session('1','1',"",'form-control input-sm','0','',$onclick); ?>
    </div><?
  
    if(!$_SESSION['CgCode'])
    {?>
        <div class="col-md-2" id="Fac"><?php 
        $onclickFac='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
        select_faculty("","1","1","","form-control input-sm","0",$onclickFac); ?></div><? 
    }?>

    <div class="col-md-2" id="Lvl"><?php 
        $onclickLvl='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#Cour","",".body_overlay","Course")';
        select_level($condition,"1","1",$size,'multiselect-ui form-control input-sm','0',"Course Level","","",$onclickLvl,$compl,$AllId,"1",$IsLabel,$IsEduDets);?> 
    </div>

    <div class="col-md-3" id="Clg" style="<? echo  $HideShowColgCombo; ?>"><?php 
        $onclickClg='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","Cou1","",".body_overlay","Colg")';
        $m_sel_course=explode('|', $sel_course);
        select_college("1","1","","form-control input-sm","","where CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId IN ( '" . implode($m_sel_course, "', '") . "' ) )","",$onclickClg,"","1","College");?>
    </div>   

    <div class="col-md-3" id="Cour"><?php 
        $onclickCou='ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","'.$ResId.'","",".body_overlay","'.$SplValCou.'")';
        select_course($CourseCondi,"1","1","","form-control input-sm","",$onclickCou,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,$IsLevel,'1',"Courses","","",$selectAllActive);?>
    </div>

 
    <div class="col-md-2">
        <label>Approved By</label><?php sel_property("sel_rmkby","select CdCode,CdDesc from " . TABLE_CODES . " WHERE CdType='RB' and  CdCode not in ('CF') order by CdSeq",'CdCode','CdDesc',$sel_rmkby,'1','0','','form-control input-sm',"",'ajax_combo3("stu_app_list_HlthSciSave.php","#app_list","#res","",".body_overlay","ShowList")')?>
    </div>

    <? 
    if($_POST['sel_session']!=''&& $_POST['sel_course']!='')
    {?>
        <div class="col-md-2"> 
            <a href="stu_aprove_pdf.php?sel_session=<?echo $m_sel_session;?>&sel_faculty=<?echo $sel_faculty; ?>&m_sel_course=<?echo $m_sel_course; ?>&sel_college=<?echo $sel_college; ?>&sel_rmkby=<?echo $sel_rmkby; ?>" target="_blank"><i class="fa fa-file-pdf-o" style="color:red;font-size: 25px; margin-top: 28px;"></i></a>
        </div>
    <?}?>
</div>
</div>
</div>
<input type="hidden" name="PageType" value="Approv">
<div id="res"> </div>

</form>
</div>