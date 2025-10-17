<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$TId= $_SESSION['TeacherId'];
$ShowStudListFunc='ajax_combo3("THAddRemuSave.php","#THAddRemu","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("THAddRemuSave.php","#THAddRemu","#TdBranch","",".body_overlay","Course2")';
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>

function ToExcel()
{
    document.getElementById("THAddRemu").target = "_blank";
    document.THAddRemu.action = "THAddRemuXls.php";
    document.THAddRemu.submit();
}
</script>
</head>
<body>
<form method="post" name="THAddRemu" id="THAddRemu" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Thesis Approved/Rejected Students List</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("THAddRemuSave.php","#THAddRemu","#TdFaculty","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("THAddRemuSave.php","#THAddRemu","#TdCouLvl","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCouLvl">
                        <?select_level($condition,"1","","","form-control input-sm",$disabled,$CoLevelTitle,"CfLevelId","CfLevelId",'return ajax_combo3("THAddRemuSave.php","#THAddRemu","#TdCourse","",".body_overlay","Courselvl")');?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("THAddRemuSave.php","#THAddRemu","#StudentList","",".body_overlay","ShowTbl")'); ?>
                    </div>

                    <div class="form-group col-md-2" >
                        <label>No Of Thesis<span style="color:red">*</span></label>
                        <input type="text" name="NoOfThesis" id="NoOfThesis" class="form-control input-sm" value="<?echo $NoOfThesis;?>" onkeypress="return isNumber(event)"/>
                    </div>
                    
                    <div class="form-group col-md-2 ">
                        <label>Flat Rate<span style="color:red">*</span></label>
                        <input type="text" name="FlatRate" id="FlatRate" class="form-control input-sm" value="<?echo $FlatRate;?>" onkeypress="return isNumber(event)"  />
                    </div>
                    
                    <div class="form-group col-md-2 ">
                        <label>Per Thesis Rate<span style="color:red">*</span></label>
                        <input type="text" name="PerThesisRate" id="PerThesisRate" class="form-control input-sm" value="<?echo $PerThesisRate;?>" onkeypress="return isNumber(event)" />
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="BtnSave" id="BtnSave" value="Save" onclick='ajax_combo3("THAddRemuSave.php","#THAddRemu","#State_display","",".body_overlay","SaveTHAddRemu")' style="width:100%;"/>
                    </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
					</div>
					
                </div>
            </div>
        </div>
        <div id="State_display">
			</div>
        <div id="StudentList" class="table_responsive abc">
        </div>
        
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<script>
function DelBosFacMem(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('THAddRemuSave.php','#THAddRemu','#State_display','','.body_overlay','DeleteBosFacMember',Id);
			},
			cancel: function () {
			}
		}
	});
}
</script>
</body>
</html>