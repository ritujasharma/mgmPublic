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
<form method="post" name="BosFac" id="BosFac" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Create BOS / Faculty / 32-5 (A)</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
					<div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("CreateBosFacSave.php","#BosFac","#SaveMsg","",".body_overlay","Session");',"1"); ?>
                    </div>
                    <div class="form-group col-md-2">
					<?
						SelectAuthMeetType("",'1','','','form-control input-sm',$disabled,'MeetType','ajax_combo3("CreateBosFacSave.php","#BosFac","#SaveMsg","",".body_overlay","MeetType")',"1");
					?>
					</div>
					<div class="form-group col-md-3">
						<label id="LBosFacName">BOS / Faculty Name</label><span style="color:red"> *</span>
						<input type="text" class="form-control input-sm" name="BosFacName" id="BosFacName" />
					</div>
					<div class="form-group col-md-3" id="dept">
						<?
							select_dept($condition,$refresh,"1",$size,"form-control input-sm",$disabled,$onclick,$name,$value,"1");
						?>
					</div>
					<div class="form-group col-md-2">
						<label>From Date</label><span style="color:red"> *</span>
						<input type="date" class="form-control input-sm" name="BosFacFrmDt" id="BosFacFrmDt" />
					</div>
					<div class="form-group col-md-2">
						<label>To Date</label>
						<span style="color:red"> *</span>
						<input type="date" class="form-control input-sm" name="BosFacToDt" id="BosFacToDt" />
					</div>
					<div class="form-group col-md-1">
						<div style="margin-top:25px;">
							<input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("CreateBosFacSave.php","#BosFac","#SaveMsg","",".body_overlay","SaveBosFac")' style="width:100%;"/>
						</div>
					</div>
					<div class="col-md-1">
                     	<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                	</div>
				</div>
            </div>
        </div>
		
		<div id="BosFacList" class="row"></div>
		
		<div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;
            							padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" 
                    style="margin-bottom:0px;">
                        <strong>Add BOS / Faculty Members / 32-5 (A)</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2" id="DivBosFacName">
					<?
						SelectBosFac(" and SnNo='$sel_session' and BosFacTyp='$MeetType'",'1','','','form-control input-sm',$disabled,'BosFacChId','ajax_combo3("CreateBosFacSave.php","#BosFac","#SaveMsg","",".body_overlay","BosFacName")',"1");
					?>
					</div>
					<div class="form-group col-md-4">
						<label>Search Teacher<span style="color:red"> *</span></label>
						<input type="text" class="form-control input-sm" name="TeacherSearch" id="TeacherSearch" />
					</div>
					<div class="form-group col-md-1">
						<div style="margin-top:25px;">
							<input class="btn btn-primary btn-sm" type="button" name="BtnSearch" id="BtnSearch" value="Search" onclick='ajax_combo3("CreateBosFacSave.php","#BosFac","#BosFacTList","",".body_overlay","BtnSearch")' style="width:100%;"/>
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
				
				<div id="BosFacTList" class="row"></div>
            </div>
        </div>

		<div id="BosFacMemList" class="row"></div>
    </div>
	<div id="SaveMsg"></div>
	<input type="hidden" name="HidBosFacChId" id="HidBosFacChId" />
</form>
<script>
$("#dept").hide();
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

function EditBosFac(BosFacChId)
{
	ajax_combo3('CreateBosFacSave.php','#BosFac','#SaveMsg','','.body_overlay','EditBosFac',BosFacChId);
}

function DelBosFacMem(BosFacMemId)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('CreateBosFacSave.php','#BosFac','#SaveMsg','','.body_overlay','DeleteBosFacMember',BosFacMemId);
			},
			cancel: function () {
			}
		}
	});
}

function GeneratePdf()
{
	$("#BosFac").attr("target","_blank");
	$("#BosFac").attr("action","CreateBosFacMemPdf.php");
	$("#BosFac").submit();
}
</script>
</body>
</html>