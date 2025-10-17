<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$form_type=$_REQUEST['form_type'];
?>
<html>
<head>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
    function getresult(Url,FormId,ResponseId,LoaderClass) {
            
            $.ajax({
                url: Url,
                type: "POST",
                data: $(FormId).serialize(),
                beforeSend: function(){$(LoaderClass).show();},
                success: function(data){
                    $(ResponseId).html(data);
                    $(LoaderClass).hide();
                },
                error: function() 
                {}          
            });
        }

    $(document).ready(function(){
    $("#myInput").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#myTableBody tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
    });
});
</script>
</head>
<body>
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <form method="post" name="AppAprlist" id="AppAprlist" autocomplete="off">
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Approval Application Format List</b><span style="float: right;"></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                        <div class="form-group col-md-2">
                            <? select_faculty("","1","","","form-control input-sm",$disabled,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#courselevel","",".body_overlay","FacChange")'); ?>
                        </div>
                        <div class="form-group col-md-2" id="courselevel">
					        <label>Course Level</label>
					        <?php sel_property("sel_level","select LevelDesc, LevelId from " . TABLE_COURSE_LEVEL,"LevelId","LevelDesc",$sel_level,"1","1","","form-control input-sm",$disabled,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#td_course","",".body_overlay","DeptList")');?>
				        </div>
                        <div class="form-group col-md-2" id="td_course">
                            <? select_course("","1","0","","form-control input-sm",$disabled,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#Dept","",".body_overlay","cts_course")',"","","","","","","","1","","","1"); ?>
                        </div>
                        <div class="form-group col-md-2" id="Dept">
                        <? 
                            $condition="where DeptFac='$sel_faculty' and DeptUgPg='$sel_level'";
                            select_dept($condition,"1","","","form-control input-sm",$disabled,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#sub","",".body_overlay","exp_dept")');
                            //$condition="";
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="sub">
                        <?
                            $condition=" where CfFacId='$sel_faculty' and CfCoId='$sel_course' and DeptLvl='$sel_level' and DeptId='$sel_dept'";
                            acad_sub("1","","","form-control input-sm",$disabled,$condition,'ajax_combo3("AppAplFromatajx.php","#AppAprlist","#form_t","",".body_overlay","tlist")',"Subject","sel_subject","sel_subject","1");
                            //$condition="";
                        ?>
                        </div>
                        <div class="form-group col-md-2" id="form_t">
                        	<label>Select Form Type</label>
                        	<select class="form-control input-sm" name="form_type" id="form_type" onchange='ajax_combo3("AppAplFromatajx.php","#AppAprlist","#teacherlist","",".body_overlay","tlist")'>
                        		<option value="">Select</option>
                        		<option value="PG" <? if($form_type=='PG'){?> selected <?} ?>>PG Recognition</option>
                        		<option value="UG" <? if($form_type=='UG'){?> selected <?} ?>>Approval</option>
                        	</select>
                        </div>
                        <div class="col-md-2">
                            <input class="form-control input-sm" name="myInput" id="myInput" type="text" placeholder="Enter To Search..." onkeyup='ajax_combo3("AppAplFromatajx.php","#AppAprlist","#teacherlist","",".body_overlay","tlist")'>
                        </div>
                        <div>
                        	<a href="univ_home.php" class="btn btn-danger btn-sm">Back</a></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid" id="teacherlist">
        </div>
        <input type="hidden" name="rowcount" id="rowcount" />
    </form>
</body>
</html>