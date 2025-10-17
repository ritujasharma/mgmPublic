<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$_SESSION['CgId'];
$_SESSION['fac_id'];
$style="padding-top: 23px;";
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script type="text/javascript">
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
    <form method="post" name="SubTechList" id="SubTechList" autocomplete="off" action="TechExcelFdata.php">
        <div class="container-fluid">
            <div class="panel panel-default">
                <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><b>Teacher Data In Excel Format</b><span style="float: right;">
                	<a href="univ_home.php"><input type="button" class="btn btn-danger btn-xs" value="Back"></a>
                </span></div>
                <div class="panel-body" style="background-color:#EEEEEE;">
                    <div class="row">
                    	
                        <div class="col-md-2" style="<? echo $style; ?>">
                            <input type="submit" name="print" id="btn_print" value="Export To Excel" class="btn btn-primary btn-sm" >
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid" id="teacherlist">
        </div>
    </form>
<script type="text/javascript">
	$(".chosen").chosen();
</script>
</body>
</html>