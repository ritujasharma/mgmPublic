<?
	$txt_acc_panno=get_val("select PanNo from ". TABLE_TBANK ." where TeacherId='$TeacherId' limit 1","PanNo");
	$readonly="";
	if($txt_acc_panno!="")
	{
		$readonly="readonly";
	}
?>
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
				<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_bank_det" id="btn_bank_det" onclick="return val_bank_det();">Save Bank Details</button>
			</div>
		</div>
	</div>
</div>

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