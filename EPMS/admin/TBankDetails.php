<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];
$TId= $_SESSION['TId'];
$TeacherId= $_SESSION['TeacherId'];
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
	.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;width: 100%;height: 100%;display: none;}
	.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>

function ToExcel()
{
    document.getElementById("TBankDetails").target = "_blank";
    document.TBankDetails.action = "TBankDetailssXls.php";
    document.TBankDetails.submit();
}
</script>
</head>
<body>
<form method="post" name="TBankDetails" id="TBankDetails" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
    <div class="panel panel-default" style="margin-bottom:10px;">
        <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Bank Details</strong></div>
        <div class="panel-body" style="background-color:#EEEEEE;" id="pbody_bank_det">
            <div class="row">
                <div class="form-group col-md-2">
                    <? 
                        if (PARAM_CONFIG_MODE=='KIMS_KARAD'){$comp=0;}else{$comp=1;}
                        select_acnt_type($refresh,$onclick,$label,'sel_acc_type',$comp); 
                    
                    ?>
                </div>
                <div class="form-group col-md-2">
                    <? input_type('Account Number','number','txt_acc_no','txt_acc_no',$txt_acc_no,'form-control input-sm','','','','',$disabled,'','','','',$style,'',$comp); ?>
                </div>
                <div class="form-group col-md-3">
                    <? input_type('Bank Name','text','txt_acc_bnk_name','txt_acc_bnk_name',$txt_acc_bnk_name,'form-control input-sm','','','','',$disabled,'','','','',$style,'',$comp); ?>
                </div>
                <div class="form-group col-md-5">
                    <? input_type('Branch Name and Address','text','txt_acc_br_name','txt_acc_br_name',$txt_acc_br_name,'form-control input-sm','','','','',$disabled,'','','','',$style,'',$comp); ?>
                </div>
            </div>
            <div class="row">
                <div class="form-group col-md-2">
                    <? input_type('Branch IFSC Code','text','txt_acc_br_ifsc','txt_acc_br_ifsc',$txt_acc_br_ifsc,'form-control input-sm','','','','',$disabled,'','','','',$style,'',$comp); ?>
                </div>
                <div class="form-group col-md-2">
                    <? input_type('Bank MICR Code','text','txt_acc_bnk_micr','txt_acc_bnk_micr',$txt_acc_bnk_micr,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
                </div>
                <div class="form-group col-md-3">
                    <? input_type('PAN Card No.','text','txt_acc_panno','txt_acc_panno',$txt_acc_panno,'form-control input-sm','','','','',$disabled,'','','','',$style,$readonly,$comp); ?>
                </div>
                <div class="form-group col-md-5">
                    <? input_type('Account Holder Name','text','txt_acc_hldr_name','txt_acc_hldr_name',$txt_acc_hldr_name,'form-control input-sm','','','','',$disabled,'','','','',$style,'',$comp); ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-8">
                <div class="loader_bank_det" style="display:none;">
                    <img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
                </div>
                    <?	
                        if($resins_TeacherBank and $is_ajax=="True")
                        {
                            echo "<h5 id='div_bank_det' style='color:green; margin-bottom:0px;'><b>Bank Details Added Successfully...!</b></h5>";
                        }
                        elseif($resdel_TeacherBank and $is_ajax=="True")
                        {
                            echo "<h5 id='div_bank_det' style='color:green; margin-bottom:0px;'><b>Bank Details Deleted Successfully...!</b></h5>";
                        }
                        elseif((!$resins_TeacherBank or !$resdel_TeacherBank)and $is_ajax=="True")
                        {
                            echo "<h5 id='div_bank_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
                        }
                    ?>
                </div>
                <div class="col-md-2">
                    <!-- <button type="button" style="float:right;" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#bank_demo">View Records</button> -->
                </div>
                <div class="col-md-2">
                    <button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_bank_det" id="btn_bank_det" onclick='ajax_combo3("TBankDetailsSave.php","#TBankDetails","#SaveMsg","",".body_overlay","SaveTBankDetails")'
                    />Save Bank Details</button>
                </div>
            </div>
        </div>
    </div>
    <div id="SaveMsg"></div>
        <div id="StudentList" class="table_responsive abc">
        </div>
        
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
    </div>
</form>
<div id="DivResponse"></div>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>
<!-- collapse -->
<div class="table-responsive" id="bank_demo">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Bank Name</th>
				<th>Branch Name</th>
				<th>Account No.</th>
				<th>Type</th>
				<th>IFSC Code</th>
				<th>MICR Code</th>
				<th>PAN No.</th>
				<th>Account Holder Name</th>
				<?if($ProfileVerified!="True")
				{?>
				<th style="text-align:center;">Action</th>
				<?}?>
			</tr>
		</thead>
		<tbody>
		<?
			$sql_TeacherBank="select * from ". TABLE_TBANK ." where TeacherId='$TeacherId'";
			$res_TeacherBank=fexecute($sql_TeacherBank);
			while($data_TeacherBank=farray_fetch($res_TeacherBank))
			{
				$Arr_BId[]=$data_TeacherBank['Id'];
				$Arr_BTeacherId[]=$data_TeacherBank['TeacherId'];
				$Arr_BnkAcntTyp[]=$data_TeacherBank['BnkAcntTyp'];
				$Arr_BnkAcntNo[]=$data_TeacherBank['BnkAcntNo'];
				$Arr_BnkName[]=$data_TeacherBank['BnkName'];
				$Arr_BnkBrName[]=$data_TeacherBank['BnkBrName'];
				$Arr_BnkBrIfsc[]=$data_TeacherBank['BnkBrIfsc'];
				$Arr_BnkMicr[]=$data_TeacherBank['BnkMicr'];
				$Arr_PanNo[]=$data_TeacherBank['PanNo'];
				$Arr_AcntHoldName[]=$data_TeacherBank['AcntHoldName'];
			}
			$m_cnt=0;
			foreach($Arr_BId as $bkey => $bvalue){
		?>
			<tr>
				<td style="text-align:center"><?echo ++$m_cnt;?></td>
				<td><? echo $Arr_BnkName[$bkey];?></td>
				<td><? echo $Arr_BnkBrName[$bkey];?></td>
				<td><? echo $Arr_BnkAcntNo[$bkey];?></td>
				<td><? echo $Arr_BnkAcntTyp[$bkey];?></td>
				<td><? echo $Arr_BnkBrIfsc[$bkey];?></td>
				<td><? echo $Arr_BnkMicr[$bkey];?></td>
				<td><? echo $Arr_PanNo[$bkey];?></td>
				<td><? echo $Arr_AcntHoldName[$bkey];?></td>
				
				
				<?
					if($ProfileVerified!="True")
					{
				?>
					<td style="text-align:center;">
						<!--<a href=""><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i></a>-->
						<? //echo " <b>|</b> ";?>
						<a href="#" onclick="return del_bank_det(<?echo $bvalue;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
					</td>
				<?}?>
			</tr>
		<?
			}
		?>
		</tbody>
	</table>
	<input type="hidden" name="IsBankDet" id="IsBankDet" value=<?echo $m_cnt;?> />
</div>