<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");
$disabled1="";
$href="DataChkListPdf.php?sel_faculty=$sel_faculty&sel_course=$m_sel_course&sel_college=$sel_college&sel_session=$m_sel_session&sel_level=$sel_level";
$target="_blank";
extract($_POST);
?>
<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/font-awesome.min.css">
<style type="text/css">
.mytable>tbody>tr>td, .mytable>tbody>tr>th, .mytable>thead>tr>td, .mytable>thead>tr>th {
padding: 2px;
font-size:12px!important;
text-align:left;
/*width: 100%;*/  
}
table tr td {
border: 1px solid #eee;
font-size:12px!important;
text-align:left;
}
table.head tr td {
background: #eee; color: Black;font-family:arial;
}
table tr th{background-color: #d8d6d4;}
</style>
</head>
<body>
<div class="container-fluid">
<form method="Post" name="app_list" id="app_list" >
<div class="panel-heading col-md-12">
	<div class="col-md-2"><? select_session('1','1',"",'form-control input-sm','0','',''); ?></div>
	<div class="col-md-2"><? select_faculty("","1","1","","form-control input-sm",""); ?></div>
	<div class="col-md-2"><? select_level($condition,"1","1",$size,'form-control input-sm','0',"Course Level",$name,$value,$onclick,$compl); ?>
	</div>
	<?
		$SqlCourses = "select CfCoId , CoName ,CoCode from Courses where CfFcId='$sel_faculty' and CfLevelId='$sel_level' and IsExamDept='1'";
		$ResCourses = fexecute($SqlCourses);
		unset($ArrCfCoId);
		unset($ArrCoName);
		unset($ArrCoCode);
		while ($GetResCourses=farray_fetch($ResCourses)) 
		{
			extract($GetResCourses);
			$ArrCfCoId[]=$CfCoId;
			$ArrCoName[]=$CoName;
			$ArrCoCode[]=$CoCode;
		}

		$SqlColleges = "select CgId , CgName,CgCode from Colleges where CfFcId='$sel_faculty' and CfCgAffTo='1'";
		$ResColleges = fexecute($SqlColleges);
		unset($ArrCgId);
		unset($ArrCgName);
		while ($GetResColleges=farray_fetch($ResColleges)) 
		{
			extract($GetResColleges);
			$ArrCgId[]=$CgId;
			$ArrCgName[]=$CgName;
			$ArrCgCode[]=$CgCode;
		}
	?>
	<div class="col-md-2">
		<label>College</label>
		<select class="form-control input-sm" name="sel_college" id="sel_college" 0="" required="required" onchange="form.submit()">
			<option value="">Select</option>
			<option value="All" <? if($sel_college=="All"){?> selected <?}?> >All</option>
			<? foreach ($ArrCgId as $key2 => $value2) { ?>
			 <option value="<?echo $value2; ?>" <? if($sel_college==$value2){?> selected <?}?> ><?echo $ArrCgCode[$key2]." - ".$ArrCgName[$key2]; ?></option>
			<? } ?>
		</select>
	</div>
	<div class="col-md-2">
		<label>Course</label>
		<select class="form-control input-sm" name="sel_course" id="sel_course" 0="" required="required" onchange="form.submit()">
			<option value="">Select</option>
			<option value="All"  <? if($sel_course=="All"){?> selected <?}?> >All</option>
			<? foreach ($ArrCfCoId as $key => $value) { ?>
			<option value="<?echo $value; ?>" <? if($sel_course==$value){?> selected <?}?> ><?echo $ArrCoCode[$key]." - ".$ArrCoName[$key]; ?></option>
			<? } ?>
		</select>
	</div>
	<? if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!=""){ ?>
	<div class="col-md-2" style="margin-top:25px;"><a href="<? echo $href;?>" target="<? echo $target;?>"><i class="fa fa-file-pdf-o" aria-hidden="true" style="color:red;font-size: 25px"></i></a>&nbsp;&nbsp;&nbsp;
	</div><? } ?>
	<br><br><br><br>
	<? 
	//Assign doc code
	$condi="LevelId='0' and SnNo='$sel_session' and CoId='$sel_course' order by DocOrder asc";

	$sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
	$resAssi=fexecute($sqlAssi);
	 
		 if(mysql_num_rows($resAssi) > 0)
		 {
		    while($Assi=farray_fetch($resAssi)) {  $ArrDocId[]=$Assi['DocId']; $ArrIsCompl[]=$Assi['IsCompl'];}
		 }
		 else
		 {
		 	$condi="LevelId='$sel_level' and SnNo='$sel_session' and CoId='0' order by DocOrder asc ";
		     $sqlAssi="SELECT * FROM ".TABLE_AsignDoc." where $condi";
		    $resAssi=fexecute($sqlAssi);
		    while($Assi=farray_fetch($resAssi)) {  $ArrDocId[]=$Assi['DocId']; $ArrIsCompl[]=$Assi['IsCompl']; }
		 }
		 	
		$ImpDocId="'".implode("','", $ArrDocId)."'";
		$SqlDocList="select DocId,DocName,DocShName, Reportorder from CtListDoc where DocId in ($ImpDocId) and IsReport='1' order by Reportorder";
		$ResDocList=fexecute($SqlDocList);
		while($GetDocList=farray_fetch($ResDocList))
		{
			extract($GetDocList);
			$ArrayDocId[]=$DocId;
			$DocShName=$DocShName;
			if(!empty($DocShName))
			{
				$ArrayDocName[]=$DocShName;
				$ArrayReportorder[]=$Reportorder;
			}else{

			$ArrayDocName[]=$DocName;
			$ArrayReportorder[]=$Reportorder;
			}
		}
	?>

	<?
	if($sel_course=='All')
	{
		$ArrayOfCourses=$ArrCfCoId;    // arr of course id
	}
	elseif($sel_course!='All')
	{
		$ArrayOfCourses[]=$sel_course;    //single course id     
	}

	if($sel_college=='All')          
	{
		$ArrayOfColleges=$ArrCgId;    //arr of clg id
	}
	elseif($sel_college!='All')
	{
		$ArrayOfColleges[]=$sel_college;   //single clg id
	}
	
	if($sel_session!="" and $sel_faculty!="" and $sel_level!="" and $sel_college!="" and $sel_course!="")
	{
		foreach($ArrayOfColleges as $Index1 => $SingleCollege)
		{
			$ClgNameIndex=array_search($SingleCollege,$ArrCgId);
			$ClgName=$ArrCgName[$ClgNameIndex];
			foreach($ArrayOfCourses as $Index2 => $SingleCourse)
			{
				 $CheckData=get_val("select id from cocolleges where SnNo='$sel_session' and CfCgId='$SingleCollege' and CfCoId='$SingleCourse' limit 1","id");
				if($CheckData!='')
				{
					$CoNameIndex=array_search($SingleCourse,$ArrCfCoId);
					$CoName=$ArrCoName[$CoNameIndex];
					echo "<font color='green'>".$ClgName ." ( ".$CoName." ) </font>";
					?>
						<table width="100%" class="table mytable table-hover table-bordered">
							<tr>
								<th rowspan="2">Sr.No.</th>
								<th rowspan="2">Name of the Student as per Last Qualifying Degree</th>
								<th rowspan="2">Mobile</th>
								<th rowspan="2">Graduated from MUHS</th>
								<th rowspan="2">Organ Donor</th>
								<th rowspan="2">Quota</th>
								<th rowspan="2">Date of Admission</th>
								<th rowspan="2">Student Category</th>
								<th rowspan="2">Admitted under Category</th>
								<th rowspan="2">CET Type</th>
									<?
								foreach($ArrayDocId as $Index => $DocIds) 
								{
									$DocNames=$ArrayDocName[$Index];
									?>
									<th style="font-size: 22px;"><? echo $DocNames;?></th>
							 <? } ?>
								<th>Other if any</th>
								<th rowspan="2">Remark</th>
							</tr>
							<tr style="background-color: #d8d6d4;">
								<?foreach($ArrayDocId as $Index2 => $DocIds) 
								{ 
									$Reportorder=$ArrayReportorder[$Index2];?>
									<th style="font-size: 22px;"> <? echo "(". $Reportorder.")";?></th>
								<?  $x= $Reportorder+1; } ?>
									<th  style="font-size: 22px;"><?echo "(". $x.")"; ?></th>
							</tr>
							<?
							$SqlGetStud="select FormNo,uniq_id,RgNo,Name,Father,CfLastName,Mobile,IsMuhsStud,CfOrgDonate,Sex,uniq_id,BirthDate,Caste,CfAdmiCate,CfCetType,CfCetMk,app_date,CfQuotaId,CfState,CfIsProv,Branch,CfCastVal,CfCrmLayr,CfCastCert,CfAdmiDate from icrregnforms where CgId='$SingleCollege' and CfCoId='$SingleCourse' and BatchNo='$sel_session'";
							$ResGetStud=fexecute($SqlGetStud);
							$notfound = mysqli_num_rows($ResGetStud);
							if($notfound==0)
							{
								echo "</table><font color='red'><center>No Records Found...!</center></font>";
							}
							else 
							{
							
								while ($GetStud = farray_fetch($ResGetStud)) 
								{
									extract($GetStud);
									$QuotaName=get_val("Select QuotaName from " . TABLE_QUOTA . " where QuotaId='$CfQuotaId'","QuotaName");
									$CfAdmiDate = date("d-m-y", strtotime($CfAdmiDate));
									$CasteName=get_val("Select CatName from CtCatMaster where CatId='$Caste'","CatName");
									$AdmiCatName=get_val("select CatCode from ". TABLE_CATEMASTER ." WHERE CatType='1' and CatId='$CfAdmiCate'","CatCode");
									$CfCetTypeName=get_val("select EntName from ". TABLE_EntranceExm ." where EntId='$CfCetType'","EntName");
									if($IsMuhsStud=='0' or $IsMuhsStud==''){ $IsMuhsStud='N'; }else{ $IsMuhsStud='Y'; }
									if($CfOrgDonate=='0'){ $CfOrgDonate='N'; }else{ $CfOrgDonate='Y'; }
											?>
											<tr>
												<td><?echo ++$m_count; ?></td>
												<td><?echo $CfLastName." ".$Name." ".$Father; ?></td>
												<td><?echo $Mobile; ?></td>
												<td><?echo $IsMuhsStud; ?></td>
												<td><?echo $CfOrgDonate; ?></td>
												<td><?echo $QuotaName; ?></td>
												<td><?echo $CfAdmiDate; ?></td>
												<td><?echo $CasteName; ?></td>
												<td><?echo $AdmiCatName; ?></td>
												<td><?echo $CfCetTypeName; ?></td>
													<? 
												foreach ($ArrayDocId as $Index2 => $DocId2) 
												{
													$ChkUplodStatus = get_val("select DocId from doc_upload where FormNo='$FormNo' and uniq_id='$uniq_id' and DocId='$DocId2' limit 1","DocId");
												if($ChkUplodStatus != '')
												{
													$ChkUplodStatus = '';
												}
												else{
													$ChkUplodStatus='';
												}
												?>
												<td style="font-size: 22px;"><?echo $ChkUplodStatus;?></td>
											<? } ?>
											<td></td>
											<td></td>
											</tr>		
							  <?} 
							}
						if($notfound!=0)
						{
						?></table><?
						}
				}
		  	}
		}
	}
	
	?>
</div>
</form>
</div>
</body>
</html>
