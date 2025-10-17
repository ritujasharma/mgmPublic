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
	<form method="post" name="AdmissionMom" id="AdmissionMom" autocomplete="off" enctype="multipart/form-data">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Create Admission Minutes of Meeting</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
						<div class="form-group col-md-2">
							<? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#SaveMsg","",".body_overlay","Session");',"1"); ?>
						</div>

						<div class="form-group col-md-2">
                            <?  SelectCodes($condition,"1","form-control input-sm","MeetType",'ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#DivAdmCommName","",".body_overlay","MeetType")',"1","Meeting Type",'ADMMET_TYP');  ?>
						</div>

                        <div class="form-group col-md-3" id="DivAdmCommName">
                        <?
                            $condition=" and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType'";
                            SelectBosFac($condition,'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#DivAgenda","",".body_overlay","AdmCommName")',"1","Admission Committee Name");
                            $condition="";
                        ?>
                        </div>

                        <div class="form-group col-md-3" id="DivAgenda">
                        <?
                            $condition=" and SnNo='$sel_session' and BosComTyp='3' and BosFacTyp='$MeetType' and BosFacChId='$BosFacChId'";
                            SelectBosFacAgenda($condition,"1",$required,$size,"form-control input-sm",$disabled,"AgendaId",'ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#ShowList","",".body_overlay","ShowList")',"1","Agenda Name");
                            $condition="";
                        ?>
                        </div>

                        <div class="form-group col-md-2">
                            <label>Date of Upload <span style="color:red">*</span></label>
                            <input type="date" class="form-control input-sm" name="MomDate" id="MomDate" onchange='ajax_combo3("CreateAdmissionMomSave.php","#AdmissionMom","#ShowList","",".body_overlay","ShowList")' />
                        </div>

                        <div class="form-group col-md-2">
                            <label>Upload Files <span style="color:red">*</span></label>
                            <input multiple type="file" class="form-control input-sm" name="MomFiles[]" id="MomFiles" />
                        </div>

                        <div class="form-group col-md-1">
                            <div style="margin-top:25px;">
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="width:100%;" onclick="return SaveMom()" />
                            </div>
                        </div>

                        <div class="form-group col-md-1">
                            <div style="margin-top:25px;">
                                <input class="btn btn-danger btn-sm" type="button" name="btn_back" id="btn_back" value="Back" style="width:100%;"/>
                            </div>
                        </div>
                    </div>
				</div>
			</div>
			<div id="ShowList" class="table-responsive abc"></div>
		</div>
		<div id="SaveMsg"></div>

        <div id="ModalView" class="modal fade" role="dialog">
            <div class="modal-dialog" style="left:auto !important; width:80% !important; height:70% !important; padding-top:0px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                        <h4 class="modal-title"><p id="Title" style="margin-bottom:0px;"></p></h4>
                    </div>
                    <div class="modal-body">
                        <embed scr="" id='Show' frameborder="0" width="100%" height="100%"/>
                    </div>
                </div>
            </div>
        </div>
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

        function SaveMom()
        {
            $.ajax({
                url: "CreateAdmissionMomSave.php?spcl_value=Save&del_id=",
                type: "POST",
                data:  new FormData($('#AdmissionMom')[0]),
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

        function DelMom(MomId)
        {
            $.confirm({
                icon: 'fa fa-trash',
                title: 'Delete',
                content: 'Are You Sure?',
                type: 'red',
                typeAnimated: true,
                buttons: {
                    yes: function () {
                        ajax_combo3('CreateAdmissionMomSave.php','#AdmissionMom','#SaveMsg','','.body_overlay','DeleteMom',MomId);
                    },
                    cancel: function () {
                    }
                }
            });
        }

        function SendEmail(MomId)
        {
            ajax_combo3('CreateAdmissionMomSave.php','#AdmissionMom','#SaveMsg','','.body_overlay','SendMail',MomId);
        }

        $(document).on("click", ".ModalDocumentViewer", function () {
            var Path = $(this).data('id');
            var DocumentName = $(this).data('prod-id');
            jQuery('embed#Show').attr('src', Path);
            $('p#Title').text(DocumentName)
        });
	</script>
</body>
</html>