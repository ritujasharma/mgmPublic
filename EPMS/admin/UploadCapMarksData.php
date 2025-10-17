<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$CfFcId=$_SESSION['CfFcId'];
$login_id=$_SESSION['login_id'];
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
$(document).ready(function (e) {
	$("#UploadPrnMarksData").on('submit',(function(e){
		e.preventDefault();
		$.ajax({
        	url: "UploadCapMarksDataSave.php?spcl_value=UploadMarks",
			type: "POST",
			data:  new FormData(this),
			beforeSend: function() {
				$('.body_overlay').show();
			},
			contentType: false,
    	    processData:false,
			success: function(response) {
				$('.body_overlay').hide();
				$('#CapMarks').html(response);
			}	        
	   	});
	}));
});

function ExportMarksDownloadFile()
{
    document.getElementById("UploadPrnMarksData").target = "_blank";
    document.UploadPrnMarksData.action = "UploadCapMarksDataExcel.php";
    document.UploadPrnMarksData.submit();
}
</script>
</head>
<body>
<form method="post" name="UploadPrnMarksData" id="UploadPrnMarksData" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;"><strong>Upload CAP Marks</strong></div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                <div class="form-group col-md-2">
                        <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdExmName">
                        <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#SaveMsg","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdCourse">
                        <?php select_course(" and CfCoId='0'","1","0","","form-control input-sm chosen",$disabled,'ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdBranch","",".body_overlay","Course")','','','','1'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdBranch">
                        <?php select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0 limit 1','ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <?php select_exam("1","0","","form-control input-sm",$disabled,'  and EmId=0 limit 1','ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#TdSubDetails","",".body_overlay","Exam")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-3" id="TdSubDetails">
                    <lable><b>Subject Details<font color='red'> *</font></b></label>
                    <select name="AnsChildEsId" id="AnsChildEsId" class="form-control input-sm" onchange='ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#Examiner","",".body_overlay","SeatNo");' style="margin-top:5px;">
                        <option value="">Select</option>
                        <?php
                        $SqlExamSubIsAns="select EsId, EsPSubId from ExamSub where EsEmId='$EmId' and CfEndOfSub='Y' and EntryStat='1' and EsId=0";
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
                    <div  class="col-md-2 form-group" id="Examiner"> 
                        <? SelectCodes($condition,"1","form-control input-sm","Exminr",'ajax_combo3("UploadCapMarksDataSave.php","#UploadPrnMarksData","#CapMarks","",".body_overlay","SubjectDetails");','1',"Examiner","EXMNR",$disabled,$multicheckbox);?>
                    </div>
                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="stud_data_csv" id="stud_data_csv" class="form-control input-sm">
	                </div>

                    <div class="form-group col-md-1" style="margin-top:24px;">
                        <input class="btn btn-primary btn-sm" type="submit" name="BtnUpload" id="BtnUpload"  value="Upload Marks" style="display:none;" />
                    </div>

                    <div class="form-group col-md-1" style="margin-top:22px;">
						<input class="btn btn-primary btn-sm" type="submit" name="BtnPrint"  id="BtnPrint" value="Export File" style="display:none;" onclick='ExportMarksDownloadFile();' />
                    </div>

                    <div class="form-group col-md-1" style="margin-top:22px;">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="CapMarks">
    </div>
    <div id="SaveMsg">
    </div>
</form>
</body>
</html>