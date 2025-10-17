<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if(!$_SESSION['CgId'])
{
	header("Location: ../index.php");
	echo "<script type='text/javascript'>window.location.href = '../index.php';</script>";
	exit();
}
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
date_default_timezone_set('Asia/Kolkata');
$Today=date('Y-m-d');
$AdvtId=$_REQUEST['AdvtId'];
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
        $("#myInput").on("keyup", function() {
            var value = $(this).val().toLowerCase();
            $("#myTable tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });
    });

    function EditRepresentative(edit_id)
    {
        ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#SaveMsg","",".body_overlay","RepresentativeMstrEdit",edit_id);
    }

    function DelRepresentative(del_id)
    {
        $.confirm({
            icon: 'fa fa-trash',
            title: 'Delete',
            content: 'Are You Sure?',
            type: 'red',
            typeAnimated: true,
            buttons: {
                yes: function () {
                    ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#SaveMsg","",".body_overlay","RepresentativeMstrDel",del_id);
                },
                cancel: function () {
                }
            }
        });
    }
</script>
</head>
<body>
    <form method="post" name="EnrollRepresentative" id="EnrollRepresentative" autocomplete="off">
        <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Selection Commmittee Members List</strong></div>
                <div class="panel-body" style="background-color:#eeeeee;">
                    <div class="row">
                        <div class="col-md-3" id="TdComitPost">
                            <? 
                                $condition=" and MemberType='C'";
                                sel_intrviw_comit("1","","form-control input-sm",$disabled,$condition,'ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#TdMemberList","",".body_overlay","RepresentativeTable")',"Panel Representative","MemberId","MemberId");
                                $condition=""; 
                            ?>
                        </div>
                        <div class="col-md-2" id="TdFName">
                            <label>First Name</label>
                            <input type="text" name="FirstName" id="FirstName" value="<?echo $FirstName;?>" class="form-control input-sm" />
                        </div>
                        <div class="col-md-2" id="TdMName">
                            <label>Middle Name</label>
                            <input type="text" name="MidlName" id="MidlName" value="<?echo $MidlName;?>" class="form-control input-sm" />
                        </div>
                        <div class="col-md-2" id="TdLName">
                            <label>Last Name</label>
                            <input type="text" name="LastName" id="LastName" value="<?echo $LastName;?>" class="form-control input-sm" />
                        </div>
                        <div class="col-md-3" id="TdEmail">
                            <label>Email Id</label>
                            <input type="email" name="RepEmail" id="RepEmail" value="<?echo $RepEmail;?>" class="form-control input-sm" />
                        </div>
                        
                    </div>

                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-2" id="TdMobNo">
                            <label>Mobile No.</label>
                            <input type="text" name="RepMobNo" id="RepMobNo" value="<?echo $RepMobNo;?>" class="form-control input-sm" />
                        </div>
                        <div class="col-md-8" id="TdMobNo">
                            <label>Address</label>
                            <input type="text" name="RepAdrs" id="RepAdrs" value="<?echo $RepAdrs;?>" class="form-control input-sm" />
                        </div>
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <button type="button" name="BtnSave" id="BtnSave" class="btn btn-primary btn-sm" onclick='ajax_combo3("EnrollIntrviwComitSave.php","#EnrollRepresentative","#SaveMsg","",".body_overlay","BtnSave")' style="width:100%;">Save</button>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div style="margin-top:25px;">
                                <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('ApprovAdvtList.php');">Back</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="abc" id="TdMemberList" class="table-responsive">
                <? require("EnrollIntrviwComitTbl.php"); ?>
            </div>
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="AdvtId" id="AdvtId" value="<?echo $AdvtId;?>" />
    </form>
</body>
</html>