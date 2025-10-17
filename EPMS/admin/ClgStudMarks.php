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
//Code for College Marks Entry (R77) User 01-08-2024 
    $is_checkR77 = ($UsrRoleId == 'R77')? 1:0;
    $pageName = basename($_SERVER['PHP_SELF']);

    $SqlMarksEntryUser="select COUNT(*) as Count from MarksEntryUser where MeLoginId='$login_id' and MeStat = '1'";
    $ResMarksEntryUser=fexecute($SqlMarksEntryUser);
    while($GetMarksEntryUser=farray_fetch($ResMarksEntryUser))
    {
        $Count  = $GetMarksEntryUser['Count'];
    }
//    
// for showing external practical marks entry in convener login
$TId=$_SESSION['TId'];
if ($TId!='') 
{
    $CentId=get_val("select CntId from CtAssignRole where TeId='$TId' and Centre_type='PR' and AcptStat='Y' and Batch='1' order by id DESC limit 1","CntId");
}
$ShowStudListFunc='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdCollege","",".body_overlay","Course1")';
// end
if ($CentId!="") 
{
    $ShowStudListFunc='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")';
}
$ShowStudListFunc='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")';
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

function ToExclAllClg()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "UploadExamMarksXsl.php?MarksEntryMode=AllCollege";
    document.StudMarks.submit();
}

function ToExcl()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "UploadExamMarksXsl.php";
    // document.StudMarks.submit();
}

function ToExclR()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "UploadExamMarksXsl.php?DataMode=R";
    document.StudMarks.submit();
}

function ToExclX()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "UploadExamMarksXsl.php?DataMode=X";
    document.StudMarks.submit();
}

function ToPrintBlnk()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "ClgStudMarksBlankPdf.php";
    document.StudMarks.submit();
}
function ToPrint() // added function for print (6-12-2024) 
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "ClgStudMarksPdf.php";
    document.StudMarks.submit();
}
function ToPrcPrint()
{
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "ClgStudPracMarksPdf.php";
    document.StudMarks.submit();
}
function ToPrcPrintBlnk(){
    document.getElementById("StudMarks").target = "_blank";
    document.StudMarks.action = "ClgStudPracMarksPdfBlnk.php";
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
                    <div class="form-group col-md-3" style="margin-bottom:0px;">
                        <strong><? echo $RevalMode;?> Student Marks Entry</strong>&nbsp;&nbsp;&nbsp;&nbsp;
                        <? if($RevalMode==''){ ?>
                        <span style="color:red;">( Enter <b>AB</b> For Absent )</span>
                        <? } ?>
                    </div>
                    <? if($RevalMode==''){ ?>
                    <? if(!$_SESSION['CgId']){ ?>
                    <div class="form-group col-md-2 MarksFile" style="margin-bottom:0px;">
                        <label>All College Marks File</label>
                        <button name="MarkExcel" id="MarkExcel" title="CSV File" onclick='ToExclAllClg();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                    <? } ?>
                    <div class="form-group col-md-2 MarksFile" style="margin-bottom:0px;" id="FullMarksUploadFile">
                        <label>Marks Upload File</label>
                        <button name="MarkExcel" id="MarkExcel" title="CSV File" onclick='ToExcl();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                    
                    <div class="form-group col-md-3 MarksFile" style="margin-bottom:0px;" id="RXMarksUploadFile">
                    <label>Marks Upload File : Regular</label>
                    <button name="MarkExcel" id="MarkExcel" title="CSV File" onclick='ToExclR();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>

                    <label>Repeater</label>
                    <button name="MarkExcel" id="MarkExcel" title="CSV File" onclick='ToExclX();' style="background-color: #fff; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
                    </div>
                    <?php
                    if ($TId=='') 
                    {      
                    ?>
					<div class="form-group col-md-2" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_print_blnk"  id="btn_print_blnk" value="Print Blank" style="width:auto;" onclick='ToPrintBlnk();' disabled/>
                    
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_print" id="btn_print" value="Print" style="width:auto;" onclick='ToPrint();' disabled/>
                    </div>
                    <?}?>
                    <div class="form-group col-md-2" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="btn_prcprint" id="btn_prcprint" value="Practical / Oral MarkList" style="width:auto;" onclick='ToPrcPrint();' />
                    </div>
                    <div class="form-group col-md-1" style="margin-bottom:0px;">
                        <input class="btn btn-primary btn-xs" type="submit" name="blnk_list" id="blnk_list" value="Blank MarkList" style="width:auto;" onclick='ToPrcPrintBlnk();' disabled/>
                    </div>
                    <? } ?>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <?php if($is_checkR77 == 1 &&  $Count == 0){?>
                <div class="row">
                    <div class="form-group col-md-12">
                        <span style="color: red;">NOTE:- No subjects assigned for marks entry.</span>
                    </div>
                </div>
                <?php }?>
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? /* select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); */ ?>
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); // R77 30-07-2024?>
                    </div>

                    <?if($_SESSION['CgId']=="" and $CentId==""){// for Convenior ?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdSubject","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdPart","",".body_overlay","Subject")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPart" style="display:none;">
                        <? SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdHead","",".body_overlay","Part")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdHead" style="display:none;">
                        <? SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdPaper","",".body_overlay","Head")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPaper" style="display:none;">
                        <? SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdSection","",".body_overlay","Paper")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSection" style="display:none;">
                        <? SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#TdSubSection","",".body_overlay","Section")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubSection" style="display:none;">
                        <? SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("ClgStudMarksSave.php","#StudMarks","#StudentMarksList","",".body_overlay","ShowStudList")'); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ClgStudMarksSave.php","#StudMarks","#SaveMsg","",".body_overlay","SaveMarks")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="StudentMarksList" class="table_responsive abc">
            <? //require("ClgStudMarksTbl.php"); ?>
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" />
        <input type="hidden" name="rowcount" id="rowcount" />
        <input type="hidden" name="RevalMode" id="RevalMode" value="<? echo $RevalMode; ?>"/>
        <input type="hidden" name="HidLoginId" id="HidLoginId" value="<? echo $login_id; ?>"/>
        <?if ($TId!='') 
        {    
        ?>
        <input type="hidden" name="CentId" id="CentId" value="" /> 
        <input type="hidden" name="TId" id="TId" value="<? echo $TId; ?>" /> 
       <? }
        ?>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
<?php
if(PARAM_CONFIG_MODE=='HBSU'){
    ?><script>$("#FullMarksUploadFile").hide();</script><?php
    ?><script>$("#RXMarksUploadFile").show();</script><?php
}

if(PARAM_CONFIG_MODE!='HBSU'){
    ?><script>$("#FullMarksUploadFile").show();</script><?php
    ?><script>$("#RXMarksUploadFile").hide();</script><?php
}
?>