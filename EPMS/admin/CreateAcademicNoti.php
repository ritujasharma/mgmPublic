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
	<form method="post" name="AcadNoti" id="AcadNoti" autocomplete="off" enctype="multipart/form-data">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Create Admission Agenda</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="form-group col-md-2">
							<? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#SaveMsg","",".body_overlay","Session");',"1"); ?>
						</div>
						<div class="form-group col-md-2">
						<?
							SelectCodes($condition,"1","form-control input-sm","MeetType",'ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#DivAdmCommName","",".body_overlay","MeetType")',"","Meeting Type",'ADMMET_TYP');
						?>
						</div>
                        <div class="form-group col-md-4" id="DivAdmCommName">
                        <?
                            $condi = " and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType'";
                            SelectBosFac($condi,'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateAcademicNotiSave.php","#AcadNoti","#SaveMsg","",".body_overlay","AdmCommName")',"1","Admission Committee Name");
                        ?>
                        </div>
                        <div class="form-group col-md-2">
                            <label>Meeting Date</label><span style="color:red"> *</span>
                            <input type="date" class="form-control input-sm" name="AgendaDate" id="AgendaDate" />
                        </div>
                        <div class="form-group col-md-2">
                            <label>Meeting Time</label><span style="color:red"> *</span>
                            <input type="time" class="form-control input-sm" name="AgendaTime" id="AgendaTime" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-10">
                            <label>Agenda Title</label><span style="color:red"> *</span>
                            <input type="text" class="form-control input-sm" name="AgendaTitle" id="AgendaTitle" />
                        </div>
                        <div class="form-group col-md-2">
                            <label>Agenda File</label><span style="color:red"> *</span>
                            <input type="file" class="form-control input-sm" name="AgendaFile" id="AgendaFile" />
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Agenda Description</label><span style="color:red"> *</span>
                            <textarea class="form-control input-sm" name="AgendaDesc" id="AgendaDesc" rows="5"></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Meeting Venue</label><span style="color:red"> *</span>
                            <textarea class="form-control input-sm" name="AgendaVenue" id="AgendaVenue" rows="5"></textarea>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-1 col-md-offset-5">
                            <div style="margin-top:25px;">
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='return SaveAgenda();' style="width:100%;"/>
                            </div>
                        </div>
                        <div class="form-group col-md-1">
                            <div style="margin-top:25px;">
                                <input class="btn btn-danger btn-sm" type="button" name="btn_save" id="btn_save" value="Back" style="width:100%;"/>
                            </div>
                        </div>
					</div>
				</div>
			</div>
			<div id="AcadNotiAgendaTbl" class="row"></div>
		</div>
		<div id="SaveMsg"></div>
        <input type="hidden" name="HidAgendaId" id="HidAgendaId" />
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

        function SaveAgenda()
        {
            $.ajax({
                url: "CreateAcademicNotiSave.php?spcl_value=SaveAcadNotiAgenda&del_id=",
                type: "POST",
                data:  new FormData($('#AcadNoti')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
                    $('#SaveMsg').html(response);
                    $('.body_overlay').hide();
                }	        
            });
        }

        function UpdateAgenda()
        {
            $.ajax({
                url: "CreateAcademicNotiSave.php?spcl_value=UpdateAcadNoti&del_id=",
                type: "POST",
                data:  new FormData($('#AcadNoti')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
                    $('#SaveMsg').html(response);
                    $('.body_overlay').hide();
                }	        
            });
        }

        function EditAgenda(AgendaId)
        {
            ajax_combo3('CreateAcademicNotiSave.php','#AcadNoti','#SaveMsg','','.body_overlay','EditAgenda',AgendaId);
        }

        function DelAgenda(AgendaId)
        {
            $.confirm({
                icon: 'fa fa-trash',
                title: 'Delete',
                content: 'Are You Sure?',
                type: 'red',
                typeAnimated: true,
                buttons: {
                    yes: function () {
                        ajax_combo3('CreateAcademicNotiSave.php','#AcadNoti','#SaveMsg','','.body_overlay','DeleteAgenda',AgendaId);
                    },
                    cancel: function () {
                    }
                }
            });
        }

        function SendEmail(AgendaId)
        {
            ajax_combo3('CreateAcademicNotiSave.php','#AcadNoti','#SaveMsg','','.body_overlay','SendMail',AgendaId);
        }
	</script>
</body>
</html>