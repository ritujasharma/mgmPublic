<div class="panel panel-default" style="margin-bottom:10px;">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Publication Details (It is mandatory for teachers to fill in Current Academic Details & Experience Details with their designations)</strong></div>
	<div class="panel-body" style="background-color:#EEEEEE;" id="pbody_pub_det">
		<div class="row">
			<div class="form-group col-md-2">
				<? select_article_type(); ?>
			</div>
			<div class="form-group col-md-8">
				<? input_type('Title Of Article / Book','text','txt_pub_title','txt_pub_title',$txt_pub_title,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_pubtype("Article Type","sel_pub_type"); ?>
			</div>
		</div>
		<div class="row">
			<!-- <div class="form-group col-md-4">
				<? input_type('Name Of Author','text','txt_pub_author','txt_pub_author',$txt_pub_author,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-3">
				<? select_auth_type();?>
			</div> -->
			<div class="form-group col-md-5">
				<? input_type('Name Of Journal','text','ResPubJrName','ResPubJrName',$ResPubJrName,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('Volume No.','text','ResPubVolNo','ResPubVolNo',$ResPubVolNo,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('Issue No.','text','ResPubIssueNo','ResPubIssueNo',$ResPubIssueNo,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-3">
				<div class="row">
					<div class="form-group col-md-5">
						<? input_type('Page No. (From)','text','ResPubPgFrom','ResPubPgFrom',$ResPubPgFrom,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
					</div>
					<div class="form-group col-md-2 text-center" style="margin-top:27px;"> -- </div>
					<div class="form-group col-md-5">
						<? input_type('Page No. (To)','text','ResPubPgTo','ResPubPgTo',$ResPubPgTo,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
					</div>
				</div>
			</div>
		</div>
		<div class="row">
			<div class="form-group col-md-5">
				<? input_type('Name Of Publication','text','ResPubNamePub','ResPubNamePub',$ResPubNamePub,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-2">
				<? select_year("Year Of Publication","txt_pub_date","txt_pub_date",$disabled,"","1","1"); ?>
			</div>
			<div class="form-group col-md-5">
				<? input_type('Publication Number (ISSN No. / ISB No.)','text','txt_pub_no','txt_pub_no',$txt_pub_no,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
		</div>
		<div class="row">
			<div class="form-group col-md-3">
				<?
					$SqlExpDesig="select ExpDesig from TeacherExp where TeacherId='$TeacherId'";
					$ResExpDesig=fexecute($SqlExpDesig);
					while($DataExpDesig=farray_fetch($ResExpDesig))
					{
						$Arr_ExpDesId[]=$DataExpDesig['ExpDesig'];
					}
					
					$SqlTeacherAcadDesig="select DesigId from TeacherAcadDesig where TeacherId='$TeacherId'";
					$ResTeacherAcadDesig=fexecute($SqlTeacherAcadDesig);
					while($DataTeacherAcadDesig=farray_fetch($ResTeacherAcadDesig))
					{
						$Arr_AcadDesId[]=$DataTeacherAcadDesig['DesigId'];
					}
					
					if(sizeof($Arr_ExpDesId)>0 and sizeof($Arr_AcadDesId)>0)
					{
						$ArrFinalDesig=array_merge($Arr_ExpDesId,$Arr_AcadDesId);
					}
					elseif(sizeof($Arr_ExpDesId)>0 and sizeof($Arr_AcadDesId)<=0)
					{
						$ArrFinalDesig=$Arr_ExpDesId;
					}
					elseif(sizeof($Arr_ExpDesId)<=0 and sizeof($Arr_AcadDesId)>0)
					{
						$ArrFinalDesig=$Arr_AcadDesId;
					}
					
					
					
					$CfFacId=get_val("select CfFacId from ". TABLE_TPROFILE ." where TId='$TId' and TeacherId='$TeacherId' limit 1","CfFacId");
					$sql_CtAssignDesig="select DesId from CtAssignDesig where CfFacId='$CfFacId'";
					$res_CtAssignDesig=fexecute($sql_CtAssignDesig);
					while($data_CtAssignDesig=farray_fetch($res_CtAssignDesig))
					{
						$Arr_DesId[]=$data_CtAssignDesig['DesId'];
					}
					
					$Arr_DesId=array_intersect($Arr_DesId,$ArrFinalDesig);
					$condition=" and DesId IN ( '" . implode($Arr_DesId, "', '") . "' )";
					select_designation($condition,'','','','form-control input-sm',$disabled,'Designation At Publication','sel_pub_desig','sel_pub_desig','','1');
					$condition="";
				?>
			</div>
			<div class="form-group col-md-2">
				<? input_type('Number Of Authors','number','NoOfAuth','NoOfAuth',$NoOfAuth,'form-control input-sm','','','','',$disabled,'',"ajax_combo3('ajax_admin.php','#tprofile','#AuthList','','.body_overlay','NoOfAuthors');",'','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-7" id="AuthList">
				
			</div>
		</div>
		<!-- <div class="row">
			<div class="form-group col-md-2">
				<? //input_type('Publication Date','date','ResPubDate','ResPubDate',$ResPubDate,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
			<div class="form-group col-md-6">
				<? //input_type('Publication details','text','txt_pub_detail','txt_pub_detail',$txt_pub_detail,'form-control input-sm','','','','',$disabled,'','','','',$style); ?>
			</div>
			<div class="form-group col-md-8">
				<? //input_type('Publisher Name And Address','text','txt_pub_name','txt_pub_name',$txt_pub_name,'form-control input-sm','','','','',$disabled,'','','','',$style,'','1'); ?>
			</div>
		</div> -->
		<div class="row">
			<div class="col-md-8">
			<div class="loader_pub_det" style="display:none;">
				<img src="../images/loading.gif" alt="Loading..." width="40px" height="30px">
			</div>
				<?	
					if($resins_TeacherPub and $is_ajax=="True")
					{
						echo "<h5 id='div_pub_det' style='color:green; margin-bottom:0px;'><b>Publication Details Added Successfully...!</b></h5>";
					}
					elseif($resdel_TeacherPub and $is_ajax=="True")
					{
						echo "<h5 id='div_pub_det' style='color:green; margin-bottom:0px;'><b>Publication Details Deleted Successfully...!</b></h5>";
					}
					elseif((!$resins_TeacherPub or !$resdel_TeacherPub) and $is_ajax=="True")
					{
						echo "<h5 id='div_pub_det' style='color:red; margin-bottom:0px;'><b>Something Went Wrong, Please Try Again...!</b></h5>";
					}
				?>
			</div>
			<div class="col-md-7">
				<div class="table-responsive">
					<table id="myTable" class="table table-hover">
						<thead>
							<tr>
								<th style="text-align:center">Sr No.</th>
								<th>Type</th>
								<th style="text-align:center">Research Article</th>
								<th style="text-align:center">Book Published</th>
							</tr>
						</thead>
						<tbody style="background-color:white;">
							<tr>
								<td style="text-align:center">1.</td>
								<td>National</td>
								<td style="text-align:center"><? echo $NatRsrch=get_val("select count(Id) as NatRsrch from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='N' and ResArticleType='RESEARCH'","NatRsrch"); ?></td>
								<td style="text-align:center"><? echo $NatBook=get_val("select count(Id) as NatBook from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='N' and ResArticleType='BOOK'","NatBook"); ?></td>
							</tr>
							<tr>
								<td style="text-align:center">2.</td>
								<td>International</td>
								<td style="text-align:center"><? echo $INatRsrch=get_val("select count(Id) as INatRsrch from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='I' and ResArticleType='RESEARCH'","INatRsrch"); ?></td>
								<td style="text-align:center"><? echo $INatBook=get_val("select count(Id) as INatBook from TeacherRsrch where TeacherId='$TeacherId' and ResPubType='I' and ResArticleType='BOOK'","INatBook"); ?></td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="col-md-2 col-md-offset-3">
				<button type="button" style="float:right;margin-top:24px;" class="btn btn-primary btn-sm" name="btn_publ_det" id="btn_publ_det" onclick="return val_pub_det();">Save Publication Details</button>
			</div>
		</div>
	</div>
</div>

<!-- collapse -->
<div class="table-responsive" id="pub_demo">
	<table id="myTable" class="table table-hover">
		<thead>
			<tr>
				<th style="text-align:center">No.</th>
				<th>Article / Book Type</th>
				<th>Title Of Article / Book</th>
				<th>Article Type</th>
				<th>Name Of Authors</th>
				<th>Name Of Journal</th>
				<th>Volume No.</th>
				<th>Issue No.</th>
				<th>Page No.</th>
				<th>Name Of Publication</th>
				<th>Year Of Publication</th>
				<th>Publication Number (ISSN No. / ISB No.)</th>
				<th>Designation At Publication</th>
				<?if($ProfileVerified!="True")
				{?>
				<th style="text-align:center;">Action</th>
				<?}?>
			</tr>
		</thead>
		<tbody>
		<?
			$sql_TeacherRsrch="select * from ". TABLE_TRSRCH ." where TeacherId='$TeacherId'";
			$res_TeacherRsrch=fexecute($sql_TeacherRsrch);
			while($data_TeacherRsrch=farray_fetch($res_TeacherRsrch))
			{
				$Arr_RId[]=$data_TeacherRsrch['Id'];
				$Arr_RTeacherId[]=$data_TeacherRsrch['TeacherId'];

				$RResPubType=$data_TeacherRsrch['ResPubType'];
				if($RResPubType=="I"){ $RResPubType="International"; }
				elseif($RResPubType=="N"){ $RResPubType="National"; }
				$Arr_RResPubType[]=$RResPubType;

				$Arr_RResPubYear[]=$data_TeacherRsrch['ResPubYear'];
				$Arr_RResPubNo[]=$data_TeacherRsrch['ResPubNo'];
				
				//$Arr_RResPubDate[]=$data_TeacherRsrch['ResPubDate'];
				$RResPubDate=$data_TeacherRsrch['ResPubDate'];
				$RResPubDate=strtotime($RResPubDate);
				if($RResPubDate!=""){$RResPubDate=date("d-m-Y", $RResPubDate);}
				else{$RResPubDate="Not Applicable";}
				$Arr_RResPubDate[]=$RResPubDate;
				
				$Arr_RResPubTitle[]=$data_TeacherRsrch['ResPubTitle'];
				$Arr_RResPubDetail[]=$data_TeacherRsrch['ResPubDetail'];
				$Arr_RResPubAddr[]=$data_TeacherRsrch['ResPubAddr'];

				$AthTyp=explode(",",$data_TeacherRsrch['ResAuthTyp']);
				$AthName=explode(",",$data_TeacherRsrch['ResAutbor']);
				$Ath="";
				foreach($AthTyp as $AKey => $AValue)
				{
					$Comma=", ";
					if(sizeof($AthTyp)==$AKey+1)
					{
						$Comma="";
					}
					$Ath=$Ath."".$AValue." : ".$AthName[$AKey].$Comma;
				}

				$Arr_RResAuthor[]=$Ath;
				
				$RResPubDesig=$data_TeacherRsrch['ResPubDesig'];
				$Arr_RResPubDesig[]=get_desig($RResPubDesig);
				$Arr_RResArticleType[]=$data_TeacherRsrch['ResArticleType'];
				$Arr_RResPubJrName[]=$data_TeacherRsrch['ResPubJrName'];
				$Arr_RResPubVolNo[]=$data_TeacherRsrch['ResPubVolNo'];
				$Arr_RResPubIssueNo[]=$data_TeacherRsrch['ResPubIssueNo'];
				$Arr_RResPubPgFrom[]=$data_TeacherRsrch['ResPubPgFrom'];
				$Arr_RResPubPgTo[]=$data_TeacherRsrch['ResPubPgTo'];
				$Arr_RResPubNamePub[]=$data_TeacherRsrch['ResPubNamePub'];
			}
			$m_cnt=0;
			foreach($Arr_RId as $rkey => $rvalue){
		?>
			<tr>
				<td style="text-align:center"><?echo ++$m_cnt;?></td>
				<td><? echo $Arr_RResArticleType[$rkey];?></td>
				<td><? echo $Arr_RResPubTitle[$rkey];?></td>
				<td><? echo $Arr_RResPubType[$rkey];?></td>
				<td><? echo $Arr_RResAuthor[$rkey];?></td>
				<td><? echo $Arr_RResPubJrName[$rkey];?></td>
				<td><? echo $Arr_RResPubVolNo[$rkey];?></td>
				<td><? echo $Arr_RResPubIssueNo[$rkey];?></td>
				<td align="center"><? echo $Arr_RResPubPgFrom[$rkey]." - ".$Arr_RResPubPgTo[$rkey];?></td>
				<td><? echo $Arr_RResPubNamePub[$rkey];?></td>
				<td><? echo $Arr_RResPubYear[$rkey];?></td>
				<td><? echo $Arr_RResPubNo[$rkey];?></td>
				<td><? echo $Arr_RResPubDesig[$rkey];?></td>
				
				<?if($ProfileVerified!="True")
				{?>
				<td style="text-align:center;">
					<!--<a href=""><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:15px;"></i></a>-->
					<? //echo " <b>|</b> ";?>
					<a href="#" onclick="return del_pub_det(<?echo $rvalue;?>);"><i class="fa fa-trash-o" aria-hidden="true" style="color:black;font-size:15px;"></i></a>
				</td>
				<?}?>
			</tr>
		<?
			}
		?>
		</tbody>
	</table>
</div>
