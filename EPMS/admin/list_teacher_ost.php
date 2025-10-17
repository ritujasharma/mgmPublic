<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
//require_once("../shared/funclib/func_chklogs.php");
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("form_post.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
$CgCode=$_SESSION['CgCode'];
if($_SESSION['froleid'] or $_SESSION['UsrRoleId']=='R3' or $_SESSION['UsrRoleId']=='R23')
{
	$sel_fac_ost=$sel_fac=$FacId=$_SESSION['fac_id'];
	$ArrFacId=array_filter(explode('|',$FacId));
	if(COLLEGE_MASTER_MODE=='HELATH_SCIENCE')
	{
		$sql_Colleges="select CgId from Colleges where CfFcId IN ( '" . implode($ArrFacId, "', '") . "' ) and CfCgAffTo='0'";
	}
	else
	{
		unset($Arr_FCgId);
		foreach($ArrFacId as $SingleFcId)
		{
			$SqlColleges1="select CgId from Colleges where CfFcId like '%|$SingleFcId|%' and CfCgAffTo='0'";
			$ResColleges1=fexecute($SqlColleges1);
			while($RowColleges1=farray_fetch($ResColleges1))
			{
				$Arr_FCgId[]=$RowColleges1['CgId'];
			}
		}
		$sql_Colleges="select CgId from Colleges where CgId IN ( '" . implode($Arr_FCgId, "', '") . "' )";
	}
	
	$res_Colleges=fexecute($sql_Colleges);
	while($data=farray_fetch($res_Colleges))
	{
		$Arr_CgId[]=$data['CgId'];
	}
	$condition=" where CgId IN ( '" . implode($Arr_CgId, "', '") . "' )"; //  and ProfileStat IN ('C','F','H')

	$clause=" and ";
	
	//$sel_appr_lvl="FL";
}
elseif($_SESSION['scroleid']){
	check_scrutny_logged();
}
elseif($_SESSION['hroleid']){
	$sql_Colleges="select CgId from Colleges where CfCgAffTo='0'";
	$res_Colleges=fexecute($sql_Colleges);
	while($data=farray_fetch($res_Colleges))
	{
		$Arr_CgId[]=$data['CgId'];
	}
	$condition=" where CgId IN ( '" . implode($Arr_CgId, "', '") . "' )"; // where ProfileStat IN ('F','H')
	$clause=" and ";
	
	//$sel_appr_lvl="HL";
}
elseif($_SESSION['CgCode']){
	$sel_fac=$_SESSION['CfFcId'];
	$condition=" where CgCode='$CgCode'"; // and ProfileStat IN ('T','C','F','H')
	$clause=" and ";
	
	$sel_appr_lvl="CL";
}
else{
	header("Location: ../index.php");
}


$BtnSearch=$_REQUEST['BtnSearch'];
$search_text=$_REQUEST['search_text'];
$sel_appr_stat=$_REQUEST['sel_appr_stat'];
if (!$_SESSION['CgCode']) 
{
	$sel_appr_lvl=$_REQUEST['sel_appr_lvl'];
}
?>
<!DOCTYPE html>
<html>
<head>
<link href="../css/pagination.css" rel="stylesheet" type="text/css" />
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style>
tr th {text-align:left;background-color: #d8d6d4;}
tr td {text-align:left;}
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 99999;position: absolute;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<script>
function ajax_combo1(ajax_php,form_name,element_id,spcl_value,message)
{
	$.ajax({
		type:"post",
		url:ajax_php.concat("?sel_stud="+spcl_value),
		data:$(form_name).serialize(),
		beforeSend: function() {
			$(".body_overlay").fadeIn();
		},
		success: function(response){
			$('.body_overlay').fadeOut("slow");
			$(element_id).html(response);
			if(response.indexOf("SUCCESS") > -1){ alert("Teacher Registration Done Successfully...!");  window.location.assign("list_teacher_ost.php");} else if(response.indexOf("FAIL") > -1){ alert("Something Went Wrong...!");  window.location.assign("list_teacher_ost.php"); }
		}
	});
}

$(document).ready(function(){
$("#search_text").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTableBody tr").filter(function() {
    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
});
});

</script>
</head>
<body oncontextmenu="return false">
	<div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
	<div class="container-fluid" style="position: relative;">
		<form name="exam_list" id="exam_list" method="post" autocomplete="off">
		<div class="panel panel-default">
			<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
				<div class="row">
					<div class="form-group col-md-9" style="margin-bottom:0px;">
						<strong>List Of Out Of State Teachers</strong>
					</div>
					<?
						$ColMd="col-md-2 col-md-offset-7";
						if($_SESSION['froleid'] or $_SESSION['UsrRoleId']=='R23' or $_SESSION['UsrRoleId']=='R3')
						{
							$ColMd="col-md-2";
					?>
						<!--<div class="form-group col-md-2" style="margin-bottom:0px;">
							<a href="ReleaseTeacherList.php" ><input type="button" class="btn btn-primary btn-xs" value="Relieved Teachers List" style="width:100%;"></a>
						</div>-->
						
						<div class="form-group col-md-3" style="margin-bottom:0px;">
							<input type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#OutStateT_Register" value="Out Of State Teacher Registration" style="width:100%;"/>
							<? include('OutStateT_Register.php');?>
						</div>
					 <? }?>
					<!--<div class="form-group <? // echo $ColMd;?>" style="margin-bottom:0px;">
						<input type="button" class="btn btn-primary btn-xs" data-toggle="modal" data-target="#myModal" value="New Teacher Registration" style="width:100%;"/>
						<? // include('mymodal.php');?>
					</div>-->
				</div>
			</div>
			<?
				if($sel_appr_lvl!="" or $sel_appr_stat!=""){
					if($sel_appr_lvl=="CL" and !$_SESSION['CgCode']){
						$condition="where CgId='$sel_college'";
						if($sel_appr_stat=="P"){
							$condition=$condition." $clause ProfileStat IN ('T')";
						}
						elseif($sel_appr_stat=="A"){
							$condition=$condition." $clause ProfileStat IN ('C','F','H')";
						}
						elseif($sel_appr_stat=="NS"){
							$condition=$condition." $clause ProfileStat IN ('NA') and LoginId!=''";
						}
					}elseif($sel_appr_lvl=="CL" and $_SESSION['CgCode']){
						//$condition="where CgId='$sel_college'";
						if($sel_appr_stat=="P"){
							$condition=$condition." $clause ProfileStat IN ('T')";
						}
						elseif($sel_appr_stat=="A"){
							$condition=$condition." $clause ProfileStat IN ('C','F','H')";
						}
						elseif($sel_appr_stat=="NS"){
							$condition=$condition." $clause ProfileStat IN ('NA') and LoginId!=''";
						}
					}
					elseif($sel_appr_lvl=="FL"){
						$condition="where CgId='$sel_college'";
						if($sel_appr_stat=="P"){
							$condition=$condition." $clause ProfileStat IN ('C')";
						}
						elseif($sel_appr_stat=="A"){
							$condition=$condition." $clause ProfileStat IN ('F','H')";
						}
						elseif($sel_appr_stat=="NS"){
							$condition=$condition." $clause ProfileStat IN ('NA') and LoginId!=''";
						}
					}elseif($sel_appr_lvl=="HL"){
						if($sel_appr_stat=="P"){
							$condition=$condition." $clause ProfileStat IN ('F')";
						}
						elseif($sel_appr_stat=="A"){
							$condition=$condition." $clause ProfileStat IN ('H')";
						}
						elseif($sel_appr_stat=="NS"){
							$condition=$condition." $clause ProfileStat IN ('NA') and LoginId!=''";
						}
					}

					if($BtnSearch=="Search" and $search_text!=""){
						$condition=$condition." and (FullName like '%$search_text%' or MiddleName like '%$search_text%' or LastName like '%$search_text%' or Mobile like '%$search_text%' or EmailId like '%$search_text%')";
					}
				}else{
					if($BtnSearch=="Search" and $search_text!=""){
						$condition=$condition." $clause (FullName like '%$search_text%' or MiddleName like '%$search_text%' or LastName like '%$search_text%' or Mobile like '%$search_text%' or EmailId like '%$search_text%')";
					}
				}
				//if($sel_appr_lvl==""){$sel_appr_stat="";}

				$QueryString="&sel_appr_stat=$sel_appr_stat&sel_appr_lvl=$sel_appr_lvl&BtnSearch=$BtnSearch&search_text=$search_text&sel_college=$sel_college";
			?>
			<div class="panel-body">
				<div class="col-md-12" style="padding-top:10px;">
					<? if (!$_SESSION['CgCode']) { ?>
					<div class="col-md-2">
						<?select_appr_lvl("1","","","form-control input-sm","","","",$Param);?>
					</div>
					<? } ?>
					
					<? if (($sel_appr_lvl=='CL' or $sel_appr_lvl=='FL') and !$_SESSION['CgCode']) 
					{?>
					<div class="col-md-3">
						<? select_college("1","0","","form-control input-sm chosen",""," where CfFcId IN ( '" . implode($ArrFacId, "', '") . "' )",'','','','','','','','','1'); ?>
					</div>
					<? }?>

					<div class="col-md-2">
						<?sel_chng_stat("1","","","form-control input-sm","","and CdCode!='R'","");?>
					</div>
					<div class="col-md-3">
						<div style="margin-top:24px;">
							<input type="text"  name="search_text" id="search_text" class="form-control input-sm" placeholder="Enter Here To Search" />
						</div>
					</div>
					<div class="col-md-2">
						<div style="margin-top:24px;">
							<input name="BtnSearch" id="BtnSearch" type="submit" class="btn btn-primary btn-sm" onclick="form.submit();" value="Search" />
						</div>
					</div>
				</div>
				

				<div class="col-md-12" style="padding-top:10px;">
				<? //pagination  
				$tbl_name="TeacherProfile";        //your table name
				//How many adjacent pages should be shown on each side?
				$adjacents = 2;
				
				/* First get total number of rows in data table. If you have a WHERE clause in your query, make sure you mirror it here. */
				if(($sel_appr_lvl=="" and $sel_appr_stat=="") or ($sel_appr_lvl!="" and $sel_appr_stat!="") or ($sel_appr_lvl!="" and $sel_appr_stat=="")){
					$query = "SELECT COUNT(*) as num FROM $tbl_name $condition and IsRelieved='0' and TeacherTyp='OST'";
					$res=fexecute($query);
				}
				$total_pages = farray_fetch($res);
				$total_pages = $total_pages[num];
				
				/* Setup vars for query. */
				$targetpage = "list_teacher_ost.php";     //your file name  (the name of this file)
				$limit = 10;                                 //how many items to show per page
				$page = $_GET['page'];
				
				if($page>$total_pages){
					$page=1;
				}

				if($page)
				   $start = ($page - 1) * $limit;             //first item to display on this page
				else
					$start = 0;                                //if no page var is given, set start to 0

				if(($sel_appr_lvl=="" and $sel_appr_stat=="") or ($sel_appr_lvl!="" and $sel_appr_stat!="") or ($sel_appr_lvl!="" and $sel_appr_stat=="")){
					 $query = "Select * from $tbl_name $condition and IsRelieved='0' and TeacherTyp='OST' order by FullName limit $start, $limit";
					$result =fexecute($query);
					$count_rec=fnum_rows($query);
					
				}	
				
				
				/* Setup page vars for display. */
				if ($page == 0) $page = 1;                    //if no page var is given, default to 1.
				$prev = $page - 1;                            //previous page is page - 1
				$next = $page + 1;                            //next page is page + 1
				$lastpage = ceil($total_pages/$limit);        //lastpage is = total pages / items per page, rounded up.
				$lpm1 = $lastpage - 1;                        //last page minus 1
				
				/* 
					Now we apply our rules and draw the pagination object.
					We're actually saving the code to a variable in case we want to draw it more than once.
				*/
				$pagination = "";
				if($lastpage > 1)
				{
					$pagination .= "<div class=\"pagination\">";
					//previous button
					if ($page > 1)
						$pagination.= "<a href=\"$targetpage?page=$prev$QueryString\"> Previous </a>";
					else
						$pagination.= "<span class=\"disabled\"> Previous </span>";
					
					//pages
					if ($lastpage < 7 + ($adjacents * 2))    //not enough pages to bother breaking it up
					{
						for ($counter = 1; $counter <= $lastpage; $counter++)
						{
							if ($counter == $page)
								$pagination.= "<span class=\"current\">  $counter </span>";
							else
								$pagination.= "<a href=\"$targetpage?page=$counter$QueryString\">   $counter </a>";                   
						}
					}
					elseif($lastpage > 5 + ($adjacents * 2))    //enough pages to hide some
					{
						//close to beginning; only hide later pages
						if($page < 1 + ($adjacents * 2))
						{
							for ($counter = 1; $counter < 4 + ($adjacents * 2); $counter++)
							{
								if ($counter == $page)
									$pagination.= "<span class=\"current\">  $counter </span>";
								else
									$pagination.= "<a href=\"$targetpage?page=$counter$QueryString\">  $counter</a>";                 
							}
							$pagination.= "...";
							$pagination.= "<a href=\"$targetpage?page=$lpm1$QueryString\">$lpm1</a>";
							$pagination.= "<a href=\"$targetpage?page=$lastpage$QueryString\">$lastpage</a>";  
						}
						//in middle; hide some front and some back
						elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
						{
							$pagination.= "<a href=\"$targetpage?page=1$QueryString\"> 1 </a>";
							$pagination.= "<a href=\"$targetpage?page=2$QueryString\"> 2 </a>";
							$pagination.= "...";
							for($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
							{
								if ($counter == $page)
									$pagination.= "<span class=\"current\">  $counter </span>";
								else
									$pagination.= "<a href=\"$targetpage?page=$counter$QueryString\">  $counter</a>";             
							}
							$pagination.= "...";
							$pagination.= "<a href=\"$targetpage?page=$lpm1$QueryString\"> $lpm1 </a>";
							$pagination.= "<a href=\"$targetpage?page=$lastpage$QueryString\"> $lastpage </a>"; 
						}
						//close to end; only hide early pages
						else
						{
							$pagination.= "<a href=\"$targetpage?page=1$QueryString\"> 1 </a>";
							$pagination.= "<a href=\"$targetpage?page=2$QueryString\"> 2 </a>";
							$pagination.= "...";
							for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)
							{
								if ($counter == $page)
									$pagination.= "<span class=\"current\">  $counter</span>";
								else
									$pagination.= "<a href=\"$targetpage?page=$counter$QueryString\">  $counter</a>";                    
							}
						}
					}
					
					//next button
					if ($page < $counter - 1)
						$pagination.= "<a href=\"$targetpage?page=$next$QueryString\"> Next </a>";
					else
						$pagination.= "<span class=\"disabled\"> Next </span>";
					$pagination.= "</div>\n";
				}?>
				
                <table style="color: black;font-family: Arial; max-width:100%" class="table table-bordered" id="myTableBody" >
					<tr style="color: black; font-size: 14px;">
						<th style="padding: 2px;text-align:center;" width="4%">No</th>
						<th style="padding: 2px; padding-left:5px;" width="20%">Full Name</th>
						<th style="padding: 2px; padding-left:5px;" width="5%">Mobile No.</th>
						<th style="padding: 2px; padding-left:5px;" width="10%">Email Id</th>
						<?if($_SESSION['froleid'] or $_SESSION['hroleid']) {?>
						<th style="padding: 2px; padding-left:5px;" width="5%">User Name</th>
						<th style="padding: 2px; padding-left:5px;" width="5%">Password</th>
						<?}?>
						<th style="padding: 2px;text-align:center;" width="5%">View Profile</th>
						<th style="padding: 2px;text-align:center;" width="10%">Action</th>
						<th style="padding: 2px;text-align:center;" width="10%">Activity</th>
						<!--<th style="padding: 2px;text-align:center;" width="10%">Add Teaching Experience</th>-->
					</tr>
                    <? $m_count=0;
                    while ($data = farray_fetch($result))
                    {
						$m_count++;
						$TId=$data['TId'];
						$TeacherId=$data['TeacherId'];
						$CgCode=$data['CgCode'];
						$FullName=$data['FullName'];
						$MiddleName=$data['MiddleName'];
						$LastName=$data['LastName'];
						$Mobile=$data['Mobile'];
						$EmailId=$data['EmailId'];	
						$LoginId=$data['LoginId'];	
						$TeacherTyp=$data['TeacherTyp'];
						//$EncrTid=PasswordEncryption($TId,$TId);	
					?>
						<tr style="font-size: 13px;">
							<td style="padding:2px;padding-top: 5px;text-align:center;"> <?php echo $start + $m_count;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $Mobile;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $EmailId;?></td>
							<?if($_SESSION['froleid'] or $_SESSION['hroleid']) {?>
							<td style="padding:2px; padding-left:5px;">
								<?php
								$str="select uname from CtLogin where login_id='$LoginId' limit 1";
								echo $UserName = get_val($str,'uname');
								?>	
							</td>
							<td style="padding:2px; padding-left:5px;">
								<?php
								$str="select upass from CtLogin where login_id='$LoginId' limit 1";
								$UserPass = get_val($str,'upass');
								
								if(PARAM_CONFIG_MODE=="MGM")
								{
									echo $enc_pass=PasswordDecryption($UserPass,PWDKEY);
								}
								else{
									echo base64_decode($UserPass);
								}
								?>	
							</td>
							<?}?>
							<td style="padding:2px;text-align:center;">
							<?
							if($TeacherTyp!="OST")
							{
							?>
								<a href='teacher_profile.php?mode=edit&TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>&nbsp;&nbsp;
							<?
							}
							elseif($TeacherTyp=="OST")
							{
							?>
								<a href='teacher_profile_ost.php?mode=edit&TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>&nbsp;&nbsp;
							<?
							}
							?>
								<a href="ApplAprForm.php?id=<? echo $TId;?>" target="_blank" style="color: red;" ><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a>
							</td>
							<? if ($_SESSION['UsrRoleId']!='R23') 
							{?>
							<td style="padding:2px;text-align:center;"><a href='ReleaseTeacher.php?TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>&Rel=1' style="color:red;" onclick="return confirm('Are You Sure')">Relieve</a>&nbsp;
								<a href='ReleaseTeacher.php?TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>&Rel=2' style="color:red;" onclick="return confirm('Are You Sure')" >Resign</a>&nbsp;
								<a href='ReleaseTeacher.php?TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>&Rel=4' style="color:red;" onclick="return confirm('Are You Sure')" >Retired</a>&nbsp;
								<a href='ReleaseTeacher.php?TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>&Rel=3' style="color:red;" onclick="return confirm('Are You Sure')" >Expired</a>
							</td>
							<? }else{ ?>
								<td></td>
							<? }?>
							<td style="padding:2px;text-align:center;">
								<a href="#" class="ModalDocumentViewerQuali" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewAllQualiDetails<? echo $TId; ?>" data-prod-id="ShowTblView<? echo $TId; ?>" data-id="<? echo $TId.'|'.$EncrTid.'|OST'; ?>" title="View Details"><i class="fa fa-eye" style="font-size:15px;padding-right:2px;" aria-hidden="true"></i></a>
							</td>
							<div id="ModalViewAllQualiDetails<? echo ($TId); ?>" class="modal fade" role="dialog" style="padding-bottom: 98px !important;">
							<div class="modal-dialog" style="left:auto !important; width:80% !important; height:2000% !important; padding-top:0px;">
								<div class="modal-content">
									<div class="modal-header">
										<button type="button" class="close " data-dismiss="modal">&times;</button>
										<h4 class="modal-title"><p id="TitleEdu<? echo ($TId); ?>" style="margin-bottom:0px;"> Change of Faculty </p></h4>
									</div>
									<div class="modal-body" id="ShowTblView<? echo ($TId); ?>"><? echo ($TId); ?></div>
								</div>
							</div>
						</div> 
							<!--<td style="padding:2px;text-align:center;"><a href='teaching_experience.php?mode=edit&TId=<?//echo base64_encode($TId);?>&TeacherId=<?//echo base64_encode($TeacherId);?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a></td>-->
						</tr>
					<? } 
					if($m_count==0){
					?>
						<tr style="font-size: 13px;">
							<td colspan="8" style="padding:2px;padding-top: 5px;text-align:center; color:red;">No Records Found...!</td>
						</tr>
					<?
					}	
					?>
                </table>
				 <?echo $pagination;?>
                <input type="hidden" name="mode" value="<? echo $m_mode;?>">
				</div>
            </div>
        </div>
		</form>
    </div>
<?php include ("../shared/footer.php");?>
<script type="text/javascript">
	$(".chosen").chosen();
	$(document).on("click", ".ModalDocumentViewerQuali", function () {
            var SpclPara = $(this).data('id');
            var DocumentName = '#'+$(this).data('prod-id');
            ajax_combo3("list_teacher_save.php","#exam_list",DocumentName,"",".body_overlay","ShowTblView",SpclPara);
        });
</script>
</body>
</html>