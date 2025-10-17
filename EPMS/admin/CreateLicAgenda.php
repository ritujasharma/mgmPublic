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
	<form method="post" name="LicAgenda" id="LicAgenda" autocomplete="off" enctype="multipart/form-data">
		<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
					<div class="row">
						<div class="form-group col-md-12" style="margin-bottom:0px;">
							<strong>Create LIC Agenda</strong>
						</div>
					</div>
				</div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
                        <div class="form-group col-md-3">
                            <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CreateLicAgendaSave.php","#LicAgenda","#SaveMsg","",".body_overlay","Session");');
                            ?>
                        </div>    
                        <div class="form-group col-md-3">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CreateLicAgendaSave.php","#LicAgenda", "#DivCollege", "", ".body_overlay", "Faculty")');
                            ?>
                        </div>
                        <div class="form-group col-md-3" id="DivCollege">
                            <?
                            select_college("1","","","form-control input-sm",$disabled," where CfFcId='$sel_faculty' and  CfCgAffTo='1' and CfCgAffStat='CA'","","ajax_combo3('CreateLicAgendaSave.php','#LicAgenda','#SaveMsg','','.body_overlay', 
                                'College')");
                            ?>
                        </div>
                        <div class="form-group col-md-3" id="DivMeetType">
                            <?SelectCodes("","1","form-control input-sm","MeetType",'ajax_combo3("CreateLicAgendaSave.php","#LicAgenda","#LicName","",".body_overlay","MeetType")',"","Meeting Type",'LMEET_TYP');?>
                        </div> 
                        <div class="form-group col-md-3" id="LicName">
                            <?
                            SelectLic("  and SnNo='$sel_session' and FacId ='$sel_faculty' and CgId='$sel_college' and LicTyp='$MeetType' ","1","","","form-control input-sm",$disabled,"LicChId",'ajax_combo3("CreateLicAgendaSave.php", "#LicAgenda","#SaveMsg", "", ".body_overlay","LicName")');
                            ?>
                        </div> 
                        <div class="form-group col-md-3">
                            <label>Meeting Date</label><span style="color:red"> *</span>
                            <input type="date" class="form-control input-sm" name="AgendaDate" id="AgendaDate" />
                        </div>
                        <div class="form-group col-md-3">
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
        </div>
        <div id="SaveMsg"></div>
        <div id="LicAgendaTbl" class="row"></div>
        <input type="text" name="HidAgendaId" id="HidAgendaId" />
    </form>
    <script type="text/javascript">
    	function SaveAgenda()
        {
            $.ajax({
                url: "CreateLicAgendaSave.php?spcl_value=SaveLicAgenda&del_id=",
                type: "POST",
                data:  new FormData($('#LicAgenda')[0]),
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
        	/*$.ajax({
        		url: "CreateLicAgendaSave.php?spcl_value=EditLicAgenda&del_id="AgendaId,
                type: "POST",
                data:  new FormData($('#LicAgenda')[0]),
                beforeSend: function() {
                    $('.body_overlay').show();
                },
                contentType: false,
                processData:false,
                success: function(response) {
                    $('#SaveMsg').html(response);
                    $('.body_overlay').hide();
                }	
        	});*/

            ajax_combo3('CreateLicAgendaSave.php','#LicAgenda','#SaveMsg','','.body_overlay','EditLicAgenda',AgendaId);
        }

         function UpdateAgenda()
        {
            $.ajax({
                url: "CreateLicAgendaSave.php?spcl_value=UpdateLicAgenda&del_id=",
                type: "POST",
                data:  new FormData($('#LicAgenda')[0]),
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
                        ajax_combo3('CreateLicAgendaSave.php','#LicAgenda','#SaveMsg','','.body_overlay','DeleteLicAgenda',AgendaId);
                    },
                    cancel: function () {
                    }
                }
            });
        }

        function SendEmail(AgendaId)
        {
            ajax_combo3('CreateLicAgendaSave.php','#LicAgenda','#SaveMsg','','.body_overlay','SendMail',AgendaId);
        }
    </script>
</body>
</html>