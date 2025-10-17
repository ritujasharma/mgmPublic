<div class="panel panel-default" style="margin-bottom:10px;">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Conference Details</strong></div>
	<div class="panel-body" style="background-color:#EEEEEE;" id="pbody_conf_det">
		<div class="row">
			<div class="form-group col-md-2">
				<? select_pubtype("Conference Level","ConfLvl"); ?>
			</div>
			<div class="form-group col-md-8">
				<? input_type('Conference Name','text','ConfName','ConfName',$ConfName,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? 	$Msg="Conference";
					input_type('Conference Date','date','ConfDate','ConfDate',$ConfDate,'form-control input-sm','','','','',$disabled,'','','onchange="return CheckDate(this.value,this.id,'."'$Msg'".');"','',$style,'','1'); 
				?>
			</div>
		</div>
		<div class="row">
			<div class="form-group col-md-4">
				<? input_type('Conference Venue','text','ConfVenue','ConfVenue',$ConfVenue,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-4">
				<? input_type('Conference Registration Number (If Any)','text','ConfRgNo','ConfRgNo',$ConfRgNo,'form-control input-sm','','','','',$disabled,'','','','',$style,''); ?>
			</div>
			<div class="form-group col-md-4">
				<? select_confrole("","","","form-control input-sm",$disabled,"",$onclick); ?>
			</div>
		</div>
		<div class="row">
			<div class="col-md-8">
			<div class="loader_conf_det" style="display:none;">
				<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
			</div>
				<?	
					if($resins_TeacherConf and $is_ajax=="True")
					{
						echo "<h5 id='div_conf_det' style='color:green; margin-bottom:0px;'><b>Conference Details Added Successfully...!</b></h5>";
					}
					elseif($resdel_TeacherConf and $is_ajax=="True")
					{
						echo "<h5 id='div_conf_det' style='color:green; margin-bottom:0px;'><b>Conference Details Deleted Successfully...!</b></h5>";
					}
					elseif((!$resins_TeacherConf or !$resdel_TeacherConf) and $is_ajax=="True")
					{
						echo "<h5 id='div_conf_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
					}
				?>
			</div>
			<div class="col-md-2">
				<!-- <button type="button" style="float:right;" class="btn btn-primary btn-sm" data-toggle="collapse" data-target="#conf_demo">View Records</button> -->
			</div>
			<div class="col-md-2">
				<button type="button" style="float:right;" class="btn btn-primary btn-sm" name="btn_conf_det" id="btn_conf_det" onclick="return val_conf_det();">Save Conference Details</button>
			</div>
		</div>
	</div>
</div>

<!-- collapse -->
<div class="table-responsive" id="conf_demo">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Name</th>
				<th>Level</th>
				<th>Date</th>
				<th>Venue</th>
				<th>Registration No.</th>
				<th>Participated As</th>
				<?if($ProfileVerified!="True")
				{?>
				<th style="text-align:center;">Action</th>
				<?}?>
			</tr>
		</thead>
		<tbody>
		<?
			$sql_TeacherConf="select * from ". TABLE_TCONF ." where TeacherId='$TeacherId'";
			$res_TeacherConf=fexecute($sql_TeacherConf);
			while($data_TeacherConf=farray_fetch($res_TeacherConf))
			{
				$Arr_CId[]=$data_TeacherConf['Id'];
				$Arr_CTeacherId[]=$data_TeacherConf['TeacherId'];
				$CConfLvl=$data_TeacherConf['ConfLvl'];
				if($CConfLvl=="I"){ $CConfLvl="International"; }
				elseif($CConfLvl=="N"){ $CConfLvl="National"; }
				$Arr_CConfLvl[]=$CConfLvl;
				$Arr_CConfName[]=$data_TeacherConf['ConfName'];
				$CConfDate=$data_TeacherConf['ConfDate'];
				$CConfDate=strtotime($CConfDate);
				if($CConfDate!=""){$CConfDate=date("d-m-Y", $CConfDate);}
				else{$CConfDate="Not Applicable";}
				$Arr_CConfDate[]=$CConfDate;
				$Arr_CConfVenue[]=$data_TeacherConf['ConfVenue'];
				$Arr_CConfRgNo[]=$data_TeacherConf['ConfRgNo'];
				$CConfRole=$data_TeacherConf['ConfRole'];
				$CConfRole=get_val("select CrName from CtConfRoleMaster where CrId='$CConfRole' limit 1","CrName");
				$Arr_CConfRole[]=$CConfRole;
			}
			$m_cnt=0;
			foreach($Arr_CId as $ckey => $cvalue){
		?>
			<tr>
				<td style="text-align:center"><?echo ++$m_cnt;?></td>
				<td><? echo $Arr_CConfName[$ckey];?></td>
				<td><? echo $Arr_CConfLvl[$ckey];?></td>
				<td><? echo $Arr_CConfDate[$ckey];?></td>
				<td><? echo $Arr_CConfVenue[$ckey];?></td>
				<td><? echo $Arr_CConfRgNo[$ckey];?></td>
				<td><? echo $Arr_CConfRole[$ckey];?></td>
				
				<?if($ProfileVerified!="True")
				{?>
				<td style="text-align:center;">
					<!--<a href=""><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i></a>-->
					<? //echo " <b>|</b> ";?>
					<a href="#" onclick="return del_conf_det(<?echo $cvalue;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
				</td>
				<?}?>
			</tr>
		<?
			}
		?>
		</tbody>
	</table>
</div>