<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$RevalMode=$_GET['Mode'];
$login_id=$_SESSION['login_id'];

if($RevalMode=='Reval' and $_SESSION['CgId']!='')
{
    echo "<font color='red'><center>Dear User, Revaluation Marks Entry Is Allowed In University Login Only...!</center></font>";
    die();
}

// for showing external practical marks entry in convener login
$TId=$_SESSION['TId'];
if ($TId!='') 
{
    $CentId=get_val("select CntId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' order by id DESC limit 1","CntId");
}
$ShowStudListFunc='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdCollege","",".body_overlay","Course1")';
// end
if ($CentId!="") 
{
    $ShowStudListFunc='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")';
}
$ShowStudListFunc='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")';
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
function ThAttendDoThis()
{
	var button = document.getElementById('toggle');

	if(button.value == 'Approve All'){
		button.value = 'Disapprove All';
		$(".ApprovMarksChkBox").prop("checked", true);
	}
	else{
		button.value = 'Approve All';
		$(".ApprovMarksChkBox").prop("checked", false);
	}
}

function ToExcl()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "UploadExamMarksXsl.php";
    document.StudMarks.submit();
}

function ToPrintBlnk()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "ClgStudMarksBlankPdf.php";
    document.StudMarks.submit();
}

function ToPrcPrint()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "ClgStudPracMarksPdf.php";
    document.StudMarks.submit();
}
function getresult(Url,FormId,ResponseId,LoaderClass) {
			$.ajax({
				url: Url,
				type: "POST",
				data: $(FormId).serialize(),
				beforeSend: function(){$(LoaderClass).show();},
				success: function(data){
					$(ResponseId).html(data);
					$(LoaderClass).hide();
				},
				error: function() 
				{} 	        
			});
		}
</script>
</head>
<body>
<form method="post" name="StudMarks" id="StudMarks" autocomplete="off" class="form-group" action="ClgStudMarksPdf.php" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;">
                        <strong><? echo $RevalMode;?> Student Marks Entry ( Beta )</strong>&nbsp;&nbsp;&nbsp;&nbsp;
                        <? if($RevalMode==''){ ?>
                        <span style="color:red;">( <b>**Note:</b> Please Enter <b>AB</b> To Mark As Absent )</span>
                        <? } ?>
                    </div>
                    <? if($RevalMode==''){ ?>
                    <div class="form-group col-md-3" style="margin-bottom:0px;">
                        <label>Download Marks Upload File</label>
                        <button name="MarkExcel" id="MarkExcel" title="CSV File" onclick='ToExcl();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                    <?
                    if ($TId=='') 
                    {      
                    ?>
					<div class="form-group col-md-1" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_print_blnk"  id="btn_print_blnk" value="Print Blank" style="width:100%;" onclick='ToPrintBlnk();' disabled/>
                    </div>
                    <div class="form-group col-md-1" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_print" id="btn_print" value="Print" style="width:100%;" onclick='ToPrint();' disabled/>
                    </div>
                    <?}?>
                    <div class="form-group col-md-2" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_prcprint" id="btn_prcprint" value="Practical / Oral MarkList" style="width:100%;" onclick='ToPrcPrint();' />
                    </div>
                    <? } ?>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']=="" and $CentId==""){// for Convenior ?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdSub","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSub">
                        <? select_subject("1","","","form-control input-sm",$disabled,$CondEsId,'ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#TdSubDetails","",".body_overlay","Subject")'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdSubDetails">
                    <lable><b>Subject Details<font color='red'> *</font></b></label>
                    <select name="ChildEsId" id="ChildEsId" class="form-control input-sm" onchange='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#StudentMarksDiv","",".body_overlay","ShowStudentList");' style="margin-top:5px;">
                        <option value="">Select</option>
                        <?php
                        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfIsAns='1' and EntryStat='1'";
                        $ResExamSubIsAns=fexecute($SqlExamSubIsAns);
                        while($GetExamSubIsAns=farray_fetch($ResExamSubIsAns))
                        {
                            extract($GetExamSubIsAns);
                            $SingleChildEsId=GetChildEsId($EsId);
                            $SingleChildEsNm=GetMasterName('ExamSub',$EsPSubId)."|".implode("|",GetHeaderName($SingleChildEsId,'','1'));
                            ?><option value="<?php echo $SChildEsId; ?>"><?php echo $ArrOfChildEsNmS[$SChildEsId]; ?></option><?php
                        } 
                        ?>
                    </select>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ClgStudMarksBetaSave.php","#StudMarks","#SaveMsg","",".body_overlay","SaveMarks")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="StudentMarksDiv">
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>