<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
if ($_SESSION['CgId']!='') 
{
    $AjaxFunct='ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivDept","",".body_overlay","College")';
    $CondRept="and CdId='1'";
}
else{
    $CondRept="";
    $AjaxFunct='ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivCollege","",".body_overlay","Course")'; 
}
$ResponeTime=date("M,d,Y h:i:s A") . "\n"; 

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
</style>
</head>
<body>
    <form method="post" name="SubTechList" id="SubTechList" autocomplete="off" action="SubjectWiseTListAcadXls.php">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Teacher List College Wise Subject Wise  ( Academic )</b></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                        <div class="form-group col-md-2">
                        <?
                            SelectCodes($CondRept,"1","form-control input-sm","RepTyp",'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivSession","",".body_overlay","ReportType");',"","Report Type","TList1");
                        ?>
                   		</div>
                    	<div class="form-group col-md-2" id="DivSession">
                        <?
                            select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivFaculty","",".body_overlay","Session");');
                        ?>
                   		</div>
                        <div class="form-group col-md-2" id="DivFaculty">
                        <?
                            select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivCourseLvl","",".body_overlay","Faculty");');
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="DivCourseLvl">
                        <?
                            select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivCourse","",".body_overlay","CourseLevel");','','1','','','','Course Level');
                        ?>
				        </div>
                        <div class="form-group col-md-4" id="DivCourse">
                             <? select_course("","1","","","form-control input-sm",$disabled,$AjaxFunct,"","","","","1","","","1");   ?>
                        </div>
                        <div class="form-group col-md-2" id="Division">
                             <?select_division($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,$name,$label,'1')   ?>
                        </div>
                        <? if ($_SESSION['CgId']=='') 
                        {?>
                            <div class="col-md-4 form-group" id="DivCollege">
                                <? select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($ArrCoCgId, "', '") . "' ) and CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivDept","",".body_overlay","College");');?>
                            </div><?  
                        } ?>
                        <div class="form-group col-md-2" id="DivDept">
                        <?
                            $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
                            select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#DivSub","",".body_overlay","Department");');
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="DivSub">
                        <?
                            $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'";
                            acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTListAcadSave.php","#SubTechList","#TeacherList","",".body_overlay","ShowTeacherList");',"Subject","sel_subject","sel_subject","");
                        ?>
                        </div>
                        <div class="col-md-2">
                            <div style="margin-top:23px">
								<input type="submit" name="ExpXls" id="ExpXls" value="Export To Excel" class="btn btn-primary btn-sm"  disabled="disabled">
							</div>
                        </div>
                    </div>
                </div>
            </div>
			<div id="TeacherList" class="row"> 

            </div>
        </div>
    </form>
</body>
</html>