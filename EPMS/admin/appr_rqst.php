<?php 
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$mode=$_REQUEST['mode'];
$ReqstNo=$_REQUEST['ReqstNo'];

$sql_TeacherChange="select * from TeacherChange where ReqstNo='$ReqstNo' limit 1";
$res_TeacherChange=fexecute($sql_TeacherChange);
$data_TC=farray_fetch($res_TeacherChange);

$ReqstNo=$data_TC['ReqstNo'];
$ReqstFor=$data_TC['ReqstFor'];
$ReqstChange=$data_TC['ReqstChange'];
$FieldType=get_val("select FieldType from CtChngReqstField where Id='$ReqstFor' limit 1","FieldType");
$FieldName=get_val("select FieldName from CtChngReqstField where Id='$ReqstFor' limit 1","FieldName");
if($FieldType=="Select"){
    $sql_CtChngReqstField="select FtchTblName, FtchTblIdCol, FtchTblDispCol from CtChngReqstField where Id='$ReqstFor' limit 1";
    $res_CtChngReqstField=fexecute($sql_CtChngReqstField);
    $data_CtChngReqstField=farray_fetch($res_CtChngReqstField);
    $FtchTblName=$data_CtChngReqstField['FtchTblName'];
    $FtchTblIdCol=$data_CtChngReqstField['FtchTblIdCol'];
    $FtchTblDispCol=$data_CtChngReqstField['FtchTblDispCol'];
    $ReqstChange=get_val("select $FtchTblDispCol from $FtchTblName where $FtchTblIdCol='$ReqstChange' limit 1","$FtchTblDispCol");
}

$ReqstTime=$data_TC['ReqstTime'];
$ReqstBy=$data_TC['ReqstBy'];
$Name=get_val("select concat(FullName,' ',MiddleName,' ',LastName) as Name from TeacherProfile where TId='$ReqstBy' limit 1","Name");
$ReqstStat=$data_TC['ReqstStat'];
$sel_appr_stat=$ReqstStat;
$ReqstRmk=$data_TC['ReqstRmk'];
$PrevVal=$data_TC['OldValue'];

//For Getting The Previous Value...
$sql_CtChngReqstField1="select * from CtChngReqstField where Id='$ReqstFor' limit 1";
$res_CtChngReqstField1=fexecute($sql_CtChngReqstField1);
$data_CtChngReqstField1=farray_fetch($res_CtChngReqstField1);
$SaveTblName=$data_CtChngReqstField1['SaveTblName'];
$SaveTblColumn=$data_CtChngReqstField1['SaveTblColumn'];
$FieldType1=$data_CtChngReqstField1['FieldType'];
$DocId=$data_CtChngReqstField1['DocId'];
$TeacherId=get_val("select TeacherId from TeacherProfile where TId='$ReqstBy' limit 1","TeacherId");

// $PrevVal=get_val("select $SaveTblColumn from $SaveTblName where TeacherId='$TeacherId' limit 1","$SaveTblColumn");
if($FieldType1=="Select")
{
    $FtchTblName1=$data_CtChngReqstField['FtchTblName'];
    $FtchTblIdCol1=$data_CtChngReqstField['FtchTblIdCol'];
    $FtchTblDispCol1=$data_CtChngReqstField['FtchTblDispCol'];
	$PrevVal=get_val("select $FtchTblDispCol1 from $FtchTblName1 where $FtchTblIdCol1='$PrevVal' and CdType='SX' limit 1","$FtchTblDispCol1");
}

?>
<html>
<head>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
.wrap table {
	width:1230px;
}
table tr td {
    border: 1px solid #eee; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}
.inner_table {
    height: 200px;
    overflow-y: auto;
}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
//To Trigger Modal For Viewing Documents...
$(document).on("click", ".open-AddBookDialog", function () {
     var path = $(this).data('id');
     var docname = $(this).data('prod-id');
	 jQuery('embed#show').attr('src', path);
	 $('p#pTest').text(docname)
});

function Save_ReqStat()
{
    var Appr_Stat=$("#sel_appr_stat").val();
    if(Appr_Stat=="")
    {
        $.alert({
            icon: 'fa fa-warning',
            title: 'Warning',
            content: 'Please Select Approval Status...!',
            type: 'red',
            typeAnimated: true,
            buttons: {
                close: function () {
                }
            }
        });
        return false;
    }

    ajax_combo3("ajax_admin.php","#appr_change_det","#msg_div","",".body_overlay","btn_appr_chng");;
}
</script>
</head>
<body>
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<form name="appr_change_det" id="appr_change_det" method="post">
        <div class="container-fluid">
			<div class="col-md-12">
				<div class="well" style="height:550px; padding-top:05px;">
					<legend class="text-center font-weight-bold" style="margin-bottom:8px;"><font size="5">Approve Change Request Details</font></legend>
                    <div class="row">
                        <div class="col-md-3">
                            <?input_type('Requested By','text','Name','Name',$Name,'form-control input-sm','','','','',$disabled,'','','','',$style,"readonly");?>
                        </div>
                        <div class="col-md-3">
                            <?input_type('Change Request For','text','FieldName','FieldName',$FieldName,'form-control input-sm','','','','',$disabled,'','','','',$style,"readonly");?>
                        </div>
                        <div class="col-md-3">
                            <? 
                                $disabled="";
                                if($sel_appr_stat!="P" or $sel_appr_stat==""){
                                    $disabled="disabled";
                                }
                                sel_chng_stat("1",$required,$size,"form-control input-sm",$disabled,"",'ajax_combo3("ajax_admin.php","#appr_change_det","#rmk_fld","",".body_overlay","appr_chng_stat");');
                                $disabled="";
							?>
						</div>
                        <div class="col-md-3" id="rmk_fld">
                            <?
                                $readonly="";
                                if($sel_appr_stat!="P" or $sel_appr_stat==""){
                                    $readonly="readonly";
                                }
                                input_type('Remark, If Any','text','ReqstRmk','ReqstRmk',$ReqstRmk,'form-control input-sm','','','','',$disabled,'','','','data-toggle="tooltip" data-placement="left" title="'.$ReqstRmk.'"',$style,$readonly);
                                $readonly="";
                            ?>
                        </div>
                    </div>
                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-12">
                            <?input_type('Previous Value','text','PrevVal','PrevVal',$PrevVal,'form-control input-sm','','','','',$disabled,'','','','',$style,"readonly");?>
                        </div>
                    </div>
                    <div class="row" style="margin-top:10px;">
                        <div class="col-md-12">
                            <?input_type('New Value','text','ReqstChange','ReqstChange',$ReqstChange,'form-control input-sm','','','','',$disabled,'','','','',$style,"readonly");?>
                        </div>
                    </div>
                    <div style="margin-top:20px;"></div>
                    <?if($DocId!=""){
                        $Arr_DocId=explode(",",$DocId);
                    ?>
                    <legend class="font-weight-bold" style="margin-bottom:5px;"><font size="3">List Of Documents Attached</font></legend>
                    <div class="wrap">
                        <table class="table mytable table-hover table-bordered table-inverse" style="margin-bottom:0px;">
                            <tr style="background-color: #d8d6d4; color: Black;font-family:arial;">
                                <th width="05%" style="text-align:center;">No.</th>
                                <th width="80%" style="padding-left:10px;">Document Name</th>
                                <th width="15%" style="text-align:center;">View</th>
                            </tr>
                        </table>
                        <div class="inner_table">
                            <table id="myTable" class="table mytable table-hover table-bordered table-inverse">
                                <?
                                $cnt=0;
                                foreach($Arr_DocId as $DKey => $DVal)
                                {
                                    $DocId=$DVal;
                                    $DocName=get_val("select DocName from CtTchDocMaster where DocId='$DocId' limit 1","DocName");
                                    $FileName=get_val("select FileName from CtChngReqstDoc where TId='$ReqstBy' and ReqstNo='$ReqstNo' and DocId='$DocId' limit 1","FileName");
                                    $TeacherId=get_val("select TeacherId from TeacherProfile where TId='$ReqstBy' limit 1","TeacherId");
                                    $final_path="../TeacherDoc/".$FileName;
                                ?>
                                        <tr>
                                            <td width="05%" align="center"><? echo ++$cnt; ?></td>
                                            <td width="80%" style="padding-left:10px;"><? echo $DocName; ?></td>
                                            <td width="15%" align="center">
                                                <a href="#" class="open-AddBookDialog" data-toggle="modal" data-prod-id="<? echo $DocName;?>" data-id="<? echo $final_path;?>" title="View <?echo $DocName;?>" data-target="#myModal" name="view_document">View</a>
                                            </td>
                                        </tr>
                                <?
                                }
                                ?>
                            </table>
                        </div>
                    </div>
                    <?}?>
                    <div style="text-align:center;">
                        <?if($sel_appr_stat=="P"){?>
                            <button type="button" name="chng_rqst_btn" id="chng_rqst_btn" class="btn btn-primary btn-sm" onclick="return Save_ReqStat();">Submit</button>
                        <?}?>
                        <a href="appr_chng_rqst.php" class="btn btn-danger btn-sm">Back</a>
                        <div id="msg_div"></div>
                    </div>
				</div>
			</div>
		</div>
        <div id="myModal" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg" style="width:1300px;">
                <!-- Modal content-->
                <div class="modal-content" style="width:1300px;">
                    <div class="modal-header" style="padding-top: 3px; padding-bottom: 5px; height: 25px;">
                        <!--<button type="button" class="close" data-dismiss="modal">&times;</button>-->
                        <h4 class="modal-title"><p id="pTest"></p></h4>
                    </div>
                    <div class="modal-body">
                        <embed scr="" id='show' frameborder="0" width="100%" height="480px"/>
                        <!--<div class="modal-footer">
                            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        </div>-->
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="ReqstNo" id="ReqstNo" value="<?echo $ReqstNo;?>" />
	</form>
</body>
</html>