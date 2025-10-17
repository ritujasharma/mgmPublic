<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$ZoneId=$_SESSION['ZoneId'];
$login_id=$_SESSION['login_id'];

$AutoId=base64_decode($_REQUEST['id']);
$EndOfSeq=base64_decode($_REQUEST['EndOfSeq']);

$SqlFetchAllData="select * from zone_center_subject_assign where id='$AutoId' limit 1";
$ResFetchAllData=fexecute($SqlFetchAllData);
$GetFetchAllData=farray_fetch($ResFetchAllData);
extract($GetFetchAllData);

$BranchId=GetMasterId('branch',$em_id);
$CourseId=GetMasterId('Courses',$BranchId);
$FacultyId=GetMasterId('Faculty',$CourseId);
?>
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
<form method="post" name="ZoneLvlMarksEntry" id="ZoneLvlMarksEntry" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;">
                        <strong>Zone Level Marks Entry ( External Theory Only )</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Academic Year : </label>
                        <? echo GetSnName($sn_no); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Examination Name : </label>
                        <? echo GetExmName($exm_id); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Faculty Name : </label>
                        <? echo GetMasterName('Faculty',$FacultyId); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Course Name : </label>
                        <? echo GetMasterName('Courses',$CourseId); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Branch Name : </label>
                        <? echo GetMasterName('branch',$BranchId); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Exam Name : </label>
                        <? echo GetMasterName('Exams',$em_id); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Subject Name : </label>
                        <? echo GetMasterName('ExamSub',$es_id); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Answering Medium : </label>
                        <? echo GetMasterName('LanguageMaster',$es_medium_id); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Center Name : </label>
                        <? echo GetMasterName('Colleges',$center_id); ?>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Enter Roll No <font color='red'>*</font> : </label>
                        <input type='text' name='EfRollNo' id='EfRollNo' value='<? echo $EfRollNo; ?>'>
                    </div>

                    <div class="form-group col-md-4" id="TdExmName">
                        <label>Enter Marks <font color='red'>*</font> : </label>
                        <input type='number' name='MarksObt' id='MarksObt' value='<? echo $MarksObt; ?>'>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <input class="btn btn-primary btn-sm" type="button" name="SaveMarks" id="SaveMarks" value="Save Marks" onclick='ajax_combo3("ZoneMarksEntrySave.php","#ZoneLvlMarksEntry","#MarksEntryData","",".body_overlay","FetchMarksData")' style="width:100%;" />
                    </div>

                    <div class="col-md-1">
                        <a href="ZoneLvlMarksEntry.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="MarksEntryData" class="table_responsive abc">
        </div>
        <div id="ShowMarksData" class="table_responsive">
        </div>
    </div>
    <input type="hidden" name="rowcount" id="rowcount" />
    <input type="hidden" name="SnNo" id="SnNo" value="<? echo $sn_no; ?>"/>
    <input type="hidden" name="ExmId" id="ExmId" value="<? echo $exm_id; ?>"/>
    <input type="hidden" name="EmId" id="EmId" value="<? echo $em_id; ?>"/>
    <input type="hidden" name="EsId" id="EsId" value="<? echo $es_id; ?>"/>
    <input type="hidden" name="CenterId" id="CenterId" value="<? echo $center_id; ?>"/>
    <input type="hidden" name="HidZoneId" id="HidZoneId" value="<? echo $ZoneId; ?>"/>
    <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="<? echo $EndOfSeq; ?>"/>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
<script>
    ajax_combo3("ZoneMarksEntrySave.php","#ZoneLvlMarksEntry","#ShowMarksData","",".body_overlay","ShowMarksDataList")
</script>