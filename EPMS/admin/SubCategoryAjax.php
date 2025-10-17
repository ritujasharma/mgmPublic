<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<?
require_once("../shared/shared_files.php");
extract($_POST);
if($_REQUEST['spcl_value']=='subcate')
{
	$ValidArray=['SubCatCode','SubCatName'];
	foreach($ValidArray as $HtmlEle)
	{?>
		<script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    include("SubCategoryTbl.php");
}

if($_REQUEST['spcl_value']=='delete_subcate')
{
	$del_id=$_REQUEST['del_id'];
	$DelCate="delete from CtSubCatMaster where SubCatId='$del_id' limit 1";
    $ResDel=fexecute($DelCate);
    if($ResDel)
    {
    	include("SubCategoryTbl.php");
       	new_alert('fa fa-success', 'Success', 'Sub-Category Deleted Succsessfully...!', 'Green', 'close','','','','');exit();
    }
    else 
    {
       include("SubCategoryTbl.php");
       new_alert('fa fa-warning', 'WARNING', 'Unable To Save Sub-Category Details...!', 'Red', 'close','','','','');
        exit();
    }


}
if($_REQUEST['spcl_value']=='SaveSubCate')
{
	$CdCode=get_val("select CdCode from " . TABLE_CODES . " WHERE CdType='CS' and CdId='$CdId' limit 1","CdCode");
	$chk_dupli=get_val("select count(*) as num from CtSubCatMaster where CdId='$CdId' and SubCatCode='$SubCatCode' and SubCatName='$SubCatName' and CdCode='$CdCode' limit 1","num");
	if($chk_dupli > 0)
	{
		include("SubCategoryTbl.php");
       	new_alert('fa fa-warning', 'WARNING', 'Duplicate Sub-Category Details Found...!', 'Red', 'close','','','',''); exit(); 
	}
	else
	{
		$Sqlsubcat="INSERT INTO `CtSubCatMaster`(`CdId`, `SubCatCode`, `SubCatName`,`CdCode`) VALUES ('$CdId','$SubCatCode','$SubCatName','$CdCode')";
	    $Ressubcat=fexecute($Sqlsubcat);
	    if($Ressubcat)
	    {
	    	include("SubCategoryTbl.php");
	       	new_alert('fa fa-success', 'Success', 'Sub-Category Saved Succsessfully...!', 'Green', 'close','','','','');
	       	$ValidArray=['SubCatCode','SubCatName'];
			foreach($ValidArray as $HtmlEle)
			{?>
				<script>$("#<? echo $HtmlEle;?>").val("");</script><?
		    }
	        exit();
	    }
	    else 
	    {
	       include("SubCategoryTbl.php");
	       new_alert('fa fa-warning', 'WARNING', 'Unable To Save Sub-Category Details...!', 'Red', 'close','','','','');
	        exit();
	    }
	}
	
}

?>