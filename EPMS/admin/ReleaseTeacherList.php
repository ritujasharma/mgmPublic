<?php
ini_set("display_errors","0");
require_once("../shared/config.php");
require_once("../shared/funclib/func_chklogs.php");
$fact_login=$_SESSION['froleid'];
$scrut_login=$_SESSION['scroleid'];
$hod_login=$_SESSION['hroleid'];
require_once("../shared/funclib/func_fetch.php");
require_once("../shared/funclib/func_combobox.php");
require_once("../shared/table_config.php");
require_once("../shared/header_menu2.php");
require_once("../shared/combo.php");
require_once("form_post.php");
$m_fac=$_SESSION['fac_id'];
$m_fac=explode(',',$m_fac);
if($sel_faculty==""){$m_sel_course="";}
$BtnSearch=$_REQUEST['BtnSearch'];
$search_text=$_REQUEST['search_text'];
?>
<!DOCTYPE html>
<html>
<head>
<link href="../css/pagination.css" rel="stylesheet" type="text/css" />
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
$(document).ready(function(){
  $("#myInput").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#myTable tr").filter(function() {
      $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
  });
});
</script>
</head>
<body oncontextmenu="return false">
<form name="exam_list" id="exam_list" method="post" autocomplete="off">
	<div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;">
                <div class="row">
                    <div class="form-group col-md-6" style="margin-bottom:0px;">
                        <strong>Relieved Teachers List</strong>
                    </div>
					<div class="form-group col-md-3" style="margin-bottom:0px;text-align:right;">
						<input class="form-control input-sm" name="search_text" id="myInput" type="text" placeholder="Enter To Search..." style="float: right;">
						
					</div>
					<div class="form-group col-md-3" style="margin-bottom:0px;text-align:left;">
						<input name="BtnSearch" id="BtnSearch" type="submit" class="btn btn-primary btn-sm" onclick="form.submit();" value="Search" />
						<a href="list_teacher.php" class="btn btn-danger btn-sm" >Back</a>
					</div>
                </div>
            </div>
            <div class="panel-body" style="background-color:#eeeeee;">
					<?
					if($BtnSearch=="Search" and $search_text!="")
					{
						$condition=" and (FullName like '%$search_text%' or MiddleName like '%$search_text%' or LastName like '%$search_text%' or Mobile like '%$search_text%' or EmailId like '%$search_text%')";
					}
						//pagination  
						$tbl_name="TeacherProfile";        //your table name
						//How many adjacent pages should be shown on each side?
						$adjacents = 2;
						$query = "SELECT COUNT(*) as num FROM $tbl_name where IsRelieved='1' $condition";
						$res=fexecute($query);
						$total_pages = farray_fetch($res);
						$total_pages = $total_pages[num];
						
						/* Setup vars for query. */
						$targetpage = "ReleaseTeacherList.php";     //your file name  (the name of this file)
						$limit = 15;                                 //how many items to show per page
						$page = $_GET['page'];
						
						if($page>$total_pages){
							$page=1;
						}

						if($page)
						   $start = ($page - 1) * $limit;             //first item to display on this page
						else
							$start = 0; 
						
						$SqlTeacherProfile="select * from $tbl_name where IsRelieved='1' $condition order by FullName limit $start, $limit";
						$ResTeacherProfile=fexecute($SqlTeacherProfile);
						$count_rec=fnum_rows($ResTeacherProfile);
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
				<table id="myTable" class="table table-hover table-bordered">
					<thead>
						<tr>
							<th style="padding: 2px;text-align:center;">No</th>
							<th style="padding: 2px; padding-left:5px;">Full Name</th>
							<th style="padding: 2px; padding-left:5px;">Mobile No.</th>
							<th style="padding: 2px; padding-left:5px;">Email Id</th>
							<th style="padding: 2px;text-align:center;">View Profile</th>
							<th style="padding: 2px;text-align:center;">Faculty Change</th>
							<!--<th style="padding: 2px;text-align:center;" width="10%">Add Teaching Experience</th>-->
						</tr>
					</thead>
					<tbody>

				<?		$m_count=0;
						while ($Data=farray_fetch($ResTeacherProfile))
						{
							$m_count++;
							extract($Data);
					?>
						<tr style="font-size: 13px;">
							<td style="padding:2px;padding-top: 5px;text-align:center;"> <?php echo $start + $m_count;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $Mobile;?></td>
							<td style="padding:2px; padding-left:5px;"><?php echo $EmailId;?></td>
							<td style="padding:2px;text-align:center;"><a href='teacher_profile.php?mode=edit&TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>&Rel=1'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a></td>
							<td style="padding:2px;text-align:center;">
								<a href="#" class="ModalDocumentViewerQuali" style="color:green; text-decoration:none;" data-toggle="modal" data-target="#ModalViewAllQualiDetails<? echo $TId; ?>" data-prod-id="ShowTblView<? echo $TId; ?>" data-id="<? echo $TId.'|'.$EncrTid; ?>" title="View Details"><i class="fa fa-eye" style="font-size:15px;padding-right:2px;" aria-hidden="true"></i></a>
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
						</tr>
					<? 
						} 
						if($m_count==0){
					?>
						<tr style="font-size: 13px;">
							<td colspan="5" style="padding:2px;padding-top: 5px;text-align:center; color:red;">No Records Found...!</td>
						</tr>
					<?
						}			
					?>
					</tbody>
				</table>
				<?echo $pagination;?>
            </div>
        </div>
    </div>
</form>
<?php include("../shared/footer.php");?>
</body>
</html>
<script>
	$(document).on("click", ".ModalDocumentViewerQuali", function () {
            var SpclPara = $(this).data('id');
            var DocumentName = '#'+$(this).data('prod-id');
            ajax_combo3("list_teacher_save.php","#exam_list",DocumentName,"",".body_overlay","ShowTblView",SpclPara);
        });
</script>