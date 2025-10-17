<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$ArrOfStuUniqId=$_SESSION['ArrOfStuUniqId'];
$ArrOfStuRgNo=$_SESSION['ArrOfStuRgNo'];
$ArrOfStuAcadCgId=$_SESSION['ArrOfStuAcadCgId'];
$ArrOfStuAcadFacId=$_SESSION['ArrOfStuAcadFacId'];
$ArrOfStuAcadCoId=$_SESSION['ArrOfStuAcadCoId'];
$ArrOfStuAcadEmId=$_SESSION['ArrOfStuAcadEmId'];
$SnNo=get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
$QuerySh="select ShStatus,ShExmId from Schedules where ShSnNo='$SnNo' and ShStatus > '4' and ShStatus < '8' ";
$ResSh=fexecute($QuerySh);
while ($DataCh=farray_fetch($ResSh)) 
{
	extract($DataCh);
	$ArrShExmId[]=$ShExmId;
}
$SchCon=" and ExmId in ( '" . implode($ArrShExmId, "', '") . "' )";
$QuerySub="select EfAprEsId,EfEmId from ExamForms where EfRgId in ( '" . implode($ArrOfStuRgNo, "', '") . "' ) and SnNo='$SnNo' $SchCon";
$ResQ=fexecute($QuerySub);unset($ArrSub);unset($ArrEmId);unset($Arrsel_branch);
while ($SubData=farray_fetch($ResQ)) 
{
    extract($SubData);
       // $ArrEfAprEsId[]=$EfAprEsId;
    $ExSub=explode("|", $EfAprEsId);
    $ArrSub[]=$ExSub;
    $ArrEmId[]=$EfEmId;
    //$Arrsel_branch[]=$EfStrId;
    
}
$EmName=get_val("select EmName from Exams where EmId in ( '" . implode($ArrEmId, "', '") . "' ) ","EmName");
$ArrSub=array_filter($ExSub);
$ReqEsId=$_REQUEST['EsId'];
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
<form method="post" name="StudenG" id="StudenG" autocomplete="off" class="form-group" enctype="multipart/form-data">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Grievance for <? echo $EmName; ?> </strong>
                    </div>
					
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? 
                        $condEsID=" EsId IN ( '" . implode($ArrSub, "', '") . "' )";
                        /*$CondEsStr=" EsStrId IN ( '" . implode($Arrsel_branch, "', '") . "' )";
                        $CondEsEmId=" EsEmId IN ( '" . implode($ArrEmId, "', '") . "' )";*/
                        $sqlsub="select EsId, EsName from ". TABLE_EXAMSUB . " where EsParent='0' and EsThPr='S' and EntryStat='1' and $condEsID";
                        $ResSub=fexecute($sqlsub);
                        ?>
                        <label>Subject <span style="color:red">*</span> </label>
                        <select class="form-control input-sm" name="Subject" id="Subject">
                        	<option value="">Select</option>
                        	<?
                        		while ($DataSub=farray_fetch($ResSub)) 
                        		{
                        			$EsId=$DataSub['EsId'];
                        			$EsName=$DataSub['EsName'];
                        			?> 
                        				<option value="<?echo $EsId; ?>"> <? echo $EsName; ?></option>
                        			<?
                        		}
                        	?>
                        </select>
                    </div>
                    <div class="form-group col-md-2">
                    	<?
                    	SelectCodes($condition,"1","form-control input-sm","TypeOfG",'ajax_combo3("GgrievanceSave.php","#StudenG","#ShowGlist","",".body_overlay","ShowList")',"1","Type Of Grievance ","G_TYPE",$disabled,$multicheckbox);
                    	?>
                    </div>
                     <div class="form-group col-md-2">
                     	<label>Description <span style="color:red">*</span></label>
                     	<textarea class="form-control" rows="3" id="Query" name="Query" required></textarea>
                     	
                     </div>
                    <div class="form-group col-md-2">
                        <label>Upload File</label>
                        <input type="file" name="Gfile" id="Gfile">
                    </div>
                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="submit" name="btn_save" id="btn_save" />
                            <!-- onclick='ajax_combo3("GgrievanceSave.php","#StudenG","#SaveMsg","",".body_overlay","SaveDetails")' -->
                        </div>
                    </div>

                    <div class="col-md-1">
                     	<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                	</div>
                </div>
            </div>
        </div>
        <div id="ShowGlist" class="table_responsive abc">
            <? //require("GgrievanceTbl.php"); ?>
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
$(document).ready(function (e) {
    $("#StudenG").on('submit',(function(e){
        e.preventDefault();
        
        $.ajax({
            url: "GgrievanceSave.php?spcl_value=SaveDetails",
            type: "POST",
            data:  new FormData(this),
            beforeSend: function() {
                $('.body_overlay').show();
            },
            contentType: false,
            processData:false,
            success: function(response) {
                $('.body_overlay').hide();
               // ajax_combo3('NotificationMaster.php','#NotificationMaster','','#error','.body_overlay','BtnSave');
                $('#SaveMsg').html(response);
            }           
        });
    }));
});
    $(".chosen").chosen();
</script>
</body>
</html>