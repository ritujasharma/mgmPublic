<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$StuId=base64_decode($_REQUEST['DD']);

$SqlPersonal="select StuSnNo, StuId from TabStuPersonal where StuUniqId='$StuUniqId' and (EntryStat='12' or EntryStat='A')  limit 1";// and StuId='$StuId'
$ResPersonal=fexecute($SqlPersonal);
$GetPersonal=farray_fetch($ResPersonal);
extract($GetPersonal);

$SqlReservation="select StuConstiCate, StuPhyHand from TabStuReservation where StuUniqId='$StuUniqId' and StuId='$StuId'  limit 1";
$ResSqlReservation=fexecute($SqlReservation);
$GetReservation=farray_fetch($ResSqlReservation);
extract($GetReservation);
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
    function ToPdf()
    {
        document.getElementById("ApplyForPgCet").target = "_blank";
        document.ApplyForPgCet.action = "ApplyForPgCetPdf.php";
        document.ApplyForPgCet.submit();
    }
    
    function feesDetail()
    {
        document.getElementById("ApplyForPgCet").target = "_blank";
        document.ApplyForPgCet.action = "ApplyForPgCetFeesReciept.php?F=<?echo base64_encode($StuId);?>&A=<?echo base64_encode($StuSnNo);?>";
        document.ApplyForPgCet.submit();
    }
</script>
</head>
<body>
<form method="post" name="ApplyForPgCet" id="ApplyForPgCet" autocomplete="off" class="form-group" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-10" style="margin-bottom:0px;">
                        <strong>Application for CET Examination</strong>
                    </div>
                   
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                
                <input type='hidden' name='ZPGHV' id='ZPGHV' value='<? echo "|".$StuSnNo."|".$StuId. "|".$StuPhyHand. "|".$StuConstiCate."|"; ?>'>  
                <div class="col-md-12" id="ShowTbl" >
                    <script>ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","ShowTbl");</script>
                </div>
                <div class="col-md-12">
                    <div class="form-group col-md-5">
                        <input class="btn btn-success btn-sm" type="button" name="btn_save" id="btn_save" value="Apply" style="margin-top:22px;" onclick='' disabled />

                        <a href="stu_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px;" /></a>
                       <input class="btn btn-primary btn-sm" type="button" name="BtnPay" id="BtnPay" value="Pay Application Fee" style="margin-top:22px;" onclick='return ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet","#ShowTbl","",".body_overlay","PayAppFees");'/> 

                        <!--  <input class="btn btn-info btn-sm" type="button" name="FeeReciept" id="FeeReciept" value="Fee Reciept" style="margin-top:22px;" onclick='window.open("ApplyForPgCetFeesReciept.php?F=<?echo base64_encode($StuId);?>&A=<?echo base64_encode($StuSnNo);?>")'/> -->

                         <input class="btn btn-info btn-sm" type="submit" name="FeeReciept" id="FeeReciept" value="Fee Reciept" style="margin-top:22px;"
                         onclick='feesDetail()'/>
                         
                        <a class="btn btn-success btn-sm" href="TabStudRegFormPdf.php?A=<? echo base64_encode($StuUniqId); ?>&DD=<? echo base64_encode($StuId);?>&SN=<?php echo base64_encode($StuSnNo);?>&AdmModeType=3" id="RegFormPdf" style="margin-top:22px;display: none;" target="_blank">View Pdf</a>
                        <!-- Variable to Get details dynamically in PDF EG. ADM detals of Direct/CET -->
                    </div>
                </div>
            </div>
        </div>
        <div id="SaveMsg"></div>
       
    </div>
</form>
</body>
</html>
<script>
    $(document).on("click", ".ModalCentPref", function () 
    {
        var SpclPara = $(this).data('id');
        var DocumentName = '#'+$(this).data('prod-id');
        ajax_combo3("ApplyForPgCetSave.php","#ApplyForPgCet",DocumentName,"",".body_overlay","ShowModalView",SpclPara);
    });
</script>
