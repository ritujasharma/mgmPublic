<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$hod_login=$_SESSION['hroleid'];
?>
<html>
<head>
<style>
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
    padding: 2px;
    font-size:12px!important;
}
.wrap table {
    width: 800px;
}
table tr td {
    border: 1px solid #eee;
    font-size:12px!important;
}
table.head tr td {
    background: #eee;
}

.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script src="../ajax_js.js"></script>
<script>
$(document).ready(function()
{
    $('.sel_cgtypes1').hide();
    $('.sel_cgtypes2').hide();
    $('.sel_cgtypes').hide();
    $('.sel_colleges').hide();
    $('.sel_lvl').hide();
    $('.sel_faculty').hide();
    $('.sel_session').hide();
    $('.abc').hide();

    $("#sel_faculty").change(function(){
        $("#sel_cgtype").val('');
        $("#sel_college").val('');
        $("#sel_level").val('');
    });

    $("#CutOffDateType").change(function(){
        $("#sel_session").val('');
        $("#sel_faculty").val('');
        $("#sel_college").val('');
        $("#sel_cgtype").val('');
        $("#sel_level").val('');
        $('.abc').hide();
    });

    $("#ctof_lvl").change(function(){
        $('.abc').hide();
        $('.sel_cgtypes').hide();
        $("#sel_session").val('');
        $("#sel_faculty").val('');
        $("#sel_college").val('');
        $("#sel_cgtype").val('');
        $("#sel_level").val('');
        $("#CutOffDateType").val('');

        var ctof_lvl=document.extcutoff.ctof_lvl.value;
        if(ctof_lvl=='CO')
        {
            $('.sel_session').show();
            $('.sel_faculty').show();
            $('.sel_lvl').show();  
            $('.sel_cgtypes').hide();
            $('.sel_colleges').hide();
        }
        else if(ctof_lvl=='CT')
        {
            $('.sel_cgtypes').show();
            $('.sel_session').show();
            $('.sel_faculty').show();
            $('.sel_lvl').show();
            $('.sel_colleges').hide();
        }
        else if(ctof_lvl=='CL')
        {
            $('.sel_colleges').show();
            $('.sel_cgtypes').show();
            $('.sel_session').show();
            $('.sel_faculty').show();
            $('.sel_lvl').show(); 
        } 
        else if(ctof_lvl=='COT')
        {
            $('.sel_session').show();
            $('.sel_cgtypes').hide();
            $('.sel_colleges').hide();
            $('.sel_lvl').hide();
            $('.sel_faculty').hide();

        }
    });

    $("#sel_session").change(function(){
        $("#sel_faculty").val('');
        $("#sel_college").val('');
        $("#sel_cgtype").val('');
        $('.abc').hide();
    });

    $("#sel_faculty").change(function(){
        var ctof_lvl=document.extcutoff.ctof_lvl.value;
        $("#sel_college").val('');
        $("#sel_cgtype").val('');
        $('.abc').hide();
    });  

    $("#sel_level").change(function(){
        var ctof_lvl=document.extcutoff.ctof_lvl.value;
        $("#sel_college").val('');
        $("#sel_cgtype").val('');
        $('.abc').hide();
        if(ctof_lvl=='CO')
        {
            ajax_combo3("ajax_ext_cutoff.php","#extcutoff","#show_course","",".body_overlay","faculty")
        }
    });

    $("#sel_cgtype").change(function(){
        $('.abc').hide();
        var ctof_lvl=document.extcutoff.ctof_lvl.value;
        if(ctof_lvl=='CT')
        {
            ajax_combo3("ajax_ext_cutoff.php","#extcutoff","#show_course","",".body_overlay","course")
        }
        else if(ctof_lvl=='CL')
        {
            ajax_combo3("ajax_ext_cutoff.php","#extcutoff","#college","",".body_overlay","colleges")
        }
    });

    $("#sel_session").change(function(){
        var ctof_lvl=document.extcutoff.ctof_lvl.value;
        $("#sel_college").val('');
        $("#sel_cgtype").val('');
        $('.abc').hide();
       
        if(ctof_lvl=='COT')
        {
            ajax_combo3("ajax_ext_cutoff.php","#extcutoff","#show_course","",".body_overlay","Colvl")
        }
    });
});

function date1(myDate,IsFirst)
{
    if(IsFirst=='0'){
        $('.a').val(myDate);
    }
}

function PrintAtnd()
{
    document.getElementById("extcutoff").target = "_blank";
    document.extcutoff.action = "CutoffDateReportPdf.php";
    document.extcutoff.submit();
}
</script>
</head>
<body>
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<form name="extcutoff" id="extcutoff" method="POST" autocomplete="off">
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign / Extend Cut Off Date</strong>
                <button class="btn btn-primary btn-xs" style="float:right;" name="assign" id="assign" onclick="PrintAtnd();">Print</button>
            </div>
            <div class="panel-body" style="background-color:#EEEEEE;">
                <div class="table-responsive">
                <div class="col-md-12">
                    <div class="col-md-2">
                        <label>Cutoff Level</label>
                        <select id="ctof_lvl" name="ctof_lvl" class="form-control input-sm">
                            <option value="">Select</option>
                            <option value="CO">Course Level</option>
                            <option value="CT">College Type</option>
                            <option value="CL">College Level</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <? SelectCtOfDtType($refresh,$required,$size,"form-control input-sm",$disabled,$condition,$onclick,"Cutoff Date Type",'CutOffDateType',$CutOffDateType); ?>
                    </div>
                    <div class="col-md-2 sel_session">
                        <? select_session("","","","form-control input-sm",$disabled); ?>
                    </div>
                    <div class="col-md-2 sel_faculty">
                        <? select_faculty("","","","","form-control input-sm",$disabled,''); ?>
                    </div>
                   <div class="col-md-2 sel_lvl">
                        <? select_level($condition,"","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl);?>
                    </div>
                    <div class="col-md-2 sel_cgtypes" id="faculty">
                        <? select_cgtype("","","","","form-control input-sm",$disabled,''); ?>
                    </div>
                    <div class="col-md-4 sel_colleges" id="college"> 
                        <? select_college("1","","","form-control input-sm",""," where CgId='1'","",'ajax_combo3("ajax_ext_cutoff.php","#extcutoff","#show_course","",".body_overlay","course")'); ?>
                    </div>
                    <div class="col-md-2">
                        <div style="margin-top:22px;">
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" onclick='ajax_combo3("ajax_ext_cutoff.php","#extcutoff","#show_course","#show_msg",".body_overlay","show_course")' title="Click here to assign...!" value="Save">
                            <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
                        </div>
                    </div>
                </div>
            </div>
            </div>
        </div>
    </div>
    <div id="show_course">
    </div>
</form>
</body>
</html>