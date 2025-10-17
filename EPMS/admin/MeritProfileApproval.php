<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
<script type="text/javascript">
function ToPdf()
{
    document.getElementById("MeritProfileApproval").target = "_blank";
    document.MeritProfileApproval.action = "MeritProfileApprovalPdf.php";
    document.MeritProfileApproval.submit();
}
function ToExcl()
{
    document.getElementById("MeritProfileApproval").target = "_blank";
    document.MeritProfileApproval.action = "MeritProfileApprovalXsl.php";
    document.MeritProfileApproval.submit();
}

function SelectAll()
{
	var checkboxes = document.getElementsByName('StudentList[]');
	var button = document.getElementById('SelectAll');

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
<form method="post" name="MeritProfileApproval" id="MeritProfileApproval" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Merit Based Admission Approval</strong>
                <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button>
                <button name="Entexcl" id="Entexcl"  onclick='ToExcl();' style="float: right;background-color: #ececec; border: #ededed;" disabled><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2" id="DivSession">
                        <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#DivFaculty","",".body_overlay","Session")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="DivFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#DivCourse","",".body_overlay","Faculty")'); ?>
                    </div>
                    <div class="form-group col-md-3" id="DivCourse">
                        <label>Course</label>
                        <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#SaveMessage","","","Course");'>
                            <option value="">Select</Option>
                        <?
                                foreach($ArrOfCourseBranch as $CoBrIndex => $CoBrId)
                                {
                        ?>
                                    <option value="<? echo $CoBrId; ?>"><? echo $ArrOfCourseNames[$CoBrIndex].' '.$ArrOfBranchNames[$CoBrIndex]; ?></Option>
                        <?
                                }
                        ?>
                        </select>
                    </div>
                    <? if($_SESSION['CgId']==''){?>
                        <div class="form-group col-md-3" id="DivCollege">
                            <? select_college("1","","","form-control input-sm",$disabled," where CgId in (select CfCgId from cocolleges where CfCoId='$AppliedCourse') ","",'ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#SaveMessage","",".body_overlay","ProfileStat");'); ?>
                        </div>
                    <?}?>

                    <div class="form-group col-md-2" id="DivProfileStatus">
                        <label>Profile Status</label>
                    <?
                        $SqlCodes="SELECT `CdCode`, `CdDesc` FROM `codes` WHERE `CdType`='MeritAppr' ORDER BY `CdSeq`";
                        sel_property("PrefApprStat",$SqlCodes,"CdCode","CdDesc",$PrefApprStat,"1",$required,$size,"form-control input-sm",$disabled,'ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#ShowStudList","",".body_overlay","ShowStudList");');
                    ?>
                    </div>

                    <div class="form-group col-md-2">
                        <label>Total Seats</label>
                        <input type="text" name="TotSeats" id="TotSeats" class="form-control input-sm" readonly />
                    </div>

                    <div class="form-group col-md-2">
                        <label>Vacant Seats</label>
                        <input type="text" name="VacSeats" id="VacSeats" class="form-control input-sm" readonly />
                    </div>

                    <div class="form-group col-md-2">
                        <label>Admitted Seats</label>
                        <input type="text" name="OccSeats" id="OccSeats" class="form-control input-sm" readonly />
                    </div>
                    
                    <div class="col-md-1">
                        <div style="padding-top:22px;">
                            <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("MeritProfileApprovalSave.php","#MeritProfileApproval","#SaveMessage","",".body_overlay","Save")' style="width:100%;" />
                        </div>
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="ShowStudList"  class="table-responsive abc"></div>
    </div>
    
    <div id="SaveMessage"></div>
</form>
</body>
</html>