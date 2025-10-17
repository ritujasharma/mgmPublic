<?php
require_once ("shared/config.php");
require_once ("shared/funclib/func_fetch.php");
require_once ("shared/funclib/func_combobox.php");
require_once ("shared/funclib/func_alert.php");
// require_once ("shared/table_config.php");
require_once ("shared/combo.php");
require_once ("shared/ParamConfig.php");
require_once ("shared/header_index.php");
$AM=base64_decode($_REQUEST['AM']);
?>
<html>
<hr style="margin-top:0px; margin-bottom:20px; border:0; border-top:10px solid #b71515;">
<head>
<link rel="stylesheet" href="./css/styles.css">
<link rel="stylesheet" href="./jquery_confirm/dist/jquery-confirm.min.css">
<script src="./jquery_confirm/dist/jquery-confirm.min.js"></script>
<link rel="stylesheet" href="./font-awesome/4.5.0/css/font-awesome.min.css">
<script src="./js/choosen.js"></script>
<script src="./js/ajax_js.js"></script>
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
<form method="post" name="ViewFrm" id="ViewFrm" autocomplete="off" class="form-group" action="">
<div class="body_overlay"><div><img src="./images/loading11.gif" width="80px" height="80px"/></div></div>
<div style="text-align:center;padding-top:70px; padding-bottom:6px;"><h3>View Result</h3></div>
<div class="container">
    <div class="panel panel-default" >
        <div class="panel-body">
            <div class="row">
	            <div class="col-md-3 form-group">
		            <label>Enter PRN<font color='red'>*</font></label>  
					<div class="input-group">
		              <input id="EfRgId" name="EfRgId" maxlength="20" placeholder="" class="form-control input-sm" type="text" value="<?echo $EfRgId;?>">
		            </div>
	        	</div>

                <div class="col-md-3 form-group">
                    <label>Enter Seat No.<font color='red'>*</font></label>  
					<div class="input-group">
		              <input id="EfRollNo" onmouseleave='return ajax_combo3("ViewResultSave.php","#ViewFrm","#Sem","",".body_overlay","Semester"),ajax_combo3("ViewResultSave.php","#ViewFrm","#MsgDiv","",".body_overlay","Roll")' maxlength="20" name="EfRollNo" placeholder="" class="form-control input-sm" type="text" value="<?echo $EfRollNo;?>">
		            </div>
                </div>
                <div class="col-md-3 form-group" id="Sem">
                    <?
                    select_exam("","","","form-control input-sm","","and EmId in (select DISTINCT (EfEmId) from ExamForms where EfRgId='$EfRgId' and EfRollNo='$EfRollNo' )",'',"","","","1");
                    ?>
                </div>
                <div class="col-md-3" style="padding-top:22px;">
                    <input type="button" class="btn btn-success btn-sm" name="BtnReg" id="BtnReg"  onclick='ajax_combo3("ViewResultSave.php","#ViewFrm","#MsgDiv","",".body_overlay","DisplayRes","1");' value="View" />
                </div>
            </div>
    
            <div class="row" style="padding-top:30px; padding-bottom:30px;">
                <div class="col-md-2 col-md-offset-2">
                   
                </div>
            </div> 
        </div>
    </div>
</div>
<div id="MsgDiv"></div>
</form>
</div>
<?php require_once("./shared/footer.php"); ?>
</html>