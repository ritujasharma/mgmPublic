<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    $ShowHeader='1';
    $ShowFooter='1';
    require_once("../shared/shared_files.php");
    ?>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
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
        .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
        .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    </style>
</head>
<body onload="return disable();">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="DataSync" id="DataSync" method="post" autocomplete="off">
	<div class="container-fluid">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Data Synchronization</b></div>
			<div class="panel-body" style="background-color:#EEEEEE;">
				<div class="col-md-12" >
					<div class="form-group col-md-2">
						<label>Synchronize</label>
                        <select name="RequestFor" id="RequestFor" class="form-control input-sm">
                            <option value="">Select</option>
                            <option value="Faculty">Faculty Master</option>
                            <option value="Courses">Course Master</option>
                            <option value="branch">Branch Master</option>
                            <option value="Exams">Exam Master</option>
                            <option value="ExamSub">Subject Master</option>
                            <option value="TeacherProfile">Teacher / Examiner Data</option>
                        </select>
					</div>
					<div class="form-group col-md-2" style="margin-top:22px;">
                        <button class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='ajax_combo3("OnscreenApiFetchSave.php","#DataSync","#SyncMessage","",".body_overlay","DataSync")' title="Click here to assign...!" >Sychronize Data</button>
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
                    </div>
				</div>
			</div>
		</div>
		<div class="" id="SyncMessage">
		</div>
	</div>
</form>
</body>
</html>