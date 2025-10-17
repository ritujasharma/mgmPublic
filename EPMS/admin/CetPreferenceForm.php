<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
require_once("../shared/pagination.class.php");

$SqlPersonal="select StuSnNo, StuId from TabStuPersonal where StuUniqId='$StuUniqId' limit 1";
$ResPersonal=fexecute($SqlPersonal);
$GetPersonal=farray_fetch($ResPersonal);
extract($GetPersonal);
$SnSrNo=GetSnSrNo($StuSnNo);

$SqlPreAdmStudRequest="SELECT `StudReqAdmModeId`,StudReqRollNo FROM `PreAdmStudRequest` WHERE `StudReqSnNo`='$StuSnNo' and `StudReqAdmMode`='3' and `StudReqStuId`='$StuId' and `StudReqPayStat`='1' and `StudReqStat`='1' and `EntryStat`='E'";
$ResPreAdmStudRequest=fexecute($SqlPreAdmStudRequest);
unset($ArrOfStudReqAdmModeId);
while($DataPreAdmStudRequest=farray_fetch($ResPreAdmStudRequest))
{
    extract($DataPreAdmStudRequest);
    $ArrOfStudReqAdmModeId[]=$StudReqAdmModeId;
    ?><input type="hidden" name="ArrStudReqRollNo[<? echo $StudReqAdmModeId;?>]" value="<? echo $StudReqRollNo;?>"><?
}


?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<script>
function AssignRightsDoThis()
{
    var checkboxes = document.getElementsByName('SelectedPref[]');
    var button = document.getElementById('toggle');

    if(button.value == 'Select All'){
        button.value = 'Deselect All';
        for (var i in checkboxes){
            checkboxes[i].checked = 'FALSE';
        }
        $(".ShowText").prop("disabled",false);
    }
    else{
        button.value = 'Select All';
        for (var i in checkboxes){
            checkboxes[i].checked = '';
        }
        $(".ShowText").prop("disabled",true);
    }
}
function checkthis(ChkBoxId,TextId1,TextId2)
{
	var checkBox = document.getElementById(ChkBoxId);
	if (checkBox.checked == true){
		$("#"+TextId1).prop("disabled",false);
		
		$("#"+TextId2).prop("disabled",false);
	}else{
		$("#"+TextId1).val("");
		$("#"+TextId2).val("");
		$("#"+TextId1).prop("disabled",true);
		$("#"+TextId2).prop("disabled",true);
	}
}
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
</script>
<style>
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
    function ToPdf()
    {
         document.getElementById("CetPrefForm").target = "_blank";
        document.CetPrefForm.action = "CetPreferenceFormPdf.php";
        document.CetPrefForm.submit();
    }
</script>
</head>
<body>
<form method="post" name="CetPrefForm" id="CetPrefForm" autocomplete="off" class="form-group" action="BarcodeAtndSheetPdf.php">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-11" style="margin-bottom:0px;">
                        <strong>CET Preference Form</strong>
                         <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float:right; margin-right:-10%;"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red; height: 15px; font-size: 16px; float: right;"></i></button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="col-md-12">
                    
                    <div class="form-group col-md-3">
                        <?php SelectAdmModeType(" and AdmModeType='3' and AdmModeId in (SELECT CShAdmModeId FROM `CoSchedules` where CShSnNo='$StuSnNo' and CShStatus>='1') and AdmModeId IN ( '" . implode($ArrOfStudReqAdmModeId, "', '") . "' )",'1',"form-control input-sm",'AdmModeId','ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#DivForCap","",".body_overlay","ShowCapCombo")','1',"Admission Mode Child");?>
                    </div>
                    <div class="form-group col-md-3" id="DivForCap">
                    </div>
                  
                    <div class="form-group col-md-2">
                        <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Apply" style="margin-top:22px;" onclick='return ajax_combo3("CetPreferenceFormSave.php","#CetPrefForm","#SaveMsg","",".body_overlay","SavePreference");'/>
                        <a href="stu_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px;" /></a>
                    </div>
                    
                </div>
                <div class="form-group col-md-2" id="MaxPref" style="margin-bottom: 0px;"> </div>
                <div class="form-group col-md-2"  id="MinPref" style="margin-bottom: 0px;"></div>
            </div>
        </div>
        <input type='hidden' name='StuId' id='StuId' value='<? echo $StuId; ?>'>
        <input type='hidden' name='StuCetId' id='StuCetId' value='<? echo $StuCetId; ?>'>
        <input type='hidden' name='StuSnNo' id='StuSnNo' value='<? echo $StuSnNo; ?>'>
        <input type='hidden' name='SnSrNo' id='SnSrNo' value='<? echo $SnSrNo; ?>'>
        <input type='hidden' name='StuRollNo' id='StuRollNo' value='<? echo $StuRollNo; ?>'>
    </div>

    <div id='SaveMsg'></div>
    <div id='ShowPrefList'><? //include("CetPreferenceFormList.php"); ?></div>
    <input type="hidden" name="rowcount" id="rowcount" />
</form>
</body>
</html>
<script type="text/javascript">
    $(".chosen").chosen();
</script>