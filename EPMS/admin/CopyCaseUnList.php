<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$FormNo=$sid=$_SESSION['FormNo'];
$EfRgId=$_SESSION['RgNo'];
$m_uniq_id=$uniq_id=$_SESSION['uniq_id'];
$SnNo=get_val("select SnNo from Sessions where SnStatus='O' limit 1","SnNo");
$QuerySh="select ShStatus,ShExmId from Schedules where ShSnNo='$SnNo' and ShStatus > '4' and ShStatus < '8' ";
$ResSh=fexecute($QuerySh);
while ($DataCh=farray_fetch($ResSh)) 
{
	extract($DataCh);
	$ArrShExmId[]=$ShExmId;
}
$SchCon=" and ExmId in ( '" . implode($ArrShExmId, "', '") . "' )";
$FetchQuery="select * from CtStuExamAttend where RgNo='$EfRgId' and AtndFlag='3' and EntryFlag='E' and SnNo='$SnNo' $SchCon ";
$ResFetch=fexecute($FetchQuery);$Srno=0;
while ($FetchData=farray_fetch($ResFetch)) 
{
	extract($FetchData);
	$ArrEmId[]=$EmId;
	$ArrEsId[]=$EsId;
}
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
    .Print{
	border: none;
    background-color: #f5f5f5;
	float: right;
	font-size: 20px;
	}
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>

<script>
function ToPdf()
{
    document.getElementById("CopyCase").target = "_blank";
    document.CopyCase.action = "CopyCaseUnListPdf.php";
    document.CopyCase.submit();
}
</script>
</head>
<body>
<form method="post" name="CopyCase" id="CopyCase" autocomplete="off" class="form-group" >
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-12" style="margin-bottom:0px;">
                        <strong>Copy Case / Unfair Means Request List</strong>
                        <button  class="Print" name="Entpdf" id="Entpdf"  onclick='ToPdf();' ><i class="fa fa-file-pdf-o" aria-hidden="true" title="PDF" style="color:red;"></i></button>
			            <!-- <button class="Print" name="Excel" id="Excel"  onclick='PrintExcel();' disabled><i class="fa fa-file-excel-o" aria-hidden="true" title="Excel" style="color:green;"></i></button> -->
                    </div>
					
                </div>
            </div>
            <!-- <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                	<div class="form-group col-md-2">
                		<label>Exam Name <span style="color:red">*</span></label>
                        <? $ConDEx="EmId in ( '" . implode($ArrEmId, "', '") . "' )"; 
                        $sql_sem="select EmName, EmId from " . TABLE_EXAMS . " where $ConDEx  and EntryStat='1'";
                        $ResSem=fexecute($sql_sem);
                        ?>
                        <select class="form-control input-sm" name="EmId" id="EmId" onchange='ajax_combo3("CopyCaseUnSave.php","#CopyCase","#TdSubject","",".body_overlay","TdSubject")'>
                        	<option >Select</option>
                        	<?
                        		while ($DataSem=farray_fetch($ResSem)) 
                        		{
                        			$EmId=$DataSem['EmId'];
                        			$EmName=$DataSem['EmName'];
                        			?> 
                        				<option value="<?echo $EmId; ?>"> <? echo $EmName; ?></option>
                        			<?
                        		}
                        	?>
                        </select>
                    </div>

                    <div class="form-group col-md-2" id="TdSubject">
                        <? 
                        $condEsID=" EsId IN ( '" . implode($ArrEsId, "', '") . "' )";
                        $sqlsub="select EsId, EsName from ". TABLE_EXAMSUB . " where EsParent='0' and EsThPr='S' and EntryStat='1' and EsEmId='$EmId' and $condEsID";
                        $ResSub=fexecute($sqlsub);
                        ?>
                        <label>Subject <span style="color:red">*</span> </label>
                        <select class="form-control input-sm" name="Subject" id="Subject" onchange='ajax_combo3("CopyCaseUnSave.php","#CopyCase","#Remark","",".body_overlay","Remark")'>
                        	<option >Select</option>
                        	<?
                        		while ($DataSub=farray_fetch($ResSub)) 
                        		{
                        			$EsId=$DataSub['EsId'];
                        			$EsName=$DataSub['EsName'];
                        			?> 
                        				<option value="<?echo $EsId; ?>"> <? echo $EsName; ?></option>
                        			<?
                        		}
                        	?>
                        </select>
                    </div>
                    <div class="form-group col-md-2" id="Remark">
                    	<label>Remark Of <span style="color:red">*</span> </label>
                    	<input type="text" name="remk" id="remk" class="form-control input-sm" disabled="">
                    </div>
                	<div class="form-group col-md-4">
                     	<label>Description <span style="color:red">*</span></label>
                     	<textarea class="form-control" rows="3" id="Desc" name="Desc"></textarea>
                     	
                    </div>	
                	<div class="form-group col-md-1" id="SaveBtn">
                        <div style="margin-top:25px;">  
                            <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='ajax_combo3("CopyCaseUnSave.php","#CopyCase","#SaveMsg","",".body_overlay","SaveDetails")' style="width:100%;"/>
                        </div>
                    </div>
                    <div class="col-md-1">
                     	<a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" style="margin-top:25px; width:100%;" /></a>
                	</div>
                	</div>
                </div> -->
            </div>
        </div>
        <div id="ShowGlist" class="table_responsive abc">
            <? require("CopyCaseUnListTbl.php"); ?>
        </div>
        <div id="SaveMsg"></div>
    </div>
</form>
</body>
</html>