<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$SqlPrefCoBranch="select CfCoId, CfBrId, EntId, ParentEntId, EntCapRounds from CtEntranceExm where CfCoId in(select CfCoId from Courses where CoAdmMode='3') limit 1";
$ResPrefCoBranch=fexecute($SqlPrefCoBranch);
while($GetPrefCoBranch=farray_fetch($ResPrefCoBranch))
{
    extract($GetPrefCoBranch);
    $ArrOfCfCoId[]=$CfCoId;
    $ArrOfCfBrId[]=$CfBrId;
    if($ParentEntId=='0')
    {
        $ArrOfEntId[]=$EntId;
    }
    elseif($ParentEntId!='0') 
    {
        $ArrOfEntId[]=$ParentEntId;
    }
}

foreach($ArrOfCfCoId as $CfCoIdIndex => $SingleCourseId)
{
    $SingleBranchId=$ArrOfCfBrId[$CfCoIdIndex];
    $SingleEntExmId=$ArrOfEntId[$CfCoIdIndex];
    $ArrOfCourseNames[]=get_val("select CoName from Courses where CfCoId='$SingleCourseId' limit 1","CoName");
    $ArrOfBranchNames[]=get_val("select branch_name from branch where CfBrId='$SingleBranchId' limit 1","branch_name");
    $ArrOfCourseBranch[]=$SingleCourseId."-".$SingleBranchId."-".$SingleEntExmId;
}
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
<form method="post" name="CetPrefAllot" id="CetPrefAllot" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
  	<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>CET Preference Allotment</strong>
             <button name="Entpdf" id="Entpdf" title="PDF" onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 18px; float: right;"></i></button>
            <button name="Entexcl" id="Entexcl" title="Excel"  onclick='ToExcl();' style="float: right;background-color: #ececec; border: #ededed;"><i class="fa fa-file-excel-o" aria-hidden="true" style="color:green; height: 15px; font-size: 18px; float: right;"></i></button>
        </div>
		<div class="panel-body" style="background-color:#eeeeee;">
        <div class="row">
                <div class="form-group col-md-2" id="td_session">
                    <? select_session("1","","","","form-control input-sm",$disabled,'ajax_combo3("CetPrefAllotSave.php","#CetPrefAllot","#td_faculty","",".body_overlay","td_faculty")',' 1'); ?>
                </div>
                <div class="form-group col-md-2" id="td_faculty">
                    <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("CetPrefAllotSave.php","#CetPrefAllot","#td_Course","",".body_overlay","td_Course")','','','','1'); ?>
                </div>
                <div class="form-group col-md-3" id="td_Course">
                    <label>Select Course<font color='red'>*</font></label>
                    <select id="ApplyCourse" name="ApplyCourse" class="form-control input-sm" onchange='ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#TdDistrict","",".body_overlay","TdDistrict");'>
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
                <div class="col-md-2">
                    <? CapRounds($condition,$refresh,$m_bootstrap_css,"CapRound",$onclick,$compl,"Cap Round",$CdType,$disabled,$EntCapRounds); ?>
                </div>
                <div class="col-md-2">
                    <div style="padding-top:22px;">
                        <input type="button" name="BtnSave" id="BtnSave" value="Allot Preferneces" class="btn btn-primary btn-sm" onclick='ajax_combo3("CetPrefAllotSave.php","#CetPrefAllot","#SaveMessage","",".body_overlay","AllotPref")' style="width:100%;" />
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