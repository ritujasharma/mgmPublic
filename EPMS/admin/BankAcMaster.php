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
  .body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: absolute;left: 0;top: 0;width: 100%;height: 90vh;display: none;}
  .body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
</head>
<body>
  <div class="body_overlay">
    <div><img src="../images/loading11.gif" width="80px" height="80px"/></div>
  </div>
  <form method="post" name="BankAc" id="BankAc" autocomplete="off" class="form-group" target="_blank">
    <div class="container-fluid">
      <div class="panel panel-default">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
          <div class="row">
            <div class="form-group col-md-8" style="margin-bottom:0px;">
              <strong>Bank Account Master</strong>
            </div>
          </div>
        </div>
        <div class="panel-body" style="background-color:#eeeeee;">
          <div class="row">
            <? if($_SESSION['CgId']==""){ ?>
              <div class="form-group col-md-2">
                <label>Account Level</label>
                <? SelectCodes("","1","form-control input-sm","BankAccLevel",'ajax_combo3("BankAcMasterSave.php","#BankAc","#ClgDisp","",".body_overlay","CollegeDisp");',$compl,"","BankAccLvl"); ?>
              </div>
            <? } ?>
            <div class="form-group col-md-2">
              <label>Account Type</label>
              <? SelectCodes("","","form-control input-sm","BankAccType",$onclick,$compl,"","BankAccTyp"); ?>
            </div>
            <div class="form-group col-md-2">
              <label>Card Type</label>
              <? SelectCodes("","","form-control input-sm","BankAccDbCrType",$onclick,$compl,"","BankAcDbCr"); ?>
            </div>
            <div class="form-group col-md-2">
              <label>Account No</label>
              <input type='text' name="BankAccNo" id="BankAccNo" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2">
              <label>Account Title</label>
              <input type='text' name="BankAccTitle" id="BankAccTitle" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2">
              <label>Bank Name</label>
              <input type='text' name="BankAccName" id="BankAccName" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2">
              <label>Branch Name</label>
              <input type='text' name="BankAccBranch" id="BankAccBranch" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2">
              <label>IFSC Code</label>
              <input type='text' name="BankAccIfsc" id="BankAccIfsc" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2">
              <label>Email Id</label>
              <input type='text' name="BankAccEmail" id="BankAccEmail" class="form-control input-sm">
            </div>
            <div class="form-group col-md-2">
              <label>Contact No</label>
              <input type='number' name="BankAccContactNo" id="BankAccContactNo" class="form-control input-sm">
            </div>
            <div id="ClgDisp">
            </div>
            <div class="form-group col-md-2" style="margin-top: 25px;">
              <input class="btn btn-primary btn-sm" type="button" name="btn_save" id="btn_save" value="Save" onclick='return ajax_combo3("BankAcMasterSave.php","#BankAc","#BankAcDisplay","",".body_overlay","SaveBankAc");'/>
              <a href="univ_home.php"><input class="btn btn-danger btn-sm" type="button" name="btn_back" value="Back" /></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
  <div id="BankAcDisplay">
    <?php include 'BankAcMasterTbl.php'; ?>
  </div>
</body>
</html>