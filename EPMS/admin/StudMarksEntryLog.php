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
$ShowStudListFunc='ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdCollege","",".body_overlay","Course1")';
// end
if ($CentId!="") 
{
    $ShowStudListFunc='ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdBranch","",".body_overlay","Course2")';
}
$ShowStudListFunc='ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdBranch","",".body_overlay","Course2")';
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
	.text-left{
		text-align: left;
		vertical-align: middle !important;
	}
	.Link-Color{
		color: #fff !important;
	}
	.text-center{
		text-align: center;
		vertical-align: middle !important;
	}
	.AllRecord{
		display: none;
	}
	#Tbl-log{
		width: 90%;
    	margin-top: 15px;
	}
	#Tbl-log thead tr td {
        background-color:#d8d6d4 !important;
        font-size:13px;
        font-weight: bolder;
        padding: 4px;
    }
</style>
<script>
function ShowLog(rgno,rollno)
{
	$('.btn-danger').text("Show");
	$('.btn-danger').addClass("btn-success");
	$('.btn-danger').removeClass("btn-danger");
	var ExpandValue = $('.'+rollno).attr("aria-expanded");
		
	if (ExpandValue == 'true')
	{
		$('.'+rollno).text("Show");
		$('.'+rollno).removeClass("btn-danger");
		$('.'+rollno).addClass("btn-success");
	}
	else
	{
		$('#'+rgno).removeClass("AllRecord");
		$('.TempShow').css("display", "none");
		$('#'+rgno).addClass("TempShow");
		$('.AllRecord').css("display", "none");
		$('.'+rollno).text("Hide");
		$('.'+rollno).removeClass("btn-success");
		$('.'+rollno).addClass("btn-danger");
		$('#'+rgno).show();
	}
	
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
<form method="post" name="StudMarksEntryLog" id="StudMarksEntryLog" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;">
                        <strong><? echo $RevalMode;?> Student Marks Entry Log</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <?if($_SESSION['CgId']=="" and $CentId==""){// for Convenior ?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdBranch","",".body_overlay","Course2")','1'); ?>
                    </div>
                    <?}?>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdSubject","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <? select_subject("1","","","form-control input-sm",$disabled,"",'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdPart","",".body_overlay","Subject")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPart" style="display:none;">
                        <? SelectPart("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdHead","",".body_overlay","Part")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdHead" style="display:none;">
                        <? SelectHead("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdPaper","",".body_overlay","Head")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdPaper" style="display:none;">
                        <? SelectPaper("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdSection","",".body_overlay","Paper")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSection" style="display:none;">
                        <? SelectSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#TdSubSection","",".body_overlay","Section")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdSubSection" style="display:none;">
                        <? SelectSubSection("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("StudMarksEntryLogSave.php","#StudMarksEntryLog","#StudentMarksList","",".body_overlay","ShowStudList")'); ?>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
        <div id="StudentMarksList" class="table_responsive abc">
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