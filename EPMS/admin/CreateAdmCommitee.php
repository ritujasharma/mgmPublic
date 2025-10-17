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
</head>
<body>
<form method="post" name="AdmComm" id="AdmComm" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Create Admission Committee </strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
					<div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","Session");',"1"); ?>
                    </div>
                    <div class="form-group col-md-2">
					<?
						//SelectAuthMeetType("CdType='ADMMEET_TYP'",'1','','','form-control input-sm',$disabled,'MeetType','ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","MeetType")',"1");
						SelectCodes($condition,"1","form-control input-sm","MeetType",'ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","MeetType")',"","Meeting Type",'ADMMET_TYP');
					?>
					</div>
					<div class="form-group col-md-3">
						<label id="LAdmCommName">Name of Admission Committee</label><span style="color:red"> *</span>
						<input type="text" class="form-control input-sm" name="AdmCommName" id="AdmCommName" />
					</div>
					<div class="form-group col-md-2">
						<label>From Date</label><span style="color:red"> *</span>
						<input type="date" class="form-control input-sm" name="AdmCommFrmDt" id="AdmCommFrmDt" />
					</div>
					<div class="form-group col-md-2">
						<label>To Date</label><span style="color:red"> *</span>
						<input type="date" class="form-control input-sm" name="AdmCommToDt" id="AdmCommToDt" />
					</div>
					<div class="form-group col-md-1">
						<div style="margin-top:25px;">
							<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","SaveAdmComm")' style="width:100%;"/>
						</div>
					</div>
				</div>
            </div>
        </div>
		
		<div id="AdmCommList" class="row"></div>
		
		<div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Add Admission Committee Members</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-3" id="DivAdmCommName">
					<?
						$condi = " and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType'";
						SelectBosFac($condi,'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#SaveMsg","",".body_overlay","AdmCommName")',"1","Admission Committee Name");
					?>
					</div>
					<div class="form-group col-md-4">
						<label>Search Teacher<span style="color:red"> *</span></label>
						<input type="text" class="form-control input-sm" name="TeacherSearch" id="TeacherSearch" />
					</div>
					<div class="form-group col-md-1">
						<div style="margin-top:25px;">
							<input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("CreateAdmCommiteeSave.php","#AdmComm","#AdmCommTList","",".body_overlay","BtnSearch")' style="width:100%;"/>
						</div>
					</div>
					<div class="form-group col-md-1">
						<div style="margin-top:25px;">
							<input class="btn btn-primary btn-sm" type="button" name="BtnPdf" id="BtnPdf" value="Pdf" onclick='GeneratePdf();' style="width:100%;" disabled/>
						</div>
					</div>
					<!--<div class="form-group col-md-1">
						<div style="margin-top:25px;">
							<input class="btn btn-primary btn-sm" type="button" name="BtnApprove" id="BtnApprove" value="Approve" onclick='ajax_combo3("CreateAdmCommiteeSave.php
","#AdmComm","#AdmCommTList","",".body_overlay","BtnApprove");' style="width:100%;" disabled/>
						</div>
					</div>-->
				</div>
				
				<div id="AdmCommTList" class="row"></div>
            </div>
        </div>

		<div id="AdmCommMemList" class="row"></div>
    </div>
	<div id="SaveMsg"></div>
	<input type="hidden" name="HidAdmCommChId" id="HidAdmCommChId" />
	<input type="hidden" name="HidCommiteeTyp" id="HidCommiteeTyp" value="3" />
</form>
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

function EditAdmComm(AdmCommChId)
{
	ajax_combo3('CreateAdmCommiteeSave.php','#AdmComm','#SaveMsg','','.body_overlay','EditAdmComm',AdmCommChId);
}

function DelAdmCommMem(AdmCommMemId)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('CreateAdmCommiteeSave.php','#AdmComm','#SaveMsg','','.body_overlay','DeleteAdmCommMember',AdmCommMemId);
			},
			cancel: function () {
			}
		}
	});
}

function GeneratePdf()
{
	$("#AdmComm").attr("target","_blank");
	$("#AdmComm").attr("action","CreateAdmCommMemPdf.php");
	$("#AdmComm").submit();
}
</script>
</body>
</html>