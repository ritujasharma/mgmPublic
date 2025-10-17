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
    .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
</style>

<script type="text/javascript">
function ToPdf()
{
    document.getElementById("MyForm").target = "_blank";
    document.MyForm.action = "SemWiseSubListPdf.php";
    document.MyForm.submit();
}

function PrintExcel()
{
    document.MyForm.action="SemWiseSubListXsl.php";
    document.MyForm.submit();
}
</script>
</head>
<body>
<form method="POST" name="MyForm" id="MyForm" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Semester Wise Subject List</strong> 
           <!--  <button name="Entpdf" id="Entpdf" title="PDF"  style="float: right;background-color: #ececec; border: #ededed;" >
                <a href="SemWiseSubListXsl.php" title="Excel" style="color:green; height: 15px; font-size: 18px; float: right;"><i class="fa fa-file-excel-o" aria-hidden="true"></i></a>
            </button> -->
            <button class="Print" name="Excel" id="Excel"  onclick='PrintExcel();' ><i class="fa fa-file-excel-o" aria-hidden="true" title="Excel" style="color:green;"></i></button>
         
        </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2">
                        <? select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdExmName","",".body_overlay","Session");'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdExmName">
                        <? select_exm_def("1",$required,$size,"form-control input-sm",$disabled,$condition,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdFaculty","",".body_overlay","ExamName")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdFaculty">
                        <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdCourse","",".body_overlay","Faculty")'); ?>
                    </div>

                    <div class="form-group col-md-2" id="TdCourse">
                    
                        <? //select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdBranch","",".body_overlay","ShowList")'); 
                        
                        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("SemWiseSubListSave.php","#MyForm","#TdBranch","",".body_overlay","Course");',"","","","","","","","","1","");
                        ?>
                    </div>


                    <div class="form-group col-md-1" id="View">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="View" onclick='ajax_combo3("SemWiseSubListSave.php","#MyForm","#ShowList","",".body_overlay","ShowList")' style="width:100%;"/>
                        </div>
                    </div>

                    <!-- <div class="form-group col-md-1" >
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Export" onclick='ToExcel();' style="width:100%;"/>
                        </div>
                    </div> -->

                    <div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_print" id="btn_print" value="Print" onclick='ToPdf();' style="width:100%;" />
                        </div>
                    </div>

                     <div class="col-md-1">
                         <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                     </div>
                </div>
            </div>
        </div>
        <div id="ShowList" class="table_responsive abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>