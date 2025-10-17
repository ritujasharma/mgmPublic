<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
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
<script>
function do_this(){
    var checkboxes = document.getElementsByName('ArrEsidCheck[]');
    var dis_boxes= document.getElementsByName('disabled_arr[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        for (var i in checkboxes){

            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All';
    }
}
</script>
</head>
<body>
<form method="post" name="SubGrpMaster" id="SubGrpMaster" autocomplete="off" class="form-group" action="SubGrpMasterExcel.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>Group Subject Master</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#TdBranch","",".body_overlay","Course2")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#GroupId","",".body_overlay","GroupId")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="GroupId">
                        <label>Group<!-- <span style="color: red;">*</span> --> </label>
                        <!-- <input type="text" name="GrpName" id="GrpName" class="form-control input-sm"> -->
                        <select name="GrpName" id="GrpName" class="form-control input-sm" onchange='return ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#NewGrpId","",".body_overlay","NewGrpId") '>
                            <option value="">Select</option>
                            <option value="N">Add New Group</option>
                        </select>
                    </div>
                    <div class="form-group col-md-2" id="NewGrpId" style="display: none;">
                    	
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;" id="btnsave">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("SubGroupMasterNSave.php","#SubGrpMaster","#DelMsg","",".body_overlay","SaveGroup")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" id="btnback" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
    </div>
    <div id="DelMsg"></div>
    <div id="ShowData" class='abc'>
    </div>
</form>
</body>
</html>