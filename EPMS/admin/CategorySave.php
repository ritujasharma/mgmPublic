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
$TimeStamp=date('d-m-Y h:i:s A');
if($_REQUEST['spcl_value']=='ActionTyp')
{
	if($ActionTyp=='1')/////cate master
	{?>
		<script type="text/javascript">
			var DivHide=["#DivSubCateCode","#DivSubCatName","#DivSelCate","#DivSubSeq","#SubCatBtn",'#DivStatus','#DivDefaultVal','#DivHide'];
	    	var DivShow=["#DivCateName"];
	    	for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
	    	for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
			ajax_combo3("CategorySave.php","#Category","#DivCateName","",".body_overlay","CateName");
			ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","subcate");
		</script><?
	}
	elseif($ActionTyp=='2')///sub cate
	{
		$ValMasterCode="Sub-Caste Code";
		$ValMasterName="Sub-Caste Name";
		$ValMasterOrder="Sub-Caste Order No";?>
		<script type="text/javascript">
			ajax_combo3("CategorySave.php","#Category","#DivSelCate","",".body_overlay","CateCombo");
			ajax_combo3("CategorySave.php","#Category","#DivStatus","",".body_overlay","ShowStatus");
			ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","subcate");
	    	var DivHide=["#DivCateName","#DivDefaultVal"];
	    	var DivShow=["#DivSelCate","#DivSubCateCode","#DivSubCatName","#SubCatBtn","#DivStatus",'#DivSubSeq'];
			var ActionTyp='<? echo $ActionTyp;?>';
	    	for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
	    	for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
			$('#MasterCode').text('<? echo $ValMasterCode;?>');	
			$('#MasterName').text('<? echo $ValMasterName;?>');	
			$('#MasterOrder').text('<? echo $ValMasterOrder;?>');	
		</script><?	
	}
	elseif($ActionTyp=='3')//caste
	{
		$ValMasterCode="Caste Code";
		$ValMasterName="Caste Name";
		$ValMasterOrder="Caste Order";?>
		<script type="text/javascript">
			ajax_combo3("CategorySave.php","#Category","#DivSelCate","",".body_overlay","CateCombo");
			ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","subcate");
			ajax_combo3("CategorySave.php","#Category","#DivDefaultVal","",".body_overlay","DefaultCateCombo");
	    	var DivHide=["#DivCateName","#DivStatus",'#DivSubSeq'];
	    	var DivShow=["#DivSelCate","#DivSubCateCode","#DivSubCatName","#SubCatBtn","#DivDefaultVal"];
	    	for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
	    	for (i = 0; i < DivShow.length; i++) {	$(DivShow[i]).show();}
			$('#MasterCode').text('<? echo $ValMasterCode;?>');	
			$('#MasterName').text('<? echo $ValMasterName;?>');	
			$('#MasterOrder').text('<? echo $ValMasterOrder;?>');	
		</script><?	
	}
	else
	{?>
		<script type="text/javascript">
	    	var DivHide=["#DivCateName","#DivSubCateCode","#DivSubCatName","#DivSelCate",'#DivSubSeq','#DivStatus','DivDefaultVal'];
	    	for (i = 0; i < DivHide.length; i++) {	$(DivHide[i]).hide();}
		</script><?
		$ValidArray=['SubCatCode','SubCatName','CateCode','CateName','CdId'];
		foreach($ValidArray as $HtmlEle)
		{?>
			<script>$("#<? echo $HtmlEle;?>").val("");</script><?
	    }
	}
}


if($_REQUEST['spcl_value']=='ShowStatus')
{
	Sel_ActiveInActiveStatus('SubCateStatus');
}

if($_REQUEST['spcl_value']=='CateName')
{?>
	<div class="form-group col-md-2" >
	<label> Category Code</label><font style="color: red;">*</font>
	<input type="text" name="CateCode" id="CateCode" value="" class="form-control input-sm"  maxlength="20">
	</div>
	<div class="form-group col-md-3" >
		<label> Category Name</label><font style="color: red;">*</font>
		<input type="text" name="CateName" id="CateName" value="" class="form-control input-sm"  maxlength="200">
	</div>
	<div class="form-group col-md-2" >
		<label> Category Order No</label>
		<input type="number" name="CateSeq" id="CateSeq" value="" class="form-control input-sm" >
	</div>
	<div class="form-group col-md-2">
		<? Sel_ActiveInActiveStatus('CateStatus');?>
	</div>
	<div class="form-group col-md-3" style="padding-top: 25px;">
		<input type="button" name="Save" id="Save" value="Save" class="btn btn-primary btn-sm" onclick='ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","SaveCate")'>
		<input type="button" name="Cancel" id="Cancel" value="Cancel" class="btn btn-danger btn-sm" onclick='window.location.href="univ_home.php"'>
	</div>
<?
}

if($_REQUEST['spcl_value']=='CateCombo')
{
	if($ActionTyp=='3')//caste
	{
		$ComboClass="multiselect-ui";
		$MultiSelect='1';
	}
	else
	{
		$ComboClass="";$MultiSelect='';
	}?>
	<label >Category</label><font style="color: red;">*</font>
	<?  sel_property("CdId","select CatId,concat(CatCode,'-',CatName) as CatName from CtCatMaster WHERE CatType='1'",'CatId','CatName',$CdId,'1','0','',$ComboClass.' form-control input-sm','','ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","subcate")',$AllId,$AllLabel,$MultiSelect,$selectAllActive);
}
if($_REQUEST['spcl_value']=='DefaultCateCombo')
{
	$ComboClass="multiselect-ui";
	$MultiSelect='1';?>
	<label >Is Default</label><font style="color: red;">*</font>
	<?  sel_property("DefaultCate","select CatId,concat(CatCode,'-',CatName) as CatName from CtCatMaster WHERE CatType='1'",'CatId','CatName',$CdId,'1','0','',$ComboClass.' form-control input-sm','','ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","subcate")',$AllId,$AllLabel,$MultiSelect,$selectAllActive);
}

if($_REQUEST['spcl_value']=='subcate')
{
	$ValidArray=['SubCatCode','SubCatName'];
	foreach($ValidArray as $HtmlEle)
	{?>
		<script>$("#<? echo $HtmlEle;?>").val("");</script><?
    }
    include("CategoryTbl.php");
}

if($_REQUEST['spcl_value']=='Editsubcate')
{
	$id=$_REQUEST['del_id'];
	$SqlEdit="select * from CtCatMaster where CatId='$id' limit 1";
	$ResEdit=fexecute($SqlEdit);
	$EditData=farray_fetch($ResEdit);
	extract($EditData);


	?> 
	<script type="text/javascript">$("#Save").val("Update");
		$('#Save').attr('onclick','return ajax_combo3("CategorySave.php","#Category","#CateList","",".body_overlay","BtnEdit","<? echo $id; ?>")');
		$("#ActionTyp").val("<? echo $CatType; ?>");$('#ActionTyp').attr("disabled",true);

		$("#CateCode").val("<? echo $CatCode; ?>");$('#CateCode').attr("disabled",true);
		$("#CdId").val("<? echo $PCatId; ?>");$('#CdId').attr("disabled",true);
		$("#CateName").val("<? echo $CatName; ?>");$('#CateName').attr("disabled",false);
		$("#CateSeq").val("<? echo $CatSeq; ?>");$('#CateSeq').attr("disabled",false);
		$("#CateStatus").val("<? echo $IsActive; ?>");$('#CateStatus').attr("disabled",false);
		$("#SubCatCode").val("<? echo $CatCode; ?>");$('#SubCatCode').attr("disabled",true);
		$("#SubCatName").val("<? echo $CatName; ?>");$('#SubCatName').attr("disabled",false);
		$("#SubCateSeq").val("<? echo $CatSeq; ?>");$('#SubCateSeq').attr("disabled",false);
		$("#SubCateStatus").val("<? echo $IsActive; ?>");$('#SubCateStatus').attr("disabled",false);
	</script><?
	require_once("CategoryTbl.php");
}
if($_REQUEST['spcl_value']=='BtnEdit')
{
	$id=$_REQUEST['del_id'];
	$ActionTyp=get_val("select CatType from CtCatMaster where CatId='$id' limit 1","CatType");
	if($ActionTyp=='1')
	{
		$sql_up="UPDATE `CtCatMaster` SET  `CatName`='$CateName',`CatSeq`='$CateSeq',`IsActive`='$CateStatus' WHERE CatId='$id' ";
	}
	else
	{
		$sql_up="UPDATE `CtCatMaster` SET  `CatName`='$SubCatName',`CatSeq`='$SubCateSeq',`IsActive`='$SubCateStatus' WHERE CatId='$id' ";
	}
	
	$result_up=fexecute($sql_up);
	if ($result_up) 
	{
		?>
		<script type="text/javascript">
		$("#Save").val("Save");
		$('#ActionTyp').attr("disabled",false);
		$('#CateCode').attr("disabled",false);

		$("#CateName").val("");$('#CateName').attr("disabled",false);
		$("#CdId").val("");$('#CdId').attr("disabled",false);
		$("#SubCatCode").val("");$('#SubCatCode').attr("disabled",false);
		$("#CateCode").val("");$('#CateCode').attr("disabled",false);
		$("#SubCatName").val("");$('#SubCatName').attr("disabled",false);
		$("#SubCateSeq").val("");$('#SubCateSeq').attr("disabled",false);
		$("#SubCateStatus").val("");$('#SubCateStatus').attr("disabled",false);
		$("#CateSeq").val("");$('#CateSeq').attr("disabled",false);
		$("#CateStatus").val("");$('#CateStatus').attr("disabled",false);
		$("#ActionTyp").val("");$('#ActionTyp').attr("disabled",false);
		</script>
		<?
		new_alert('fa fa-check', 'SUCCESS', 'Category Details Updated Successfully...!', 'Green', 'close');
		exit();
	}
}
if($_REQUEST['spcl_value']=='delete_subcate2321')
{
	$del_id=$_REQUEST['del_id'];

	$IsUsedCate=get_val("select FormNo from icrregnforms  where SubCatId='$del_id' or CfAdmiCate='$del_id' or Caste='$del_id' limit 1","FormNo");
	if(!empty($IsUsedCate))
    {
    	include("CategoryTbl.php");new_alert('fa fa-success', 'Success', 'Category Is In Used.Unable to Delete the Record..!', 'red', 'close','','','','');exit();
    }

	if($ActionTyp=='1')/////cate master
	{
		$DelCate="delete from CtCatMaster where CatId='$del_id' limit 1";
		$DelSubCate="delete from CtCatMaster where PCatId='$del_id'";$ResSubDel=fexecute($DelSubCate);
	}
	if($ActionTyp=='2')/////subcate master
	{
		$DelCate="delete from CtCatMaster where CatId='$del_id' limit 1";	
	}
	
    $ResDel=fexecute($DelCate);
    if($ResDel)
    {
		if($ActionTyp=='1')
		{
			$Master="Category";
			$Data=array('Mode'=>'D', 'SmbId' =>$del_id);
			WebApi(WEB_API_MODE, $Master, $Data);
		}
    	include("CategoryTbl.php");
       	new_alert('fa fa-success', 'Success', 'Category Deleted Succsessfully...!', 'Green', 'close','','','','');exit();
    }
    else 
    {
       include("CategoryTbl.php");
       new_alert('fa fa-warning', 'WARNING', 'Unable To Save Sub-Category Details...!', 'Red', 'close','','','','');
        exit();
    }


}
if($_REQUEST['spcl_value']=='SaveCate')
{
	if($ActionTyp=='1')/////cate master
	{
		$ValidArray=['CateCode','CateName','CateStatus'];
		$chk_dupli=get_val("select count(CatId) as num from CtCatMaster where CatCode='$CateCode' and CatType='$ActionTyp'","num");
		$CateSql="INSERT INTO `CtCatMaster` VALUES ('','','$CateCode','$CateName','$CatNameM','$CateSeq','','$ActionTyp','$CateStatus','','')";
	}
	elseif($ActionTyp=='2')/////subcate master
	{
		$ValidArray=['CdId','SubCatCode','SubCatName','SubCateStatus'];
		$chk_dupli=get_val("select count(CatId) as num from CtCatMaster where CatCode='$SubCatCode' and CatType='$ActionTyp'","num");
		$CatCode=get_val("select CatCode from CtCatMaster WHERE CatType='1' and CatId='$CdId' limit 1","CatCode");
		$CateSql="INSERT INTO `CtCatMaster` VALUES ('','$CdId','$SubCatCode','$SubCatName','$CatName','$SubCateSeq','$CatCode','$ActionTyp','$SubCateStatus','1','1')"; //die();
	}
	elseif($ActionTyp=='3')//caste master
	{
		$ValidArray=['CdId','SubCatCode','SubCatName'];
		$chk_dupli=get_val("select count(CasteId) as num from CasteMaster where CasteCode='$SubCatCode' and CasteStat='1' limit 1","num");
		
		$CateSql="INSERT INTO `CasteMaster`(`CasteCode`, `CasteName`, `CategoryId`, `CasteStat`, `EntryStat`, `EntryBy`, `EntryTime`) VALUES ('$SubCatCode','$SubCatName','$CdId','1','E','$login_id','$TimeStamp')";
	}
	
	if($chk_dupli > 0)
	{
		new_alert('fa fa-check', 'WARNING', 'Duplicate Category / Caste Found...!', 'Red', 'close','','','',$Element);include("CategoryTbl.php"); $ValidArray=['SubCatCode','SubCatName','CateName','CateCode','CateSeq','SubCateSeq','CdId','SubCateStatus','CateStatus','DefaultCate'];
		foreach($ValidArray as $HtmlEle){?><script>$("#<? echo $HtmlEle;?>").val("");</script><? }exit();
	}
	foreach($ValidArray as $Element)
    {
        if($$Element=='')
        {
            new_alert('fa fa-check', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);include("CategoryTbl.php"); exit();
        }
	}

	$Rescat=fexecute($CateSql);
	$LastInsId = $conn->insert_id;
	
	if($Rescat)
    {
		if($ActionTyp=='1')
		{
			$Master="Category";
			$Data=array('Mode'=>'I', 'SmbId' =>$LastInsId, 'CategoryCode'=>$CateCode, 'CategoryName'=>$CateName, 'CategoryNameMarathi'=>$CatNameM, 'CategorySeq'=>$CateSeq, 'CategoryStatus'=>$CateStatus);
			WebApi(WEB_API_MODE, $Master, $Data);
		}
		
    	include("CategoryTbl.php");
       	new_alert('fa fa-success', 'Success', 'Category Saved Succsessfully...!', 'Green', 'close','','','','');
       	$ValidArray=['SubCatCode','SubCatName','CateName','CateCode','CateSeq','SubCateSeq','CdId','SubCateStatus','CateStatus'];
		foreach($ValidArray as $HtmlEle){?><script>$("#<? echo $HtmlEle;?>").val("");</script><? }
        exit();
    }
    else 
    {
       include("CategoryTbl.php");
       new_alert('fa fa-warning', 'WARNING', 'Unable To Save Category Details...!', 'Red', 'close','','','','');
        exit();
    }
}

?><script type="text/javascript">
$(function() {
    $('.multiselect-ui').multiselect({
        includeSelectAllOption: true
    });
});
</script>