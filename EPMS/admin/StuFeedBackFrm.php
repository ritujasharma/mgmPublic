<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$uniq_id=$_SESSION['uniq_id'];

$StuId = base64_decode($_REQUEST['A']);
$RgNo = base64_decode($_REQUEST['B']);
$EmId = base64_decode($_REQUEST['C']);

$GetFormNo = get_val("SELECT FormNo from `icrregnforms` WHERE  `StuId`='$StuId' and `RgNo`='$RgNo' and EmId='$EmId'  limit 1","FormNo");

$QuerySub="select * from ExamForms where EfFormNo='$GetFormNo' and  EfRgId='$RgNo' and EfEmId='$EmId'";
$ResQ=fexecute($QuerySub);
unset($ArrEsId);
$SubData=farray_fetch($ResQ);
extract($SubData);
$ArrEsId = array_filter(explode("|",$EfAprEsId));
$sel_branch = $EfStrId;
$EmId = $EfEmId;
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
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
<form method="post" name="StuFeedBckFrm" id="StuFeedBckFrm" autocomplete="off" class="form-group" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Feedback Form</strong>
                    </div>
					
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <!-- <div class="form-group col-md-2">
                        <?
                        /*$condition = " and EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
                        select_subject("1","1","","form-control input-sm","",$condition,'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#DivGriHType","",".body_overlay","Subject")',"");
                        $condition='';*/
                        ?>
                    </div> -->
                    <div class="form-group col-md-2" id="DivGriHType">
                        <?
                        SelectCodes($condition,"1","form-control input-sm","Gri_HType",'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#DivGriSHType","",".body_overlay","GriHeadType")',"1","Head Type Of Feedback","GR_HTYPE","","");
                        ?>
                    </div>

                    <div class="form-group col-md-2" id="DivGriSHType">
                        <?
                        SelectCodes($condition,"1","form-control input-sm","Gri_SHType",'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#DivSubject","",".body_overlay","GriSubHeadType")',"1","Sub Type Of Feedback","GR_SHTYPE","","");
                        ?>
                    </div>

                    <div class="form-group col-md-2" id="DivSubject">
                        <?
                        if ($Gri_HType==3 and $Gri_SHType==5) 
                        {
                        	$condition = " and EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
	                        select_subject("1","1","","form-control input-sm","",$condition,'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#SaveMsg","",".body_overlay","Subject")',"");
	                        $condition='';
                        }
                        else
		    			{
				            ?><script>$(".abc").hide();</script><?
				        	?>
			      			<script>
			            		ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#ShowList","",".body_overlay","ShowGrivList");
			        		</script>
			        		<?  
		   		 		}
                        ?>
                    </div>
                    <div class="form-group col-md-2" id="DivGrivType">
                        <?
                            if ($Gri_SHType==5 and $sel_subject!='') 
                            {
                                SelectCodes($condi,"1","form-control input-sm","TypeOfG",'ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#DivGrivDesc","",".body_overlay","GrivType")',"1","Type Of Grievance ","G_TYPE","","");
                            }
                        ?>
                    </div>
                    <div id="DivGrivDesc">
                        <?
                            if ($Gri_SHType==5 and $sel_subject!='') 
                            {
                                ?>
                                <div class="col-md-2">
                                	<label>Grivence No</label>
                                	<input type="text"  class="form-control input-sm" name="GId" id="GId" value="<?echo $GId;?>" readonly>
                                </div>
                                <div class="col-md-2">
	                                <label>Grivence Description</label>
	                                <textarea class="form-control input-sm" name="GQuery" id="GQuery" disabled="disabled"><?echo $GQuery;?></textarea>
                                </div>
                                <?
                            }
                        ?>
                    </div>

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("StuFeedBackFrmSave.php","#StuFeedBckFrm","#SaveMsg","",".body_overlay","SaveFeedBackDetails")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     	<a href="StuFeedBackFrmExmWise.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                	</div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
        <div id="ShowList" class="table_responsive abc"></div>
        
       <!--  <input type="text" name="CgId" id="CgId" value="<?echo $EfCgId?>" />  --> 
        <input type="hidden" name="StuId" id="EmId" value="<?echo $StuId?>" /> 
        <input type="hidden" name="RgNo" id="EmId" value="<?echo $RgNo?>" /> 
        <input type="hidden" name="EmId" id="StrId" value="<?echo $EmId;?>" />
    </div>
</form>
<script>$("#DivSubject").hide();</script>
<script>$("#DivGrivType").hide();</script>
<script>$("#DivGrivDesc").hide();</script>
</body>
</html>