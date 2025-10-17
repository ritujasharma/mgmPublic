<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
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
    .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    .color-red{ color: red !important; }
</style>
<script>
function AssignRightsDoThis()
{
	var checkboxes = document.getElementsByName('ApprovStud[]');
	var button = document.getElementById('toggle');

	if(button.value == 'Select All'){
		button.value = 'Deselect All';
		for (var i in checkboxes){
			checkboxes[i].checked = 'FALSE';
		}
	}
	else{
		button.value = 'Select All';
		for (var i in checkboxes){
			checkboxes[i].checked = '';
		}
	}
}

function getresult(Url,FormId,ResponseId,LoaderClass) {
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
</script>
</head>
<body>
<form method="post" name="MessageBoradcast" id="MessageBoradcast" autocomplete="off" class="form-group" action="MarksDashboardNExcel.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Message Broadcast</strong>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-2 form-group" id="DivFeeFormType">
                    <?php SelectCodes($condition,"","form-control input-sm","FeeFormType",'',"1","Stage For Broadcast","MsgBroad",""); ?>
                    </div>
                    <div class="col-md-2 form-group" id="td_session">
                        <?php SelectMasterLevel("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#UtilitySpace","",".body_overlay","MasterLevel")','Broadcast Level',"LevelMaster",$Value); ?>
                    </div>
                    <div class="form-group col-md-2">
                        <?php select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdExmName","",".body_overlay","Session");',"1"); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <?php select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <?php select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <?php select_course(" and CfFcId=0","1","0","","form-control input-sm",$disabled,$ShowStudListFunc); ?>
                    </div>

                    <?if($_SESSION['CgId']==""){?>
                    <div class="col-md-4 form-group" id="TdCollege">
						<?php select_college("1","","","form-control input-sm chosen",$disabled," where CgId='0'","",'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdBranch","",".body_overlay","Course2")',"","","1"); ?>
                    </div>
                    <?}?>
                    <div class="form-group col-md-2" id="TdBranch">
                        <?php select_branch("1","0","","form-control input-sm",$disabled,' and CfBrId=0','ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>
                    <div class="form-group col-md-2" id="TdExam">
                        <?php select_exam("1","0","","form-control input-sm",$disabled,' and EmId=0','ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#TdSubject","",".body_overlay","Exam")'); ?>
                    </div>
                    <div class="col-md-2 form-group" id="td_template">
                        <?php SelectBroadcastTemplate("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#UtilitySpace","",".body_overlay","ShowInfo")','Broadcast Template',"BroadCastId",$Value); ?>
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Send Message"  onclick='ajax_combo3("MessageBroadcastSave.php","#MessageBoradcast","#SaveMsg","",".body_overlay","SendMessage");' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-1">
                        <div style="margin-top:25px;">
                            <input style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('univ_home.php');" value="Back" data-toggle="modal" data-target="#myModal3">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="UtilitySpace" class="table_responsive abc">
    </div>
    <div id="SaveMsg"></div>
</form>
</body>
</html>
<!-- Menu Query : 
INSERT INTO `menu` (`menu_id`, `menu_caption`, `is_heading`, `menu_action`, `menu_order`, `heading_order`, `module`, `related_pages`, `menu_stat`, `Quick_access`, `menu_icon`, `menu_color`) VALUES (NULL, 'Message Broadcast', '36', 'MessageBroadcast.php', '204', '204', '', '', '1', '', 'fa fa-file', '#f663c0');

INSERT INTO `menu` (`menu_id`, `menu_caption`, `is_heading`, `menu_action`, `menu_order`, `heading_order`, `module`, `related_pages`, `menu_stat`, `Quick_access`, `menu_icon`, `menu_color`) VALUES (NULL, 'Message Draft Configuration', '36', 'MessageBroadcastConfig.php', '205', '205', '', '', '1', '', 'fa fa-file', '#f663c0');

INSERT INTO `menu` (`menu_id`, `menu_caption`, `is_heading`, `menu_action`, `menu_order`, `heading_order`, `module`, `related_pages`, `menu_stat`, `Quick_access`, `menu_icon`, `menu_color`) VALUES ('0', 'Message Broadcast Log', '36', 'MessageBroadcastLog.php', '206', '206', '', '', '1', '', 'fa fa-file', '#f663c0');

INSERT INTO `codes` (`AutoId`, `CdType`, `CdCode`, `CdDesc`, `CdSeq`, `CdId`, `CdSpFlag`) VALUES (NULL, 'MsgBroad', 'R', 'Candidate Registration', '1', '1', '0');
INSERT INTO `codes` (`AutoId`, `CdType`, `CdCode`, `CdDesc`, `CdSeq`, `CdId`, `CdSpFlag`) VALUES (NULL, 'MsgBroad', 'A', 'Admission Form', '2', '2', '1');
INSERT INTO `codes` (`AutoId`, `CdType`, `CdCode`, `CdDesc`, `CdSeq`, `CdId`, `CdSpFlag`) VALUES (NULL, 'MsgBroad', 'E', 'Examination Form', '3', '3', '3');
INSERT INTO `codes` (`AutoId`, `CdType`, `CdCode`, `CdDesc`, `CdSeq`, `CdId`, `CdSpFlag`) VALUES (NULL, 'MsgBroad', 'H', 'Hallticket', '4', '4', '5');
INSERT INTO `codes` (`AutoId`, `CdType`, `CdCode`, `CdDesc`, `CdSeq`, `CdId`, `CdSpFlag`) VALUES (NULL, 'MsgBroad', 'RSP', 'Result Processed', '5', '5', '5');

CREATE TABLE IF NOT EXISTS `BroadcastInformationLog` (
  `LogId` int(11) NOT NULL AUTO_INCREMENT,
  `BroadCastId` int(11) DEFAULT NULL,
  `BroadCastTo` longtext,
  `BroadCastTime` datetime DEFAULT NULL,
  `BroadCastBy` int(11) DEFAULT NULL,
  PRIMARY KEY (`LogId`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;

CREATE TABLE IF NOT EXISTS `BroadcastInformation` (
  `BroadCastId` int(11) NOT NULL AUTO_INCREMENT,
  `BroadCastTemplate` varchar(200) DEFAULT NULL,
  `BroadCastData` longtext,
  `EntryActive` tinyint(1) DEFAULT NULL,
  `EntryStat` tinyint(1) DEFAULT NULL,
  `EntryBy` int(11) DEFAULT NULL,
  `EntryTime` datetime DEFAULT NULL,
  PRIMARY KEY (`BroadCastId`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=1 ;
-->