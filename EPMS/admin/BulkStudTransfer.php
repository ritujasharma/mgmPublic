<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
table thead tr th {
    font-size:12px;
    padding:3px !important;
    padding-left:05px !important;
}
table tbody td {
    font-size:13px;
    padding:2px !important;
    padding-left:05px !important;
}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}

</style>
<script>
function AssignRightsDoThis()
{
    var checkboxes = document.getElementsByName('RgNos[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
        button.value = 'Deselect'
    }else{
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        button.value = 'Select All';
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

function ToPdf()
{
    document.getElementById("BulkStudTrans").target = "_blank";
    document.BulkStudTrans.action = "BulkStudTransferPdf.php";
    document.BulkStudTrans.submit();
}
</script>
</head>
<body>
<form method="post" name="BulkStudTrans" id="BulkStudTrans" autocomplete="off" class="form-group" target="_blank">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <strong>Bulk Student Transfer</strong>     
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("BulkStudTransferSave.php","#BulkStudTrans","#TdFaculty","",".body_overlay","ExamName");',"1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("BulkStudTransferSave.php","#BulkStudTrans","#TdCourse","",".body_overlay","Faculty")',"","","","1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("BulkStudTransferSave.php","#BulkStudTrans","#TdBranch","",".body_overlay","Branch")',"","","","1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("BulkStudTransferSave.php","#BulkStudTrans","#TdSourceCollege","",".body_overlay","SourceCollege")',"","1"); ?>
                    </div>

                    
                    <div class="col-md-4 form-group" id="TdSourceCollege">
                        <? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","Source College",'ajax_combo3("BulkStudTransferSave.php","#BulkStudTrans","#TdDestinationCollege","",".body_overlay","Destinationcollege")',"1","","","","SelSourceCollege");
                         ?>
                    </div>
                    
                    <div class="col-md-4 form-group" id="TdDestinationCollege">
                        <? select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","Destination College",'ajax_combo3("BulkStudTransferSave.php","#BulkStudTrans","#StudentAttendList","",".body_overlay","ShowStudList")',"1","","","","SelDestinationCollege");
                         ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("BulkStudTransferSave.php","#BulkStudTrans","#SaveMsg","",".body_overlay","TransferStudent")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');" value="Back">
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input formtarget="_blank" type="submit" name="printBtn" id="printBtn" value="Print" class="btn btn-primary btn-sm" style="width:100%;" onclick="return ToPdf();" />
                        </div>
                    </div>
                </div>
                <div class="row" id="TotalCount" style="display: none;">
                    <div class="form-group col-md-6 col-sm-12" id="TotalStudMsg" style="margin-bottom:0px; color:green;">
                        
                    </div>

                    <div class="form-group col-md-6 col-sm-12" id="VacantStudMsg" style="margin-bottom:0px; color:green;">
                        
                    </div>
                </div>
            </div>
        </div>
		<div id="SaveMsg"></div>
        <div id="StudentAttendList" class="table_responsive abc">
            
        </div>
    </div>
    <input type="hidden" name="rowcount" id="rowcount" />
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>