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

<script type="text/javascript">
    $(document).ready(function(){
    $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTableBody tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});

function ExamSub()
{
    document.SubTechList.action="SubjectWiseTlistExmXls.php";
    document.getElementById("SubTechList").submit();
}
function AcadSub()
{
    document.SubTechList.action="SubjectWiseTlistXls.php";
    document.getElementById("SubTechList").submit();
}
</script>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="SubTechList" id="SubTechList" autocomplete="off" target="_blank" >
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>SUBJECT-WISE IN STATE TEACHER LIST</b><span style="float: right;">
                	<a href="univ_home.php"><input type="button" class="btn btn-danger btn-xs" value="Back"></a>
                </span></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                    	<div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#FacId","",".body_overlay","Session");'); ?>
                   		</div>
                    	<? if (!$_SESSION['CgId']) { ?>
                        <div class="form-group col-md-2" id="FacId">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#courselevel","",".body_overlay","FacChange")'); ?>
                        </div>
                        <? } ?>
                        <div class="form-group col-md-2" id="courselevel">
					        
                           <? select_level("","1","","","form-control input-sm",$disabled,"","","",'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#td_course","",".body_overlay","DeptList");','','1','','','','Course Level');?>
				        </div>
                        <div class="form-group col-md-4" id="td_course">
                            <?  select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Sel_College","",".body_overlay","cts_course")',"","","","","","","","1","","",1); 
                            ?>
                        </div>
                        <div class="form-group col-md-2" id="Division">
                             <?//select_division($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,$name,$label,'1') 
                             select_division($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,$name,$label,'1','1',"Division")  ?>
                        </div>
                        <? if (!$_SESSION['CgId']) { ?>
                        <div class="col-md-4 form-group" id="Sel_College">
						<? 
                        
						  select_college("1","","","form-control input-sm",$disabled," where CgId in ( '" . implode($ArrCoCgId, "', '") . "' ) and CfFcId='$sel_faculty' and CfCgAffStat='CA'","",'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#Dept","",".body_overlay","college")'); ?>
							</div>
						<? }?>
                        <div class="form-group col-md-2" id="Dept">
                        <? 
                            $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
                            select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#sub","",".body_overlay","exp_dept")');
                            //$condition="";
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="sub">
                        <?
                            $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'";
                            acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("SubjectWiseTlistAjx.php","#SubTechList","#ExmSub","",".body_overlay","ExamSub")',"Academic Subject","sel_subject","sel_subject","");
                            //$condition="";
                        ?>
                        </div>
                        <div class="col-md-3 form-group" id="ExmSub">
                            <label>Exam Subject</label>
                            <select class="form-control input-sm">
                            	<option>Select</option>
                            </select>
                        </div>
                        <div class="col-md-2" style="<? echo $style; ?>">
                            <input type="button" onclick="return AcadSub();" name="print" id="btn_print" value="Export To Excel" class="btn btn-primary btn-sm"  disabled="disabled">
                        </div>
                        <div class="col-md-2" style="<? echo $style; ?>">
                            <input type="button" onclick="return ExamSub();" name="Excel" id="Excel" value="Academic To Exam Subject Excel" class="btn btn-primary btn-sm" disabled="disabled" >
                        </div>
                        <div class="col-md-2" style="<? echo $style; ?>">
                            <input class="form-control input-sm" id="myInput" type="text" placeholder="Enter To Search...">
                        </div>
                       
                    </div>
                </div>
            </div>
            <div  id="TeacherList" class="row">
            </div>
        </div>
    </form>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>