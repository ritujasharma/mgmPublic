<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$ShowStudListFunc='ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdCollege","",".body_overlay","Course1")';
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
<script>
function CheckAllMust()
{
	var checkboxes = document.getElementsByName('ArrOfMustOffer[]');
	var button = document.getElementById('CheckMustAll');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}

function CheckAllCant()
{
	var checkboxes = document.getElementsByName('ArrOfCantOffer[]');
	var button = document.getElementById('CheckCantAll');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}
</script>
</head>
<body>
<form method="post" name="SubjectOfferAssign" id="SubjectOfferAssign" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Subject Offer Assignment</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course(" and CfFcId=0","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0','ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,' and EmId=0','ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdSubject","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <label>Group - Subject</label><font color='red'><b> *</b></font>
                        <select class="form-control input-sm" name="SubMasterId" id="SubMasterId" onchange='ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#TdSubjectMustOffer","",".body_overlay","SubMustOffer")'>
                            <option value="">Select</option>
                            <?php 
                            foreach($ArrFrontSubMaster as $Index2 => $SingleSubMaster)
                            {
                            ?><option value="<?php echo $ArrFrontBackMaster[$Index2]; ?>"><?php echo $SingleSubMaster; ?></option><?php
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Assign" onclick='ajax_combo3("SubjectOfferAssignSave.php","#SubjectOfferAssign","#SaveMsg","",".body_overlay","AssignSubjectComb")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="SubAssignData" class="container-fluid table_responsive abc">
            <div id="DivMustOffer" class="col-md-6"></div>
            <div id="DivCantOffer" class="col-md-6"></div>
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>