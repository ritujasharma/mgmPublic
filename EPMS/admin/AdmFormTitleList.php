<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$login_id=$_SESSION['login_id'];
$sturoleid=$_SESSION['sturoleid'];
$uniq_id=$_SESSION['uniq_id'];
$RgNo=$_SESSION['RgNo'];

$ElgId=base64_decode($_REQUEST['A']);
$WrkFlwElgStud=GetWrkFlwElgStud($ElgId, "1");
foreach($WrkFlwElgStud as $Index => $Value)
{
    $SnNo=$Value['SnNo'];
    $ExmId=$Value['ExmId'];
    $EmId=$Value['EmId'];
    $CgId=$Value['CgId'];
    $RgNo=$Value['RgNo'];
}

$SnName=GetSnName($SnNo);
$ExmName=GetExmName($ExmId);
$EmName=GetEmName($EmId);
$CfCoId=GetCfCoId($EmId);
$CfBrId=GetCfBrId($EmId);

//To Check If Student Have Already Filled Admission Form Or Not...
$AfId='';
$SqlAfId="select AfId, AdmTitleEsId, AdmEsId from CtAdmsnForm where EmId='$EmId' and RgNo='$RgNo' limit 1";
$ResAfId=fexecute($SqlAfId);
$GetAfId=farray_fetch($ResAfId);
$ChkAdmForm=$GetAfId['AfId'];
$AdmTitleEsId=$GetAfId['AdmTitleEsId'];
$AdmEsId=$GetAfId['AdmEsId'];
$ArrOfAdmTitleEsId=array_filter(array_unique(explode("|",$AdmTitleEsId)));

$ArrElgEsId=explode("|",$AdmEsId);
$ArrElgEsId=array_filter($ArrElgEsId);
if(sizeof($ArrElgEsId)>0)
{
    $SubCond=" and EsId IN ( '" . implode($ArrElgEsId, "', '") . "' )";
}

$SqlTitleSyllabus="select EsTitleName, EsTitleId, EsId from ExamSubTitle where EsEmId='$EmId' $SubCond";
$ResTitleSyllabus=fexecute($SqlTitleSyllabus);
while($GetTitleSyllabus=farray_fetch($ResTitleSyllabus))
{
    extract($GetTitleSyllabus);
    $ArrOfEsTitleName[]=$EsTitleName;
    $ArrOfEsTitleId[]=$EsTitleId;
    $ArrOfEsTitleEsId[]=$EsId;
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
<form method="post" name="AdmForm" id="AdmForm" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Admission Form</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-4">
                        <label>Academic Year</label>
                        <input type="text" class="form-control input-sm" value="<?echo $SnName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Name Of Examination</label>
                        <input type="text" class="form-control input-sm" value="<?echo $ExmName;?>" readonly/>
                    </div>
                    <div class="form-group col-md-4">
                        <label>Exam</label>
                        <input type="text" class="form-control input-sm" value="<?echo $EmName;?>" readonly/>
                    </div>
                </div>
            </div>
        </div>
        <legend>List Of Subjects</legend>
        <div class="table_responsive" id="AdmSubList">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th width="10%" style="text-align:center">Sr No.</th>
                    <th width="40%" style="text-align:left">Subject Name</th>
                    <th width="40%" style="text-align:left">Select Title / Syllabus Paper</th>
                    <th width="10%" style="text-align:center">Maximum Marks</th>
                </tr>
            </thead>
            <tbody>
                <?
                    $sql="select EsId, EsName, EsMaxMarks from ". TABLE_EXAMSUB . " where EsEmId='$EmId' and EsType ='S' $SubCond and EntryStat='1'";
                    $res=fexecute($sql);
                    $count=0;
                    while($data=farray_fetch($res))
                    {
                        extract($data);
                ?>
                        <tr>
                            <td style="text-align:center"><?echo ++$count;?></td>
                            <td style="text-align:left"><?echo $EsName;?></td>
                            <td style="text-align:left">
                            <?
                            foreach($ArrOfEsTitleEsId as $TitleIndex => $TitleEsIdss)
                            {
                                if($TitleEsIdss==$EsId)
                                {
                                    ?><input type='checkbox' name='ArrTitleEsId[]' id='ArrTitleEsId[]' value='<? echo $TitleEsIdss."|".$ArrOfEsTitleId[$TitleIndex]; ?>' <? if(in_array($ArrOfEsTitleId[$TitleIndex],$ArrOfAdmTitleEsId)){?> Checked <?}?>> <? echo $ArrOfEsTitleName[$TitleIndex]; ?><br>
                                    <input type="hidden" name="ArrTitleElgEsId[]" id="ArrTitleElgEsId[]" value="<? echo $TitleEsIdss; ?>" />
                                    <?
                                }
                            }
                            ?>
                            </td>
                            <td style="text-align:center"><?echo $EsMaxMarks;?></td>
                        </tr>
                <?
                    }
                    if($count==0)
                    {
                ?>
                        <tr>
                            <td style="text-align:center;color:red" colspan="5">No Records Found...!</td>
                        </tr>
                <?
                    }
                ?>
            </tbody>
        </table>
        </div>

        <div class="row">
            <? if($AdmTitleEsId==''){ ?>
            <div class="form-group col-md-1" id="SaveBtn">
                <div style="margin-top:25px;">  
                    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("AdmFormTitleSave.php","#AdmForm","#SaveMsg","",".body_overlay","SaveMsg")' style="width:100%;"/>
                </div>
            </div>
            <? } ?>
            <div class="form-group col-md-1">
                <div style="margin-top:25px;">
                    <button style="width:100%;" class="btn btn-danger btn-sm" type="button" name="BtnBack" onclick="window.location.assign('AdmFormList.php');">Back</button>
                </div>
            </div>
        </div>

        <div id="SaveMsg"></div>
    </div>

    <input type="hidden" name="AfId" id="AfId" value="<?echo $ChkAdmForm;?>" />
    <input type="hidden" name="ElgId" id="ElgId" value="<?echo $ElgId;?>" />
    <input type="hidden" name="RgNo" id="RgNo" value="<?echo $RgNo;?>" />
</form>
</body>
</html>