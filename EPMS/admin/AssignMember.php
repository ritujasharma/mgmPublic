<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

//$ShowStudListFunc='ajax_combo3("AssignMemberSave.php","#AssignMember","#TdCollege","",".body_overlay","Course1")';
/*if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("AssignMemberSave.php","#AssignMember","#TdBranch","",".body_overlay","Course2")';
}*/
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
</head>
<body>
<form method="post" name="AssignMember" id="AssignMember" autocomplete="off" class="form-group" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Add Member In Committee </strong>
                    </div>
					<!-- <div class="form-group col-md-1" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_print_blnk" id="btn_print_blnk" value="Print Blank" style="width:100%;" disabled/>
                    </div>
                    <div class="form-group col-md-1" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_print" id="btn_print" value="Print" style="width:100%;" disabled/>
                    </div> -->
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("AssignMemberSave.php","#AssignMember","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? $cond="and CfCoId='$sel_course'";
                         select_branch("1","0","","form-control input-sm",$disabled,$cond ,'ajax_combo3("AssignMemberSave.php","#AssignMember","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("AssignMemberSave.php","#AssignMember","#MeetTyp","",".body_overlay","MeetType")'); ?>
                    </div>

                    

                    <div class="form-group col-md-2" id="MeetTyp">
                    <?
                        SelectAuthMeetType(" and CdCode='FA'",'1','','','form-control input-sm',$disabled,'MeetType','ajax_combo3("AssignMemberSave.php","#AssignMember","#dept","",".body_overlay","dept")',"1","Meeting Type");
                    ?>
                    </div>
                    <div class="form-group col-md-3" id="dept">
						<?
							select_dept($condition,"1","1",$size,"form-control input-sm",$disabled,'ajax_combo3("AssignMemberSave.php","#AssignMember","#ComTyp","",".body_overlay","ComtType")',$name,$value,"1");
						?>
					</div>
                    <div class="form-group col-md-2" id="ComTyp">
                   	<?	SelectBosFac(" and SnNo='$sel_session' and BosFacTyp='$MeetType' and DeptId='$sel_dept'",'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("AssignMemberSave.php","#AssignMember","#ShowRole","",".body_overlay","ShowRole")',"1","Committee Name");
                   	
                   	?>
                	</div>
                    

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("AssignMemberSave.php","#AssignMember","#SaveMsg","",".body_overlay","SaveDetails")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     	<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                	</div>
                </div>
            </div>
        </div>
        <div id="ShowRole"></div>
        <div id="StudentMarksList" class="table_responsive abc">
            <? //require("ClgStudMarksTbl.php"); ?>
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<script type="text/javascript">
function DelMem(ComId)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('AssignMemberSave.php','#AssignMember','#SaveMsg','','.body_overlay','DelCommittee',ComId);
			},
			cancel: function () {
			}
		}
	});
}
    $(".chosen").chosen();
</script>
</body>
</html>