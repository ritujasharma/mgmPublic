<?
$ShowHeader='1';
$ShowFooter='1';
require("../shared/shared_files.php");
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
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
</head>
<body>
    <form method="post" name="Lic" id="Lic" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Create LIC</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","Session");'); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <?select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CreateLicSave.php","#Lic","#DivCollege","",".body_overlay","Faculty")');?>
                    </div>
                    <div class="form-group col-md-3" id="DivCollege">
                        <?select_college("1","","","form-control input-sm chosen",$disabled," where CfFcId='$sel_faculty' and  CfCgAffTo='1' and CfCgAffStat='CA'","",'ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","College");');?>
                    </div>
                    <div class="form-group col-md-2" id="DivMeetType">
                        <?SelectCodes($condition,"1","form-control input-sm","MeetType",'ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","MeetType")',"","Meeting Type",'LMEET_TYP');?>
                    </div>
                    <div class="form-group col-md-3">
                        <label id="LLicName">LIC / Impact Assessment Name</label>
                        <input type="text" class="form-control input-sm" name="LicName" id="LicName" />
                    </div>
                    <div class="form-group col-md-2">
                        <label>From Date</label>
                        <input type="date" class="form-control input-sm" name="LicFrmDt" id="LicFrmDt" />
                    </div>
                    <div class="form-group col-md-2">
                        <label>To Date</label>
                        <input type="date" class="form-control input-sm" name="LicToDt" id="LicToDt" />
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","SaveLic")' style="width:100%;"/>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="LicList" class="row"></div>

        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Add LIC / Impact Assessment Members</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-3" id="DivLicName">
                    <?
                        SelectLic(" and SnNo='$sel_session' and FacId ='$sel_faculty' and CgId='$sel_college' and LicTyp='$MeetType' ",'1','','','form-control input-sm',$disabled,'LicChId','ajax_combo3("CreateLicSave.php","#Lic","#SaveMsg","",".body_overlay","LicName")',$compl);
                    ?>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Search Teacher</label>
                        <input type="text" class="form-control input-sm" name="TeacherSearch" id="TeacherSearch" />
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("CreateLicSave.php","#Lic","#LicTList","",".body_overlay","BtnSearch")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnPdf" id="BtnPdf" value="Pdf" onclick='GeneratePdf();' style="width:100%;" disabled/>
                        </div>
                    </div>
                    <!--<div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input class="btn btn-primary btn-sm" type="button" name="BtnApprove" id="BtnApprove" value="Approve" onclick='ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacTList","",".body_overlay","BtnApprove");' style="width:100%;" disabled/>
                        </div>
                    </div>-->
                </div>
                
                <div id="LicTList" class="row"></div>
            </div>
        </div>

        <div id="LicMemList" class="row"></div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="HidLicChId" id="HidLicChId" />
    </div>
    </form>
<script type="text/javascript">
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
    function DelLicMem(LicMemId)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3('CreateLicSave.php','#Lic','#SaveMsg','','.body_overlay','DeleteLicMember',LicMemId);
                },
                cancel: function () {
                }
            }
        });
    }

    function EditLic(LicChId)
	{
		ajax_combo3('CreateLicSave.php','#Lic','#SaveMsg','','.body_overlay','EditLic',LicChId);
	}

    function GeneratePdf()
    {
        $("#Lic").attr("target","_blank");
        $("#Lic").attr("action","CreateLicMemPdf.php");
        $("#Lic").submit();
    }
</script>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>