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
    </head>
    <body>
        <form method="post" name="NaacFrm" id="NaacFrm" autocomplete="off" class="form-group" action="">
            <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
            <div class="container-fluid">
                <div class="panel panel-default" >
                    <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                        <div class="row">
                            <div class="form-group col-md-11" style="margin-bottom:0px;">
                                <strong>NAAC Master</strong>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body" style="background-color:#eeeeee;">
                        <div class="row">
                            <div class="form-group col-md-2">
                                <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("NaacMasterSave.php","#NaacFrm","#ShowTbl","",".body_overlay","Session");',"1"); ?>
                            </div>
                            <div class="form-group col-md-2">
                                <label>NAAC Code<span style="color:red">*</span></label>
                                <input type="text" name="NMCode" id="NMCode"  class="form-control input-sm">
                            </div>
                            <div class="form-group col-md-4">
                                <label>NAAC Description<span style="color:red">*</span></label>
                                <input type="text" name="NMDesc" id="NMDesc"  class="form-control input-sm">
                            </div>
                            <div class="col-md-1">
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;" onclick='return ajax_combo3("NaacMasterSave.php","#NaacFrm","#ShowTbl","",".body_overlay","SaveNaac");'>
                            </div>
                            <div class="col-md-1">
                                <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="ShowTbl" class="table_responsive abc">
                <?include("NaacMasterTbl.php");?>
                </div>
                <div id="SaveMsg"></div>
            </div>
        </form>
    </body>
</html>