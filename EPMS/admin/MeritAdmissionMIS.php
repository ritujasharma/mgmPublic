<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$AdmModeType = "2";//Merit Based Admission Mode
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
<script type="text/javascript">
	function ToPdf()
    {
        document.getElementById("MeritAdmissionMIS").target = "_blank";
        document.MeritAdmissionMIS.action = "MeritAdmissionMISRpt.php?A=PDF";
        document.MeritAdmissionMIS.submit();
    }
    function ToExcel()
    {
        document.getElementById("MeritAdmissionMIS").target = "_blank";
        document.MeritAdmissionMIS.action = "MeritAdmissionMISRpt.php";
        document.MeritAdmissionMIS.submit();
    }
</script>
</head>
<body>
<form method="post" name="MeritAdmissionMIS" id="MeritAdmissionMIS" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Merit Admission MIS Report</strong>
                        <div class="form-group col-md-2" style="text-align:right; margin-bottom:0px;float: right;">
						<button name="EntPdf" id="EntPdf" title="PDF"  onclick='ToPdf();' style="background-color: #ececec; border: #ededed;">
			                <i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 18px; "></i> PDF
			            </button>
						<button name="EntExcl" id="EntExcl" title="Excel"  onclick='ToExcel();' style="background-color: #ececec; border: #ededed;">
			                <i class="fa fa-file-excel-o" aria-hidden="true" style="color:#1e3561;font-size: 18px; "></i> 
                            Excel
			            </button>
					</div>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="form-group col-md-2" id="TdSession">
                    <?php 
                        select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#TdCollege","",".body_overlay","Session");',"1"); 
                    ?>
                    </div>
                    <div class="form-group col-md-3" id="TdCollege"> 
                    <?php
                        if ($_SESSION['CgId']!="") 
                        {
                            $sel_college = $_SESSION['CgId'];
                            $Condition=" where CgId ='$sel_college'";
                            $Colgdisabled = "disabled";
                        }
                        
                        select_college("1","","","form-control input-sm",$Colgdisabled,$Condition,"",'ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#TdAdmModeId","",".body_overlay","College")','1',$AllId,$AllLabel,$IncludeCgCode,"","");
                        $Condition="";
                        $Colgdisabled="";
                    ?>
                    </div>
                    <div class="col-md-4 form-group" id="TdAdmModeId">
                        <?php
                        SelectAdmModeType(" and  AdmModeType='$AdmModeType'",'1',"form-control input-sm",'AdmModeId','ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#TdCourse","",".body_overlay","AdmissionModeId")','1',"Available Courses "); 
                        ?>
                    </div>
                    <div class="form-group col-md-2" id="TdCourse">
                        <?php 
                        select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("MeritAdmissionMISSave.php","#MeritAdmissionMIS","#ShowMeritAdmissionList","",".body_overlay","ShowMeritAdmissionList")',"","","","1"); 
                        ?>
                    </div>
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="AdmModeType" value="<?php echo $AdmModeType;?>">
        <div id="ShowMeritAdmissionList" class="abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
<script>
    $(".abc").hide();
    $("#Entpdf").prop("disabled", true);
    $("#EntExcl").prop("disabled", true);
</script>
</body>
</html>