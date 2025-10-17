<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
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
<script type="text/javascript">
	function date1(myDate)
	{ 
	    $('.a').val(myDate);
	}
	function date2(myDate)
	{
	    $('.b').val(myDate);
	}
</script>
</head>
<body>
<form method="post" name="AdmFeesMaster" id="AdmFeesMaster" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Form Fees Master</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
                <div class="form-group col-md-2" id="td_session">
                    <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#td_faculty","",".body_overlay","td_faculty")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_faculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#td_CetType","",".body_overlay","Course")'); ?>
                </div>
                <div class="form-group col-md-2" id="td_CetType">
                    <label>Course</label>
                        <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#td_ClgStat","",".body_overlay","td_ClgStat");' >
                            <option value="">Select</Option>
                        <?
                                foreach($ArrOfCourseBranch as $CoBrIndex => $CoBrId)
                                {
                        ?>
                                    <option value="<? echo $CoBrId; ?>"><? echo $ArrOfCourseNames[$CoBrIndex].' '.$ArrOfBranchNames[$CoBrIndex]; ?></Option>
                        <?
                                }
                        ?>
                        </select>
                </div>
                <div class="form-group col-md-2" id="td_ClgStat">
                        <label>College Status</label>
                        <select name="ClgStat[]" id="ClgStat" class="form-control input-sm" multiple="multiple" onchange='ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#td_CutOff","",".body_overlay","td_CutOff");'>
                        <? 
                        $sql="select CdId, CdDesc from codes where CdType='ClgStat'";
                        $result1 = $conn->query($sql);
                        while($orow1 = $result1->fetch_assoc())
                        {
                            $a1 = $orow1['CdId'];
                            $a2 = $orow1['CdDesc']; ?>
                            <option <? if(in_array($a1,$ClgStat)){?> selected <?}?> value="<?=$a1;?>"><?=$a2;?></option>
                        <? } 
                        ?>
                        <select>
                </div>
                <div class="form-group col-md-2" id="td_CutOff">
                    <? SelectCtOfDtType($refresh,$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#ShowStudList","",".body_overlay","ShowStudList")',"Cutoff Date Type",'CutOffDateType',$CutOffDateType); ?>
                </div>
                <div class="col-md-1">
                    <div style="padding-top:22px;">
                        <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("AdmFormFeeMasterSave.php","#AdmFeesMaster","#SaveMessage","",".body_overlay","SaveFees")' style="width:100%;" />
                    </div>
                </div>
                 <div class="col-md-1">
                     <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                </div>
            </div>
		</div>
	</div>
</div>
<div class="col-md-12" id="ShowStudList">
</div>

<div class="col-md-12" id="SaveMessage">
</div>
</form>
</body>
</html>