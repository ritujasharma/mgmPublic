<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
date_default_timezone_set('Asia/Kolkata');
$Today=date('Y-m-d');
$AdvtId=$_REQUEST['AdvtId'];
$SqlCtAdvtMaster="select * from ". TABLE_ADVERTISE ." where AdvtId='$AdvtId' limit 1";
$ResCtAdvtMaster=fexecute($SqlCtAdvtMaster);
$DataCtAdvtMaster=farray_fetch($ResCtAdvtMaster);
extract($DataCtAdvtMaster);
$sel_session=$SnNo;
$sel_college=$CgId;
$CoType=get_val("select CoType from CtCoType where CTypeId='$CgTypId' limit 1","CoType");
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
        $("#TdApprStat").hide();
        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });

    function RecruitMstrEdit(edit_id)
    {
        ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#UpdateMsg","",".body_overlay","RecruitMstrEdit",edit_id);
    }
    function RecruitMstrDel(del_id)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#UpdateMsg","",".body_overlay","RecruitMstrDel",del_id);
                },
                cancel: function () {
                }
            }
        });
        
    }
</script>
</head>
<body>
    <form method="post" name="RecruitmentMaster" id="RecruitmentMaster" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Define Recruitment Advertise</strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="col-md-2">
                            <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdSnNoResponse","",".body_overlay","Session")'); ?>
                        </div>
                        <div class="col-md-4" id="TdCollege">
                            <? 
                                $condition=" where CfCgAffTo='1' and CfCgAffStat in ('CA','PA')";
                                select_college("1","","","form-control input-sm",$disabled,$condition,$label,'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdCollegeType","",".body_overlay","College"); ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdDesignation","",".body_overlay","College2")');
                                $condition=""; 
                            ?>
                        </div>
                        <div class="col-md-2" id="TdCollegeType">
                            <label>College Type</label>
                            <input type="text" name="CgTypId" id="CgTypId" value="<?echo $CoType;?>" class="form-control input-sm" readonly />
                        </div>
                        <div class="col-md-4" id="TdDesignation">
                            <? 
                                $CfFcId=get_val("select CfFcId from Colleges where CgId='$sel_college' limit 1","CfFcId");
                                $condition=" and DesId in ( select DesId from CtAssignDesig where CfFacId='$CfFcId' )";
                                select_designation($condition,"1","","","form-control input-sm",$disabled,"Designation","DesigId","DesigId",'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdDesigResponse","",".body_overlay","Designation")');
                                $condition="";
                            ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-2" id="TdCasteCategory">
                            <? select_castecate("","1","","","form-control input-sm",$disabled,"CastId",'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdDesigResponse","",".body_overlay","CasteCate")'); ?>
                        </div>
                        <div class="col-md-2" id="TdNoOfPost">
                            <label>No. Of Posts</label>
                            <input type="text" name="PostCount" id="PostCount" class="form-control input-sm" />
                        </div>
                        <div class="col-md-4" id="TdPostType">
                            <? select_appoint("","1","","","form-control input-sm",$disabled,"Type Of Post","PostId","PostId",'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable")'); ?>
                        </div>
                        <div class="col-md-2" id="TdDeptLevel">
                            <? select_level("","1","","","form-control input-sm",$disabled,"Department Level","DeptLvlId","DeptLvlId",'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdDepartment","",".body_overlay","DeptLevel")'); ?>
                        </div>
                        <div class="col-md-2" id="TdDepartment">
                            <?
                                //$condition=" where DeptFac='$CfFcId' and DeptUgPg='$DeptLvlId'";
                                select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdSubject","",".body_overlay","Department"); ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable")',"DeptId","DeptId");
                                $condition="";
                            ?>
                        </div>
                    </div>

                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-4" id="TdSubject">
                            <?
                                //$condition=" where CfFacId='$CfFcId' and DeptLvl='$DeptLvlId' and DeptId='$DeptId' and IsActive='1'";
                                acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable")',"Subject","EsId","EsId");
                                $condition="";
                            ?>
                        </div>
                        <!-- <div class="col-md-2" id="TdInterviewDt">
                            <label>Interview Date</label>
                            <input type="date" name="IntrvDt" id="IntrvDt" class="form-control input-sm" min="<?echo $Today;?>" onchange='ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#TdRecruitList","",".body_overlay","RecruitTable")' value="<? //echo $IntrvDt;?>" />
                        </div> -->
                        <div class="col-md-2" id="TdApprStat">
                            <? select_yesno("Approve Status","AprovStat","AprovStat",$disabled); ?>
                        </div>
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <button type="button" name="BtnSave" id="BtnSave" class="btn btn-primary btn-sm" onclick='ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#SaveMsg","",".body_overlay","BtnSave")' style="width:100%;">Save</button>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('AdvertiseMaster.php');">Back</button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div style="margin-top:25px;">
                                <button style="width:100%;" class="btn btn-primary btn-sm" type="button" name="BtnApprove" id="BtnApprove" onclick='ajax_combo3("RecruitmentMasterSave.php","#RecruitmentMaster","#SaveMsg","",".body_overlay","BtnApprove")'>Approve Advertisement</button>
                            </div>
                        </div>
                    </div>
                    <div id="TdSnNoResponse"></div>
                    <div id="TdDesigResponse"></div>
                    <div id="SaveMsg"></div>
                    <div id="UpdateMsg"></div>
                </div>
            </div>
            <?
                $HtmlEleArray=['sel_session','sel_college','CgTypId','IntrvDt'];
                $PhpArray=['SnNo','CgId','CoType','IntrvDt'];
                foreach($PhpArray as $key => $Value)
                {
                    ?><script>$("#<? echo $HtmlEleArray[$key];?>").val("<? echo $$Value; ?>");</script><?
                }
                $ArrayDisable=['sel_session','sel_college','IntrvDt'];
                foreach($ArrayDisable as $Element)
                {
                    ?><script>$("#<?echo $Element;?>").prop('disabled',true);</script><?
                }
            ?>
            <div class="abc" id="TdRecruitList" class="table-responsive">
                <? require("RecruitmentMasterTbl.php"); ?>
            </div>
        </div>
        <input type="hidden" name="AdvtId" id="AdvtId" value="<?echo $AdvtId;?>" />
    </form>
    <?
        $CountRecruit=get_val("select RecId from ". TABLE_RECRUIT ." where AdvtId='$AdvtId' limit 1","RecId");
        if($CountRecruit==""){
            ?><script>$("#BtnApprove").prop('disabled',true);</script><?
        }
        if($AprovStat=="Y")
        {
            $ArrayDisable=['BtnSave','BtnApprove'];
            foreach($ArrayDisable as $Element)
            {
                ?><script>$("#<?echo $Element;?>").prop('disabled',true);</script><?
            }
        }
    ?>
</body>
</html>
