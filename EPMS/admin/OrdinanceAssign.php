<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$MenuName="Ordinance Configuration";
if(PARAM_CONFIG_MODE=='MGM')
{
	$MenuName="Grace Rule Configuration";
}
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
    .dropdown-menu
    {
        right:auto !important;
    }
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function checkthis(ChkBoxId,OrdiSymbol,OrdiSequence,Para3,Para4)
{
	var checkBox = document.getElementById(ChkBoxId);
	if (checkBox.checked == true){
		$("#"+OrdiSymbol).prop("disabled",false);
		$("#"+OrdiSequence).prop("disabled",false);
		$("."+Para3).prop("disabled",false);
        $("."+Para3).prop('checked', false);
	}else
    {
		$("#"+OrdiSymbol).val("");
		$("#"+OrdiSequence).val("");
		$("."+Para3).val("");
        $("."+Para3).prop('checked', false);
		$("."+Para4).val("");
		$("#"+OrdiSymbol).prop("disabled",true);
		$("#"+OrdiSequence).prop("disabled",true);
		$("."+Para3).prop("disabled",true);
		$("."+Para4).prop("disabled",true);
	}
}
function ToPdf()
{
    document.getElementById("OrdiAssign").target = "_blank";
    document.OrdiAssign.action = "OrdinanceAssignPdf.php";
    document.OrdiAssign.submit();
}
</script>
</head>
<body>
<form method="post" name="OrdiAssign" id="OrdiAssign" autocomplete="off" class="form-group" target="_blank" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;"><strong><?php echo $MenuName; ?></strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">

                    <!-- <div class="form-group col-md-2">
                        <? //SelectCodes($condition,"1","form-control input-sm","ActionTyp",'return ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#SaveMsg","",".body_overlay","ActionTyp");',$compl,"Action Type","LvlMaster",$disabled,$multicheckbox);?>
                    </div>
                     -->
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#SaveMsg","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#SaveMsg","",".body_overlay","Faculty")'); ?>
                    </div>
                    
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_level($condition,'1',$required,$size,"form-control input-sm",$disabled,$label,$name,$value,'ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#TdCourse","",".body_overlay","CourseLvl")',$compl,$AllId,$multicheckbox,$IsLabel,$IsEduDets,$AllLabel,$sql); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#TdBranch","",".body_overlay","Course")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("OrdinanceAssignSave.php","#OrdiAssign","#res","",".body_overlay","Exam")'); ?>
                    </div>
                    
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Assign" onclick='' style="width:100%;" disabled />
                        </div>
                    </div>
                    <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div> 
                    <div class="col-md-1">
                        <input class="btn btn-primary btn-sm" type="button" name="BtnPrint"  id="BtnPrint"  value="Print" style="margin-top:25px; width:100%;" onclick='ToPdf();'disabled />
                    </div>
                    <input type="hidden" name="ActionTyp" value="4">
                </div>
            </div>
        </div>
        <div id="res" class="table_responsive">
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>