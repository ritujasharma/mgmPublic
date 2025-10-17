<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$Today=date('Y-m-d');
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
<script>
    $(document).ready(function(){
        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });

    function AdvertiseMstrEdit(edit_id)
    {
        ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#UpdateMsg","",".body_overlay","AdvertiseMstrEdit",edit_id);
    }
    function AdvertiseMstrDel(del_id)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#UpdateMsg","",".body_overlay","AdvertiseMstrDel",del_id);
                },
                cancel: function () {
                }
            }
        });
    }
</script>
</head>
<body>
    <form method="post" name="AdvertiseMaster" id="AdvertiseMaster" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Define Advertise</strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="col-md-2">
                            <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdCollege","",".body_overlay","Session")'); ?>
                        </div>
                        <div class="col-md-4" id="TdCollege">
                            <? 
                                $condition=" where CfCgAffTo='1' and CfCgAffStat in ('CA','PA')";
                                select_college("1","","","form-control input-sm",$disabled,$condition,$label,'ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdCollegeType","",".body_overlay","College");');
                                $condition=""; 
                            ?>
                        </div>
                        <div class="col-md-2" id="TdCollegeType">
                            <label>College Type</label>
                            <input type="text" name="CgTypId" id="CgTypId" class="form-control input-sm" readonly />
                        </div>
                        <div class="col-md-2" id="TdInterviewDt">
                            <label>Interview Date</label>
                            <?
                                $sql="select DATE_FORMAT(IntrvDt, '%d-%m-%Y') as IntrvDts, IntrvDt from CtAdvtMaster where SnNo in ( select distinct(SnNo) from CtAdvtMaster where CgId='$sel_college' ) and CgId='$sel_college' and IntrvDt!=''";
                                sel_property("IntrvDt",$sql,"IntrvDt","IntrvDts",$IntrvDt,'1',$required,$size,"form-control input-sm",$disabled,'ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdAdvertiseList","",".body_overlay","AdvertiseTable")'); 
                            ?>
                        </div>
                        <!-- <div class="col-md-2" id="TdInterviewDt">
                            <label>Interview Date</label>
                            <input type="date" name="IntrvDt" id="IntrvDt" class="form-control input-sm" min="<?//echo $Today;?>" onchange='ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#TdAdvertiseList","",".body_overlay","AdvertiseTable")' />
                        </div> -->
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <button type="button" name="BtnSave" id="BtnSave" class="btn btn-primary btn-sm" onclick='ajax_combo3("AdvertiseMasterSave.php","#AdvertiseMaster","#SaveMsg","",".body_overlay","BtnSave")' style="width:100%;">Save</button>
                            </div>
                        </div>
                        
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');">Back</button>
                            </div>
                        </div>
                    </div>
                    <div id="TdSnNoResponse"></div>
                    <div id="SaveMsg"></div>
                    <div id="UpdateMsg"></div>
                </div>
            </div>
            <div class="abc" id="TdAdvertiseList" class="table-responsive"></div>
        </div>
    </form>
</body>
</html>