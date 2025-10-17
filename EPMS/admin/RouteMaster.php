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
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
</head>
<body>
<form method="post" name="RouteForm" id="RouteForm" autocomplete="off" class="form-group">
<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
<div class="container-fluid">
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Route Master</strong></div>
    <div class="panel-body" style="background-color:#eeeeee;">
        <?php $width=100/7; $style="style='padding:0px 5px 0px 1px; border:0px;'" ?>
        <div class="table-responsive">
            <div class="form-group col-md-2" id="RouteDiv">
                <label >Route Name<span style="color:red">*</span></label>
                <input type="text" name="RouteName" id="RouteName" value="<?echo $RouteName;?>" class="form-control input-sm" >
            </div>
            <div class="form-group col-md-2">
                <label>Incharge Name<span style="color:red">*</span></label>
                <input type="text" name="RouteIncName" id="RouteIncName" value="<?echo $RouteIncName;?>" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2">
                <label>Vehicle No.<span style="color:red">*</span></label>
                <input type="text" name="RouteVehNo" id="RouteVehNo" value="<?echo $RouteVehNo;?>" class="form-control input-sm">
            </div>
            <div class="col-md-1">
			    <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;"  onclick='return ajax_combo3("RouteMasterSave.php","#RouteForm","#Route_List","",".body_overlay","SaveRoute");'>
            </div>
            <div class="col-md-1">
				 <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:22px; width:100%;" /></a>
			</div>
        </div>
    </div>
</div>
<div id="Route_List" class="row"><? require("RouteMasterTbl.php");?></div>
<div class="panel panel-default">
<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Assign Route to Colleges</strong></div>
    <div class="panel-body" style="background-color:#eeeeee;">
    <div class="row">
        <div class="form-group col-md-2" id="DivRoute">
<?
            SelectRoute("",'1','','','form-control input-sm',$disabled,'RouteIdd','ajax_combo3("RouteMasterSave.php","#RouteForm","#DivDivison","",".body_overlay","RouteName")',"1");
?>
        </div>
        <div class="form-group col-md-2" id="DivDivison">
        <label>Division<span style="color:red">*</span></label>
<?
            select_division("1","1",$size,'form-control input-sm chosen',$disabled,$condition,'ajax_combo3("RouteMasterSave.php","#RouteForm","#DivDistrict","",".body_overlay","Division")',$name,"0");
?>
        </div>
        <div class="form-group col-md-2" id="DivDistrict">
        <label>District<span style="color:red">*</span></label>
<?
            select_district("1","1",$size,'form-control input-sm chosen',$disabled,$condition,'ajax_combo3("RouteMasterSave.php","#RouteForm","#DivTown","",".body_overlay","District")',$dependant,$name,$sel_division, $sel_state, "0");
?>
        </div>
        <div class="form-group col-md-2" id="DivTown">
        <label>Taluka<span style="color:red">*</span></label>
<?
            select_town("1","1",$size,'form-control input-sm chosen',$disabled," where CfTnDsId='$sel_district'",'ajax_combo3("RouteMasterSave.php","#RouteForm","#DivFaculty","",".body_overlay","Town")',"","0");
            
?>
        </div>
        <div class="form-group col-md-2" id="DivFaculty">
<?
           select_faculty("","1","","","form-control input-sm chosen",$disabled,'ajax_combo3("RouteMasterSave.php","#RouteForm","#CollegeList","",".body_overlay","Faculty")',"","","","0");
?>
        </div>
        <div class="form-group col-md-1">
            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" style="margin-top:22px; width:100%;"  onclick='return ajax_combo3("RouteMasterSave.php","#RouteForm","#DivPrevCgId","",".body_overlay","SaveClg");'>
        </div>
        <div class="form-group col-md-1">
            <div style="margin-top:25px;">
                <input class="btn btn-primary btn-sm" type="button" name="BtnPdf" id="BtnPdf" value="Pdf" onclick='GeneratePdf();' style="width:100%;" disabled/>
            </div>
        </div>
    </div>
    </div>
</div>
</div>
<div id="CollegeList" class="abc1"></div>
<div id="SaveMsg"></div>
<div id="DivPrevCgId"></div>
</form>
<script>
function getresult(Url,FormId,ResponseId,LoaderClass)
{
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
function DtlRoute(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3('RouteMasterSave.php','#RouteForm','#Route_List','#SaveMsg','.body_overlay','delete_route',Id);
			},
			cancel: function () {
			}
		}
	});
}
function GeneratePdf()
{
	$("#RouteForm").attr("target","_blank");
	$("#RouteForm").attr("action","RouteClgPdf.php");
	$("#RouteForm").submit();
}
ajax_combo3("RouteMasterSave.php","#RouteForm","#RouteDiv","",".body_overlay","MaxRoute");
/* ajax_combo3("RouteMasterSave.php","#RouteForm","#CollegeList","",".body_overlay","ShowClgList"); */
</script>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>