<?php
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
?>
<html>
<style>
 .mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
	font-size:12px!important;
}
/* .wrap table {
   width: 1280px;
} */

table tr td {
    border: 1px solid #eee; 
	font-size:12px!important;
}
table.head tr td {
    background: #eee;
}  .inner_table {
    height: 400px;
    overflow-y: auto;
} 
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 250%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
$(document).ready(function()
{ 
    $("#sel_stutype").change(function(){ $('#sel_crncy').val('');  });
    $("#sel_cgtype").change(function(){ $('#sel_crncy').val(''); $('#sel_stutype').val('');   });
    $("#sel_quota").change(function(){ $('#sel_crncy').val(''); $('#sel_stutype').val('');$('#sel_cgtype').val('');   });
    $("#sel_level").change(function(){ $('#sel_crncy').val(''); $('#sel_stutype').val('');$('#sel_cgtype').val(''); $('#sel_quota').val('');  });
    $("#sel_faculty").change(function(){ $('#sel_crncy').val(''); $('#sel_stutype').val('');$('#sel_cgtype').val(''); $('#sel_quota').val('');  $('#sel_level').val('');  });
    $("#sel_session").change(function(){ $('#sel_crncy').val(''); $('#sel_stutype').val('');$('#sel_cgtype').val(''); $('#sel_quota').val('');  $('#sel_level').val('');$('#sel_faculty').val('');  });
    $("#FeesLevel").change(function(){ $('#sel_crncy').val(''); $('#sel_stutype').val('');$('#sel_cgtype').val(''); $('#sel_quota').val('');  $('#sel_level').val('');$('#sel_faculty').val('');$('#sel_session').val('');  });
});
</script>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="fees_master" id="fees_master" method="POST" autocomplete="off">
<div class="container-fluid">
<div class="panel panel-default">
    <div class="panel-heading col-md-12" style="padding: 5px 0px 5px 0px;">
        <div class="col-md-8" style="margin-left:0px; padding-top:1px;"><b>Fees Master</b></div>
            <div class="form-group col-md-4" style="text-align:right; margin-bottom:0px;">
                <input style="height:22px;width:150px;" id="myInput" type="text" placeholder="Enter To Search...">
            </div>
        </div>
        <div class="panel-body" style="background-color:#EEEEEE; font-size:12px !important;">
        <div class="row">
            <div class="form-group col-md-2">
                <?	SelectCodes($condition,"1","form-control input-sm","FeesLevel",'ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowSession");',$compl,"Fees Level","FEESLVL");
               ?>
            </div>
            <div class="form-group col-md-2">
                <?php select_session('1','',$size,'form-control input-sm','0','','ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowFaculty");');?>
            </div>
            <div class="form-group col-md-2">
                <?	select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowLevel");');	?>
            </div>
            <div class="form-group col-md-2">
                <?select_level("","1","","","form-control input-sm ",$disabled,"Course Level","","",'ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowLevel")',$compl,$AllId,"");?>
            </div>
            <div class="form-group col-md-2" id="show_Quota">
                <?select_quota("1","","","form-control input-sm test1",$disabled,"",'ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowTbl");'); ?>
            </div>
            <div class="form-group col-md-4" id="show_course" disabled="true">
                <?select_course("","1","","","form-control input-sm","",$onclick,$label,$name,$value,$compl,$IsAcad,$IsExam,$IsBoth,"1",'',"",$NoDept,$IsLabel,$selectAllActive,""); ?>
            </div>

            <div class="form-group col-md-2">
                <?select_cgtype("1","","","form-control input-sm",$disabled,'','ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowTbl")'); ?>
            </div>
            <div class="form-group col-md-2">
                <?	select_studtype("","1","","","form-control input-sm",$disabled,'ajax_combo3("ElgFeesMasterSave.php","#fees_master","#show_fees","",".body_overlay","ShowTbl")');?>
            </div>
            <!-- <div class="form-group col-md-2">
                <?//select_currency("","","","","form-control input-sm",$disabled); ?>
            </div> -->

            <div class="form-group col-md-2" style="margin-top:22px;">
                <button class="btn btn-primary btn-xs" type="button" name="btn_save" onclick='ajax_combo3("ElgFeesMasterSave.php","#fees_master","#msg","",".body_overlay","FeesDetailsSave")' title="Click Here To Assign Subject...!">Save</button>
                <a href="univ_home.php"><input class="btn btn-danger btn-xs" type="button" name="btn_back" value="Back"/></a>
                <input type="submit" name="Print" id="Print" value="Print" class="btn btn-primary btn-xs" onclick="return PrintPdf();" formtarget="_blank" disabled>
            </div>
        </div>
    </div>
</div>
</div>
<div id="msg"></div>
<div class="col-md-12" id="show_fees"></div>
</div>
</form>
</body>
</html>