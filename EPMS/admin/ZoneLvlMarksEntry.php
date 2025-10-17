<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$ZoneId=$_SESSION['ZoneId'];
$login_id=$_SESSION['login_id'];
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

function ToPdf()
{
    document.getElementById("ZoneLvlMarksEntry").target = "_blank";
    document.ZoneLvlMarksEntry.action = "ZoneLvlMarksEntryPdf.php";
    document.ZoneLvlMarksEntry.submit();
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
                        <strong>Zone Level Marks Entry</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("ZoneLvlMarksEntrySave.php","#ZoneLvlMarksEntry","#TdExmName","",".body_overlay","Session");','1'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("ZoneLvlMarksEntrySave.php","#ZoneLvlMarksEntry","#MarksEntryData","",".body_overlay","ExamName")','','1'); ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Search" onclick='ajax_combo3("ZoneLvlMarksEntrySave.php","#ZoneLvlMarksEntry","#MarksEntryData","",".body_overlay","FetchMarksData")' style="margin-top:25px; width:100%;" />
                    </div>

                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <div id="MarksEntryData" class="table_responsive abc">
        </div>
    </div>
    <input type="hidden" name="rowcount" id="rowcount" />
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>