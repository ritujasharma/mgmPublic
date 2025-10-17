<table class="table table-hover">
  <tr>
  	<th>Sn.no</th>
    <th>Account Level</th>  
  	<th>College/University Name</th>
  	<th>Bank Title</th>
  	<th>Bank Name</th>
    <th>Banch Name</th>
  	<th>Email Id</th>
    <th>Contact No.</th>
    <th>Action</th>
  </tr>
  <tbody>
  	<?
	
	if($_SESSION['CgId']!="")
	{ 
	  $clgId=$_SESSION["CgId"];
	  $condition=" and BankAccCgId= '$clgId'";
	}
	else{
	  $condition=' ';
	}

  	$SqlClientDetails="select * from BankAccountMaster where BankAccStat='1' $condition"; 
  	$ResClientDetails=fexecute($SqlClientDetails);
  	$count=0;
  	while($DataClientDetails=farray_fetch($ResClientDetails))
  	{
  	  extract($DataClientDetails);
      if ($BankAccLevel == "1") {
        $AccLevelName="University";
      }else{
        $AccLevelName="College";
      }
      $ClgName=get_val("select CgName from Colleges where CgId='$BankAccCgId'","CgName");
      if ($ClgName=="") {
        $ClgName="-";
      }
  	?>
  	  <tr>
	    <td><? echo ++$count; ?></td>
      <td><? echo $AccLevelName; ?></td>
	    <td><? echo $ClgName; ?></td>
	    <td><? echo $BankAccTitle; ?></td>
	    <td><? echo $BankAccName; ?></td>
      <td><? echo $BankAccBranch; ?></td>
      <td><? echo $BankAccEmail; ?></td>
      <td><? echo $BankAccContactNo; ?></td>
	    <td style="text-align: center;">
		  <a href="#" onclick='return ajax_combo3("BankAcMasterSave.php","#BankAc","#BankAcDisplay","",".body_overlay","EditBankAc","<? echo $BankAccMId; ?>");'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>
		</td>
  	  </tr>
  	<? 
  	}
  	if ($count == 0) { ?>
  	  <tr>
  	  	<td colspan="5" style="color: red;text-align: center;">No Records Found...!</td>
  	  </tr>
  	<? } ?>
  </tbody>
</table>