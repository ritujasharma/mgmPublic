<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$_SESSION['CgId'];
$_SESSION['fac_id'];
$style="padding-top: 23px;";
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="CoTechList" id="CoTechList" autocomplete="off" action="CollegeWiseSubWiseTeListExl.php">
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>College wise Subject Wise Teacher list</b><span style="float: right;">
                	<a href="univ_home.php"><input type="button" class="btn btn-danger btn-xs" value="Back"></a>
                </span></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                        <div class="form-group col-md-2" id="FacId">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CollegeWiseSubWiseTeListSave.php","#CoTechList","#Sel_College","",".body_overlay","College")'); ?>
                        </div>
                        <div class="col-md-4 form-group" id="Sel_College">
						<? 
						  select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("CollegeWiseSubWiseTeListSave.php","#CoTechList","#Sub","",".body_overlay","Subject")'); ?>
						</div>
						
                        <div class="form-group col-md-2" id="Sub">
                        <?
                            $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'";
                            acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#form_t","",".body_overlay","tlist")',"Academic Subject","sel_subject","sel_subject","");
                            //$condition="";
                        ?>
                        </div>
                        <div class="col-md-2">
                            <div style="margin-top:23px">
                                <input type="submit" name="ExpXls" id="Excel" value="Export To Excel" class="btn btn-primary btn-sm"  disabled="disabled">
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid" id="teacherlist">
        </div>
    </form>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>