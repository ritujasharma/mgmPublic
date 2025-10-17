
<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$UsrRoleId='|'.$_SESSION['UsrRoleId'].'|';
$CgCode=$_SESSION['CgCode'];
?>
<html>
<head>
	<link rel="stylesheet" href="../css/styles.css">
	<script src="../js/choosen.js"></script>
    <style type="text/css">
    .mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
        padding: 2px;
        font-size:12px!important;
    }
    .wrap table {
    }
    table tr td {
        border: 1px solid #eee;
        font-size:12px!important;
    }
    table.head tr td {
        background: #eee;
    }
    .inner_table {
        height: 380px;
        overflow-y: auto;
    }

    .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;} 
	.body_overlay1 {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
    .body_overlay1 div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
    </style>
    <script> 
    function AssignPRNDoThis()
    {
        var checkboxes = document.getElementsByName('Approve[]');
        var button = document.getElementById('toggle');

        if(button.value == 'Select All'){
            button.value = 'Deselect All';
            for (var i in checkboxes){
                checkboxes[i].checked = 'FALSE';
            }
        }
        else{
            button.value = 'Select All';
            for (var i in checkboxes){
                checkboxes[i].checked = '';
            }
        }
    }
    </script>
    <link rel="stylesheet" href="../css/font-awesome.min.css">
</head>
<body>
<div class="container-fluid">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="body_overlay1"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<form method="Post" name="app_list" id="app_list" >
		<div class="panel panel-default">
		<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Generate PRN Module</strong></div>
		<div class="panel-body" style="background-color:#eeeeee;">
		<div class="row">
			<div class="col-md-2 form-group"><? 
				$onclick='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Fac","",".body_overlay","Faculty")';
				select_session('1','1',"",'form-control input-sm','0','',$onclick,'1'); ?>	
			</div>
			<div class="col-md-2 form-group" id="Fac"><? 
				$onclickFac='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Lvl","",".body_overlay","CoLVl")';
				select_faculty("","1","1","","form-control input-sm","",$onclickFac,'','','','1'); ?>
			</div>
			<div class="col-md-2 form-group" id="Lvl"><? 
				$onclickLvl='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Cour","",".body_overlay","Course")';
				select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level","","",$onclickLvl);?>
			</div>
			<div class="col-md-3 form-group" id="Cour"><? 
				select_course(" and CfLevelId='$sel_level' ","1","1","","form-control input-sm chosen","",'ajax_combo3("GenratePrnModuleSave.php","#app_list","#DivBranch","",".body_overlay","ShowBranch")','','','','1');?>
			</div>
            <div class="col-md-3 form-group" id="DivBranch">
                <? 
               	$onclickBr='ajax_combo3("GenratePrnModuleSave.php","#app_list","#DivExam","",".body_overlay","ShowExam")';
                select_branch("1","","","form-control input-sm",$disabled,"",$onclickBr,"",'1',"1",""); ?>
            </div>
			<div class="col-md-2 form-group" id="DivExam">
				<? 
				 if(!$_SESSION['CgCode'])
				 {
					 $onclickEm='ajax_combo3("GenratePrnModuleSave.php","#app_list","#Clg","",".body_overlay","Colg")';
				 }
				 else{
					 $onclickEm='ajax_combo3("GenratePrnModuleSave.php","#app_list","#PRN","",".body_overlay","PRNType")';
				 }
				select_exam("1","1","","form-control input-sm",$disabled,"",$onclickEm,"Exam","","","1");?>
			
			</div>
                    
			<?
			if(!$_SESSION['CgCode'])
			{?>
				<div class="col-md-3 form-group" id="Clg"><?
					$onclickClg='ajax_combo3("GenratePrnModuleSave.php","#app_list","#PRN","",".body_overlay","PRNType")';
					select_college("1","1","","form-control input-sm chosen ","","where CgId IN ( select CfCgId from ". TABLE_COCOLLEGES ." where CfCoId ='$m_sel_course')","",$onclickClg,"1","1","College");?>
				</div><?
			}
			?>
			
			<? 
			if(STATE_IN_PRN_GENRATION=='true')
			{?>
				<div class="col-md-3 form-group" id="State"><? 
					SelectCodes(" AND CdCode!='MKB' ",'1',"form-control input-sm","State",'ajax_combo3("GenratePrnModuleSave.php","#app_list","#PRN","",".body_overlay","PRNType")','1',"State","DO",$disabled,$multicheckbox);?>
				</div><?
			}?>
			
			<div class="col-md-2 form-group" id="PRN"><? 
				SelectCodes(" AND CdSpFlag LIKE '%$UsrRoleId%' ",$refresh,"form-control input-sm","PRNTYP",$onclick,'1',"PRN Type","PRNTYP",$disabled,$multicheckbox);?>
			</div>
			<div class="col-md-2 form-group" id="Reason" style="display:none;"><? 
				SelectCodes("",$refresh,"multiselect-ui  form-control input-sm","PRNRES",$onclick,'1',"Reason Type","PRNRES",$disabled,"1");
				?>
			</div>
			<div class="col-md-1 form-group" style="padding-top:25px;"> 
				<input type="button" style="width:100%;" class="btn btn-primary btn-sm" name="btn_approve" id="btn_approve" value="Save" onClick='ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","Approve");' disabled>
			</div>
			<div class="col-md-1 form-group" style="padding-top:25px;"> 
				<input type="button" style="width:100%;" class="btn btn-success btn-sm" name="btn_smssend" id="btn_smssend" value="Send SMS" onClick='ajax_combo3("GenratePrnModuleSave.php","#app_list","#res1","",".body_overlay","SendBulkSms");' disabled>
			</div>	
			<div class="col-md-1 form-group" style="padding-top:25px;"> 
				<a href="univ_home.php"><p class="btn btn-danger btn-sm" aria-hidden="true" style="color:white;">Cancel</p></a>
			</div>	
		</div>
		</div>
		</div>
		<div id="res1"> </div>
	</form>
</div>
</body>
</html>
<script type="text/javascript">
	$(".chosen").chosen();
</script>