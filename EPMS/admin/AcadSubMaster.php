<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
if (PARAM_CONFIG_MODE=="KIMS_KARAD") 
{
    $CondFunc='ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdExam","",".body_overlay","Exam")';
}
else
{
    $CondFunc='ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept")';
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
    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
$(document).ready(function(){
    $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTable tbody tr").filter(function() {
            $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});

function SaveAcadSub()
{
    ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","AcadSave");
}

function AcadSubEdit(edit_id)
{
    ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadEdit",edit_id);
}

function AcadSubDel(del_id)
{
    ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDel",del_id);
}

function PrintAcadSub()
{
    document.AcadSub.action="AcadSubMasterPdf.php";
	return true;
}
function ExlAcadSub()
{
    
    document.AcadSub.action="AcadSubMasterXls.php";
    document.getElementById("AcadSub").submit();
	
}
</script>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="AcadSub" id="AcadSub" autocomplete="off">
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Academic Subject Master</b></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                        <div class="col-md-2" id="TdFac">
                            <? select_faculty("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdDeptLevel","",".body_overlay","AcadCourse")'); ?>
                        </div>
                        
                        <div class="col-md-2 HideForIums" id="TdDeptLevel">
                            <? select_level($condition,"1","","","form-control input-sm",$disabled,"Course Level","","",'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdCourse","",".body_overlay","AcadFac")');?>
                        </div>
                        <div class="col-md-2" id="TdCourse">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#TdDeptLevel","",".body_overlay","AcadCourse")','','','','','1'); ?>
                        </div>
                        <div class="col-md-2 HideForMuhs" id="TdBranch">
                            <? select_branch("1","","","form-control input-sm",""," limit 0",'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#SaveMsg","",".body_overlay","ShowExams")',$label,'',$IsLabel,$name); ?>
                        </div>
                        <div class="col-md-2" id="TdDept">
                            <? select_dept($condition,"1","","","form-control input-sm",$disabled,$CondFunc);?>
                        </div>
                        <?if (PARAM_CONFIG_MODE=="KIMS_KARAD") {?>
                        <div class="col-md-2" id="TdExam">
                            <?
                            select_exam("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("AcadSubMasterSave.php","#AcadSub","#AcadSubList","",".body_overlay","AcadDept")',$label,$value,$IsLabel,$compl,$multicheckbox,$CustomComboVal);?>
                        </div>
                        <?}?>
                        <div class="col-md-2" id="TdAcadName">
                            <label>Subject Name</label>
                            <input type="text" id="AcadSubName" name="AcadSubName" class="form-control input-sm" />
                        </div>
                        <div class="col-md-3 HideForIums" id="DivIsAprov">
                            <div style="padding-top:29px;">
                                <label><input type="checkbox" name="IsAprov" id="IsAprov" value="0" /> Not Approved By Academic</label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div style="padding-top:22px;">
                                <input type="button" name="BtnSave" id="BtnSave" value="Save" class="btn btn-primary btn-sm" onclick="return SaveAcadSub();" />
                             <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back"  /></a>
                             <input formtarget="_blank" type="submit" name="printBtn" id="printBtn" value="Print" class="btn btn-primary btn-sm" onclick="return PrintAcadSub();" disabled />
                             </div>
                        </div>
                        <div class="col-md-2" >
                            <div style="padding-top:22px;margin-left: -62px;">
                                <input type="button" onclick="return ExlAcadSub();" name="Exl" id="Exl" value="Export To Excel" class="btn btn-primary btn-sm"  >
                            </div>
                        </div>

                        <div class="col-md-2 HideForIums">
                            <div style="padding-top:22px;">
                                <input class="form-control input-sm" id="myInput" type="text" placeholder="Enter To Search...!" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid abc" id="AcadSubList">
        </div>
        <div id="SaveMsg"></div>
    </form>
</body>
</html>
<?

if(PARAM_CONFIG_MODE!='MUHS' and PARAM_CONFIG_MODE!='KIMS_KARAD')
{
?>
    <script>
    $('.HideForIums').hide();
    </script>
<?
}
elseif(PARAM_CONFIG_MODE=='MUHS')
{
?>
    <script>
    $('.HideForMuhs').hide();
    </script>
<?
}
$TblArray=array('CtAcadSub');
$TabFields=array('EsName');
$InfoSchem=GetINFORMATION_SCHEMA($TblArray,$TabFields,$mysql_database,'1');
foreach($InfoSchem as $Key =>$Schem)
{
    if($Key=='EsName'){$Key='AcadSubName';}
    ?> <script> $("#<? echo $Key?>").attr('maxlength','<? echo $Schem;?>');</script><?
}
?>
