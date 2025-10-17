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
        document.getElementById("MeritAllotmentMIS").target = "_blank";
        document.MeritAllotmentMIS.action = "MeritAllotmentMISRpt.php?A=PDF";
        document.MeritAllotmentMIS.submit();
    }
    function ToExcel()
    {
        document.getElementById("MeritAllotmentMIS").target = "_blank";
        document.MeritAllotmentMIS.action = "MeritAllotmentMISRpt.php";
        document.MeritAllotmentMIS.submit();
    }
</script>
</head>
<body>
<form method="post" name="MeritAllotmentMIS" id="MeritAllotmentMIS" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Merit Allotment MIS Report</strong>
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
                        select_session("1","","","","form-control input-sm",$disabled,'return ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdAdmModeId","",".body_overlay","Session");',"1"); 
                        ?>
	                </div>
	                <div class="col-md-4 form-group" id="TdAdmModeId">
	                    <?php
	                    SelectAdmModeType(" and  AdmModeType='$AdmModeType'",'1',"form-control input-sm",'AdmModeId','ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdFaculty","",".body_overlay","AdmissionModeId")','1',"Available Courses "); 
	                    ?>
	                </div>
	                <div class="form-group col-md-2" id="TdFaculty">
	                    <?php 
	                    select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdCourse","",".body_overlay","Faculty")',"","","","1"); 
	                    ?>
	                </div>
	                <div class="form-group col-md-2" id="TdCourse">
	                    <?php 
	                    select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdBranch","",".body_overlay","Course")',"","","","1"); 
	                    ?>
	                </div>
	                <div class="form-group col-md-2" id="TdBranch">
	                    <?php 
	                    select_branch("1","0","","form-control input-sm",$disabled,'','ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#TdCollege","",".body_overlay","Branch")',"","1"); 
	                    ?>
	                </div>
	                <?php if($_SESSION['CgId']==''){?>
                    <div class="form-group col-md-3" id="TdCollege"> 
                    <?php
                        $Condition=" where CfFcId like '%|$sel_faculty|%' and CgId in (select CfCgId from cocolleges where SnNo='$sel_session' and CfCoId='$sel_course' and CfBrId='$sel_branch')";
                        select_college("1","","","form-control input-sm",$disabled,$Condition,"",'ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#ShowMeritAllotmentList","",".body_overlay","ShowMeritAllotmentList")','1',$AllId,$AllLabel,$IncludeCgCode,"","");
                        $Condition="";
                    ?>
                    </div>
	                <?php }?>
	                <div class="form-group col-md-3" id="TdMeritListNo">
	                	<label style="padding-left:0;" class="control-label" for="textinput">MeritList No</label><span style="color:red"><b>*</b></span>
                        <select class="form-control input-sm" name="MeritListNo" id="MeritListNo" onchange='ajax_combo3("MeritAllotmentMISSave.php","#MeritAllotmentMIS","#ShowMeritAllotmentList","",".body_overlay","ShowMeritAllotmentList")'>
                        	<option value="">Select</option>
                        	<?php 
                        	$Sql = "SELECT distinct(MeritListNo) as MeritListNo from TempAllotMaster";
                        	$Res = fexecute($Sql);
                        	while($GetRes = farray_fetch($Res))
                        	{
                        		extract($GetRes);
                        		?>
                        			<option value="<?php echo $MeritListNo?>"><?php echo $MeritListNo;?></option>
                        		<?php
                        	}
                        	?>
                        </select>
	                </div> 
                    <div class="col-md-1">
                        <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
                    </div>
                </div>
            </div>
        </div>
        <input type="hidden" name="AdmModeType" value="<?php echo $AdmModeType;?>">
        <div id="ShowMeritAllotmentList" class="abc"></div>
        <div id="SaveMsg"></div>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>