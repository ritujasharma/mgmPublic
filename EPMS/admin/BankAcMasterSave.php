<?
require_once("../shared/shared_files.php");
extract($_POST);
$CgId=$_SESSION['CgId'];
$loginId=$_SESSION['login_id'];
$Created=date('Y-m-d h:i:s');

if($_SESSION['CgId']!="")
{ 
  $BankAccCgId=$CgId;
  $BankAccLevel='2';
}
else{
  $BankAccCgId=$sel_college;
}

if($_REQUEST['spcl_value']=="CollegeDisp")
{
  if ($BankAccLevel=="2") { ?>
    <script type="text/javascript">
      $('#ClgDisp').show();
    </script>
  <? } else{ ?>
    <script type="text/javascript">
      $('#ClgDisp').hide();
    </script>
  <? }?>
  <div class="form-group col-md-2">
  <?
  select_college("1","","","form-control input-sm",$disabled,"","",'ajax_combo3("BankAcMasterSave.php","#BankAc","#BankAcDisplay","",".body_overlay","College")');
  ?>
  </div>
  <?
}

if($_REQUEST['spcl_value']=="SaveBankAc")
{
  //check empty fields
  $ValidArray=['BankAccType','BankAccDbCrType','BankAccNo','BankAccTitle','BankAccName','BankAccBranch','BankAccIfsc','BankAccEmail','BankAccContactNo'];
  foreach($ValidArray as $Element)
  {
  	if($$Element=='')
  	{
  	  //include("BankAcMasterTbl.php");
  	  new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
  	  exit();
  	}
  }
  //insert details
  $SqlBankAc="insert into BankAccountMaster (`BankAccType`, `BankAccDbCrType`, `BankAccLevel`, `BankAccCgId`, `BankAccNo`, `BankAccTitle`,`BankAccName`,`BankAccBranch`, `BankAccIfsc`,`BankAccEmail`,`BankAccContactNo`,`BankAccStat`,`EntryStat`,`EntryBy`,`EntryTime`) values ('$BankAccType', '$BankAccDbCrType', '$BankAccLevel', '$BankAccCgId', '$BankAccNo', '$BankAccTitle','$BankAccName','$BankAccBranch', '$BankAccIfsc','$BankAccEmail','$BankAccContactNo','1','E','$loginId','$Created')";
  $ResBankAc=fexecute($SqlBankAc);
  include("BankAcMasterTbl.php");
  $ValidArray=['BankAccType','BankAccDbCrType','BankAccNo','BankAccTitle','BankAccName','BankAccBranch','BankAccIfsc','BankAccEmail','BankAccContactNo','sel_college'];
  foreach($ValidArray as $Element)
  {
	?><script>$("#<? echo $Element;?>").val("");</script><?
  }
  if($ResBankAc)
  {
	new_alert('fa fa-check', 'SUCCESS', "Bank Details Saved Successfylly...!", 'Green', 'close', $location);
	exit();
  }
  else
  {
	new_alert('fa fa-warning', 'WARNING', "Failed To Save Bank Details...!", 'Red', 'close', $location);
	exit();
  }
  include("BankAcMasterTbl.php");
}
//edit details
if($_REQUEST['spcl_value']=='EditBankAc')
{
  $del_id=$_REQUEST['del_id'];
  $SqlEditBankAc="select * from BankAccountMaster where BankAccMId='$del_id' limit 1";
  $ResEditBankAc=fexecute($SqlEditBankAc);
  $RowEditBankAc=farray_fetch($ResEditBankAc);
  extract($RowEditBankAc);
  $ValidArray=['BankAccLevel','BankAccType','BankAccDbCrType','BankAccNo','BankAccTitle','BankAccName','BankAccBranch','BankAccIfsc','BankAccEmail','BankAccContactNo'];
  foreach($ValidArray as $Element)
  {
  ?><script>$("#<? echo $Element;?>").val("<? echo $$Element;?>");</script><?
  } 
  $ValidArray1=['sel_college'];
  $ValidArrayVal=['BankAccCgId'];
  foreach($ValidArray1 as $HtmlEle1)
  {
    foreach($ValidArrayVal as $HtmlEleVal)
    {
      ?><script>$("#<? echo $HtmlEle1;?>").val("<? echo $$HtmlEleVal;?>");</script><?
    }
  }
  if($_SESSION['CgId']==""){
  if ($BankAccLevel=="2") { ?>
    <script type="text/javascript">
      $('#ClgDisp').show();
      ajax_combo3("BankAcMasterSave.php","#BankAc","#ClgDisp","",".body_overlay","CollegeDisp");
    </script>
  <? } else{ ?>
    <script type="text/javascript">
      $('#ClgDisp').hide();
    </script>
  <? } } ?>
  <script>
  $("#btn_save").val("Update");
  $('#btn_save').attr('onclick','return ajax_combo3("BankAcMasterSave.php","#BankAc","#BankAcDisplay","",".body_overlay","UpdateBankAc","<? echo $del_id;?>");');
  </script><?
  include("BankAcMasterTbl.php");
  exit();

}

//update details
if($_REQUEST['spcl_value']=='UpdateBankAc')
{
  $ValidArray=['BankAccLevel','BankAccType','BankAccDbCrType','BankAccNo','BankAccTitle','BankAccName','BankAccBranch','BankAccIfsc','BankAccEmail','BankAccContactNo'];
  foreach($ValidArray as $Element)
  {
    if($$Element=='')
    {
      new_alert('fa fa-warning', 'WARNING', 'Please Select / Enter All Fields...!', 'Red', 'close','','','',$Element);
      include("BankAcMasterTbl.php");
      exit();
    }
  }
  $del_id=$_REQUEST['del_id'];
  $SqlUpdateBankAc="update BankAccountMaster set BankAccLevel='$BankAccLevel', BankAccType='$BankAccType', BankAccDbCrType='$BankAccDbCrType', BankAccNo='$BankAccNo', BankAccTitle='$BankAccTitle', BankAccName='$BankAccName', BankAccBranch='$BankAccBranch', BankAccIfsc='$BankAccIfsc', BankAccEmail='$BankAccEmail', BankAccContactNo='$BankAccContactNo', BankAccCgId='$BankAccCgId' where BankAccMId='$del_id' limit 1";
  $ResUpdateBankAc=fexecute($SqlUpdateBankAc);
  
  $ValidArray=['BankAccType','BankAccDbCrType','BankAccNo','BankAccTitle','BankAccName','BankAccBranch','BankAccIfsc','BankAccEmail','BankAccContactNo','sel_college'];
  foreach($ValidArray as $Element)
  {
    ?><script>$("#<? echo $Element;?>").val("");</script><?
    ?><script>$("#<? echo $Element;?>").attr("disabled",false);</script><?
  }
  ?>
  <script>
  $("#btn_save").val("Save");
  $('#btn_save').attr('onclick','return ajax_combo3("BankAcMasterSave.php","#BankAc","#BankAcDisplay","",".body_overlay","SaveBankAc","<? echo $del_id;?>");');
  </script><?
  include("BankAcMasterTbl.php");
  if($ResUpdateBankAc)
  {
    new_alert('fa fa-check', 'SUCCESS', 'Bank Details Updated Successfully...!', 'Green', 'close', $location);
    exit();
  }
  else
  {
    new_alert('fa fa-warning', 'WARNING', "Failed To Update Bank Details...!", 'Red', 'close', $location);
    exit();
  }
}

?>