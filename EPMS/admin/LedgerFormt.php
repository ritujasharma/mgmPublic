<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CfFcId=$_SESSION['CfFcId'];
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
<script>
    function ToPdf()
    {
        document.getElementById("Ledger").target = "_blank";
        document.Ledger.action = "ApprovMarkStatementBulk.php?ModeType=L";
        document.Ledger.submit();
    }
    function RevalToPdf()
    {
        document.getElementById("Ledger").target = "_blank";
        document.Ledger.action = "ApprovMarkStatementBulk.php?ModeType=L&V=UmV2YWw=";
        document.Ledger.submit();
    }
    function ToTxt(LedType)
    {
        document.getElementById("Ledger").target = "_blank";
        document.Ledger.action = "ApprovMarkStatementBulk.php?ModeType=L&ExpTyp=T&LedgTyp="+LedType;
        //document.Ledger.action = "ExporttoTxt.php";
        document.Ledger.submit();
    }
    function RevalToTxt()
    {
        document.getElementById("Ledger").target = "_blank";
        document.Ledger.action = "ApprovMarkStatementBulk.php?ModeType=L&ExpTyp=T&V=UmV2YWw=";
        //document.Ledger.action = "ExporttoTxt.php";
        document.Ledger.submit();
    }
</script>
</head>
<body>
<form method="POST" name="Ledger" id="Ledger" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Ledger Format</strong> </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("LedgerFormtSave.php","#Ledger","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("LedgerFormtSave.php","#Ledger","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("LedgerFormtSave.php","#Ledger","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                        <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("LedgerFormtSave.php","#Ledger","#TdBranch","",".body_overlay","Course")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdBranch">
                        <? select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("LedgerFormtSave.php","#Ledger","#TdExam","",".body_overlay","Branch")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExam">
                        <? select_exam("1","0","","form-control input-sm",$disabled,'','ajax_combo3("LedgerFormtSave.php","#Ledger","#SubjectList","",".body_overlay","ShowSubjectList")'); ?>
                    </div>

                    <!-- <div class="form-group col-md-2" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Print Regular Ledger" onclick='ToPdf();' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="form-group col-md-2" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Print Revaluated Ledger" onclick='RevalToPdf();' style="width:100%;"/>
                        </div>
                    </div> -->
                    <?
                    if(PARAM_CONFIG_MODE=='MUHS')
                    {?>
                        <div class="form-group col-md-2" >
                            <div style="margin-top:25px;">  
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Export White Ledger" onclick='ToTxt("W");' style="color:black;width:100%;background-image:linear-gradient(to bottom,#f5f5f5 0,#f5f5f5 100%)"/>
                            </div>
                        </div>
                        <div class="form-group col-md-2" >
                            <div style="margin-top:25px;">  
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Export Green Ledger" onclick='ToTxt("G");' style="width:100%;background-image:linear-gradient(to bottom,#4d864f 0,#4d864f 100%)"/>
                            </div>
                        </div><?
                    }
                    else 
                    {?>
                        <div class="form-group col-md-2" >
                            <div style="margin-top:25px;">  
                                <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Export Regular Ledger" onclick='ToTxt();' style="width:100%;"/>
                            </div>
                        </div><? 
                    } ?>
                    
                    <div class="form-group col-md-2" >
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Export Revaluated Ledger" onclick='RevalToTxt();' style="width:100%;"/>
                        </div>
                    </div>
                     <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                     </div>
                </div>
            </div>
        </div>
        <div id="SubjectList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>