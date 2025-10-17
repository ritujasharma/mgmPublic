<?
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

if(COLLEGE_CAPTION!='' and COLLEGE_CAPTION!='COLLEGE_CAPTION')
{
    $label=COLLEGE_CAPTION;
}
else
{
    $label="College";
}
?>
<html>
<head>
<link rel="stylesheet" href="../jquery_confirm/dist/jquery-confirm.min.css">
<script src="../jquery_confirm/dist/jquery-confirm.min.js"></script>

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
function DelCollege(Id)
{
	$.confirm({
		icon: 'fa fa-trash',
		title: 'Delete',
		content: 'Are You Sure?',
		type: 'red',
		typeAnimated: true,
		buttons: {
			yes: function () {
				ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#SaveMsg","",".body_overlay","DeleteCollege",Id);
			},
			cancel: function () {
				
			}
		}
	});	
}
function AffStat()
{
	ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList");
}
function AffType()
{
    ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList");
}
function ToPdf()
{
    document.getElementById("CollegeMasterList").target = "_blank";
    document.CollegeMasterList.action = "CollegeMasterListPDF.php";
    document.CollegeMasterList.submit();
}
</script>
</head>
<body>
<form method="post" name="CollegeMasterList" id="CollegeMasterList" autocomplete="off" class="form-group">
    <div class="body_overlay" style="z-index:99999;"><div style="z-index:99999;"><img style="z-index:99999;" src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>List Of <?php echo $label; ?></strong>
                        <a href="CollegeMasterListXml.php" title="Excel" style="float: right;font-size: 20px;"><i style="color:#006600;" class="fa fa-file-excel-o" aria-hidden="true"></i></a>
                        <button name="Entpdf" id="Entpdf"  onclick='ToPdf();' style="float: right;background-color: #ececec; border: #ededed;" ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red; height: 15px; font-size: 20px; float: right;"></i></button>
                    </div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="col-md-2 form-group">
						<? select_state("1","","","form-control input-sm",$disabled,"",'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#TdDivision","",".body_overlay","State")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdDivision">
						<? select_division("1","","","form-control input-sm",$disabled," where StateId='$sel_state'",'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#TdDistrict","",".body_overlay","Division")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdDistrict">
						<? select_district("1","","","form-control input-sm",$disabled,"",'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#TdTown","",".body_overlay","District")'); ?>
					</div>
                    <div class="col-md-2 form-group" id="TdTown">
						<? select_town("1","","","form-control input-sm",$disabled," where CfTnDsId='$sel_district'",'ajax_combo3("CollegeMasterListSave.php","#CollegeMasterList","#CollegeList","",".body_overlay","ShowCollegeList")'); ?>
					</div>
                </div>
            </div>
        </div>
        <div id="CollegeList" class="table_responsive abc">
            <? require("CollegeMasterListTbl.php"); ?>
        </div>
        <div id="SaveMsg"></div>
		<? include('CollegeMasterModal.php'); ?>
		<script>
			$(document).on("click", ".open-AddBookDialog", function (){
				var CgId = $(this).data('id');
                var CgName = $(this).data('prod-id');
                $('#Id').val(CgId);
				$('#Name').text(CgName);
			});
		</script>
    </div>
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>