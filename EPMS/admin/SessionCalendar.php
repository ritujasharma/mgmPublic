<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
?>
<html>
<head>
<style type="text/css">
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .text-middle{ vertical-align: middle !important; }
    .Cts
    {
        border: 1px solid lightgray;
        padding: 2px;
        border-radius: 2px;
    }
</style>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="SessionCalendar" id="SessionCalendar" method="post" autocomplete="off">
		<div class="container-fluid">
			<div class="panel panel-default">
				<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Session Calendar</strong></div>
				<div class="panel-body" style="background-color:#eeeeee;">
					<div class="row">
                        <div class="col-md-2 form-group" id="td_session">
							<?php select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#td_esession","",".body_overlay","cts_session")','1'); ?>
						</div>
                        <div class="col-md-2 form-group" id="td_esession">
							<?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#td_faculty","",".body_overlay","cts_esession")','','1'); ?>
						</div>
                        <div class="form-group col-md-2" id="td_faculty">
                            <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#td_branch","",".body_overlay","ShowTbl")','','','','1'); ?>
                        </div>
                        <div class="col-md-2 form-group" id="DivCoLvl">
                            <?php select_level("","1",$required,$size,"form-control input-sm",'','','CourseLevel','','ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#ajax_response","",".body_overlay","CourseLevel");','1'); ?>
                        </div>
                        <div class="col-md-2 form-group" id="td_calender">
                            <?php select_session_calendar("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","ShowTbl")','1'); ?>
                        </div>
                        <div class="col-md-1">
                            <div style="padding-top:22px;">
                                <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("SessionCalendarSave.php","#SessionCalendar","#ShowTbl","",".body_overlay","SaveCalender")' style="width:100%;" />
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div style="padding-top:22px;">
                                <a href="univ_home.php" name="BtnBack" id="BtnBack" class="btn btn-danger btn-sm" style="width:100%;">Back</a>
                            </div>
                        </div>
					</div>
				</div>
			</div>
		</div>
        <div class="container-fluid" id="ShowTbl"> </div>
        <div id="ajax_response"></div>
	</form>
</body>
</html>