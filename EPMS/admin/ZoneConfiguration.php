<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$login_id=$_SESSION['login_id'];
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
function getresult(Url,FormId,ResponseId,LoaderClass)
{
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

function ToPdf()
{
    document.getElementById("ZoneConfiguration").target = "_blank";
    document.ZoneConfiguration.action = "ZoneConfigurationPdf.php";
    document.ZoneConfiguration.submit();
}
</script>
</head>
<body>
<form method="post" name="ZoneConfiguration" id="ZoneConfiguration" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-5" style="margin-bottom:0px;">
                        <strong>Zone Configuration</strong>
                    </div>
                    <div class="form-group col-md-7" style="margin-bottom:0px;">
                        <button name="btn_print" id="btn_print" title="PDF" onclick='ToPdf();' style="float: right;border: none;background: transparent;" disabled><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 18px; font-size: 20px; float: right;"></i></button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdFaculty","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdCourse","",".body_overlay","Faculty")','','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <?php select_course("","1","0","","form-control input-sm",$disabled,$ShowStudListFunc,'','','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <?php select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdExam","",".body_overlay","Branch")','','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <?php select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdZone","",".body_overlay","ZoneMaster")','','','','1'); ?>
                    </div>

                    <div class="col-md-4 form-group" id="TdZone">
                        <?php select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","Zone",'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#TdCenter","",".body_overlay","CenterMaster")','1',$AllId,$AllLabel,$IncludeCgCode,'zone_id','2',$NonAff_CgId); ?>
                    </div>

                    <div class="col-md-4 form-group" id="TdCenter">
                        <?php select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","Assign Center",'ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#SaveMsg","",".body_overlay","ShowSubList")','1',$AllId,$AllLabel,$IncludeCgCode,'center_id','2',$NonAff_CgId); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("ZoneConfigurationSave.php","#ZoneConfiguration","#SaveMsg","",".body_overlay","SaveZoneConfig")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                </div>
                </div>
            </div>
        </div>
        <div id="StudentMarksList" class="table_responsive">
        </div>
        <div id="SaveMsg" class="col-md-10 col-md-offset-1"></div>
        <input type="hidden" name="HidLoginId" id="HidLoginId" value="<?php echo $login_id; ?>"/>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>