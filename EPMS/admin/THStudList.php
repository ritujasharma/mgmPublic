<?
$ShowHeader='1';
$ShowFooter='1';
require_once("../shared/shared_files.php");

$CgId=$_SESSION['CgId'];
$CfFcId=$_SESSION['CfFcId'];

$ShowStudListFunc='ajax_combo3("ThStudListSave.php","#ThStudList","#TdCollege","",".body_overlay","Course1")';
if($_SESSION['CgId']!="")
{
    $ShowStudListFunc='ajax_combo3("ThStudListSave.php","#ThStudList","#TdBranch","",".body_overlay","Course2")';
}
?>
<html>
<head>
<link rel="stylesheet" href="../css/styles.css">
<script src="../js/choosen.js"></script>
<style type="text/css">
    .link {
		padding:5px 10px;
		background:#00b4cc;
		border:white 3px solid;
		/*border-left:0px;*/
		cursor:pointer;
		color:#21315e;
		font-weight:bold;
		font-family: "Times New Roman", Times, serif;
	}
	.link:hover {
		color:#21315e;
	}
	.disabled {
		cursor:not-allowed;
		color:#21315e;
	}
	.current {
		background:#d8d6d4;
		font-weight:bold;
		color:black;
	}
	.current:hover {
		color:black;
	}
	#pagination {
		margin-bottom:20px;
		/* float:right; */
        margin-left: 88%;
	}
	.dot {
		padding:5px 10px;
		background: transparent;
	}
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
    document.getElementById("ThStudList").target = "_blank";
    document.ThStudList.action = "ThStudListXls.php";
    document.ThStudList.submit();
}
function getresult(Url,FormId,ResponseId,LoaderClass) 
{        
	$.ajax({
	    url: Url,
	    type: "POST",
	    data: $(FormId).serialize(),
	    beforeSend: function(){$(LoaderClass).show();},
	    success: function(data){
	        $(ResponseId).html(data);
	        $(LoaderClass).hide();
	    },
	    error: function() 
	    {}          
	});
}
</script>
</head>
<body>
<form method="post" name="ThStudList" id="ThStudList" autocomplete="off" class="form-group">
    <div class="body_overlay"><div><img src="../images/loading11.gif" width="80px" height="80px"/></div></div>
    <div class="container-fluid">
        <div class="panel panel-default">
            <div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Thesis Students List</strong></div>
            <div class="panel-body" style="background-color:#eeeeee;">
                <div class="row">
                    <div class="row" id="abc">
                        <div class="table_responsive" >
                            <table id="myTable" class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>No.</th>
                                        <th>PR No.</th>
                                        <th>Student Name</th>
                                        <th>Name Of Examination</th>
                                        <th>Course</th>
                                        <th>Branch</th>
                                        <th>Exam</th>
                                        <th>Thesis No./Title/Abstract</th>
                                        <th style="text-align: center;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                if($_SESSION['CgId'])
                                {
                                $sel_college=$CgId;
                                }
                                
                                ?><script>$(".abc").show();</script><?
                            
                            //students list for assign evaluator//
                            $adjacents = 2;

                            $SqlTH="select count(*)  as num from ".TABLE_THESIS." where  RgNo IN (select RgNo from ".icrregnforms."  where RgNo=RgNo ) and App_Stat IN ('R','E') order by StuId ASC ";
                            
                            //$count=$Complete=$Pending=0;

                            $total_pages = farray_fetch(fexecute($SqlTH));
                            $total_pages = $total_pages[num];
                            $targetpage = "THStudList.php";     //your file name  (the name of this file)
                            $limit = 1;                                 //how many items to show per page
                            $page = $_GET['page'];
                            if($page) 
                            $start = ($page - 1) * $limit;             //first item to display on this page
                            else
                            $start = 0; 


                           $SqlTH="select * from ".TABLE_THESIS." where  RgNo IN (select RgNo from ".icrregnforms."  where RgNo=RgNo ) and App_Stat IN ('R','E') order by StuId ASC  LIMIT $start, $limit ";
                            $ResTH=fexecute($SqlTH);
                            if ($page == 0) $page = 1;                    //if no page var is given, default to 1.
                            $prev = $page - 1;                            //previous page is page - 1
                            $next = $page + 1;                            //next page is page + 1
                            $lastpage = ceil($total_pages/$limit);        //lastpage is = total pages / items per page, rounded up.
                            $lpm1 = $lastpage - 1;                        //last page minus 1
                            
                            $page_condi="";
                            $pagination = "";
                            if($lastpage > 1)
                            {    
                            $pagination .= "<div id=\"pagination\">";
                            
                            if ($page > 1) 
                                $pagination.= "<a href=\"$targetpage?page=$prev$page_condi\"> previous </a>";
                            else
                                $pagination.= "<span class=\"disabled\"> previous </span>";    

                            //pages    
                            if ($lastpage < 7 + ($adjacents * 2))    //not enough pages to bother breaking it up
                            {    
                                for ($counter = 1; $counter <= $lastpage; $counter++)
                                {
                                if ($counter == $page)
                                $pagination.= "<span class=\"current\">  $counter </span>";
                                else
                                $pagination.= "<a href=\"$targetpage?page=$counter$page_condi\">   $counter </a>";                    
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
                                                    $pagination.= "<a href=\"$targetpage?page=$counter$page_condi\">  $counter</a>";                    
                                            }
                                            $pagination.= "...";
                                            $pagination.= "<a href=\"$targetpage?page=$lpm1$page_condi\">$lpm1</a>";
                                            $pagination.= "<a href=\"$targetpage?page=$lastpage$page_condi\">$lastpage</a>";        
                                        }
                                        //in middle; hide some front and some back
                                        elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
                                        {
                                            $pagination.= "<a href=\"$targetpage?page=1$page_condi\"> 1 </a>";
                                            $pagination.= "<a href=\"$targetpage?page=2$page_condi\"> 2 </a>";
                                            $pagination.= "...";
                                            for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
                                            {
                                                if ($counter == $page)
                                                    $pagination.= "<span class=\"current\">  $counter </span>";
                                                else
                                                    $pagination.= "<a href=\"$targetpage?page=$counter$page_condi\">  $counter</a>";                    
                                            }
                                            $pagination.= "...";
                                            $pagination.= "<a href=\"$targetpage?page=$lpm1$page_condi\"> $lpm1 </a>";
                                            $pagination.= "<a href=\"$targetpage?page=$lastpage$page_condi\"> $lastpage </a>";        
                                        }
                                        //close to end; only hide early pages
                                        else
                                        {
                                            $pagination.= "<a href=\"$targetpage?page=1$page_condi\"> 1 </a>";
                                            $pagination.= "<a href=\"$targetpage?page=2$page_condi\"> 2 </a>";
                                            $pagination.= "...";
                                            for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)
                                            {
                                                if ($counter == $page)
                                                    $pagination.= "<span class=\"current\">  $counter</span>";
                                                else
                                                    $pagination.= "<a href=\"$targetpage?page=$counter$page_condi\">  $counter</a>";                    
                                            }
                                        }
                                    }
                                                                
                                //next button
                                if ($page < $counter - 1) 
                                    $pagination.= "<a href=\"$targetpage?page=$next$page_condi\">&nbsp; next </a>";
                                else
                                    $pagination.= "<span class=\"disabled\"> next </span>";
                                $pagination.= "</div>\n";        
                            }
                            $m_count=1;
                            $sr_no=0;
                            while($DataTH=farray_fetch($ResTH))
                            {
                                extract($DataTH);
                                $sr_no=$sr_no+1;
                                $SnName=GetSnName($StuSnNo);
                                //for stud name//
                                $SqlICR="select Name,Father,FormNo,EmId from icrregnforms where RgNo='$RgNo'";
                                $ResICR=fexecute($SqlICR);
                                $DataICR=farray_fetch($ResICR);
                                extract($DataICR);
                                $ExmId=get_val("select ExmId from CtAdmsnForm where RgNo='$RgNo'","ExmId");
                                $ExmName=GetExmName($ExmId);
                                $EmName=GetMasterName(Exams,$EmId);
                                $CfBrId=GetMasterId(branch,$EmId);
                                $CfCoId=GetMasterId(Courses,$CfBrId);
                                $BrName=GetMasterName(branch,$CfBrId);
                                $CoName=GetMasterName(Courses,$CfCoId);
                                $StudName=$CfLastName." ".$Name." ".$Father;
                                $password=base64_decode($password);
                                if(PARAM_CONFIG_MODE=='MGM')
                                {
                                    $StudName=$Name;
                                    
                                }
                                elseif(PARAM_CONFIG_MODE=='MUHS')
                                {
                                    $StudName=$FullName;
                                }
                                $Topic=get_val("select Topic from ".TABLE_THESIS." where RgNo='$RgNo' limit 1","Topic");
                            
                            ?>
                                <tr>
                                    <!-- <td><? echo ++$count; ?></td> -->
                                    <td><? echo $sr_no+$start; ?></td>
                                    <td><? echo $RgNo; ?></td>
                                    <td><? echo $StudName; ?></td>
                                    <td><?echo $ExmName;?></td>
                                    <td><? echo $CoName; ?></td>
                                    <td><? echo $BrName; ?></td>
                                    <td><? echo $EmName; ?></td>
                                    <td>
                                        <? echo "Manuscript:MST-".$SnName."-". $FormNo;?>
                                        <br>
                                        <? echo "Title:" .$Topic;?>
                                    </td>
                                    <td style="text-align: center;">
                                        <?
                                        $chk=get_val("select count(ThesisId) as chkcnt from ".TABLE_GUIDE_DETAILS." where ThesisId='$StuId' and App_Stat='Y'","chkcnt");
                                        if ($chk==0)
                                        {?> 
                                            Assign Evaluator
                                        <?}
                                        elseif ($chk!=0)
                                        {?>
                                            <a href="THAssignEval.php?A=<?echo base64_encode($StuId);?>&mode=admin" >Assign Evaluator</a>
                                        <?}
                                        ?>
                                    <td>    
                                </tr>
                            <?
                            }
                                    if($count==0){
                                    ?><tr>
                                    <td colspan="9" align="center"><p style="font-size:12px;color:red;">No Record Found..!</p></td><?}
                                    ?>
                                </tbody>
                            </table>
                            </div>
                            <?=$pagination?>
                            <div id="SaveMsg"></div>
                            <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" /> 
                            <!-- <input type='hidden' name='page_href' id='page_href' value='<? echo $page; ?>'> -->
                            
                            <div class="col-md-12">
                            <table id="myTable" class="table table-hover">
                                <tr>
                                    <th >Total No. Of Candidates: <? echo $count; ?></th>
                                </tr>
                            </table>
                        </div> 
                        <br><br>
                    </div>
                </div>
            </div>
        </div>
       <!-- <div id="StudentList" class="table_responsive abc">
        </div>
        <div id="SaveMsg"></div>
        <input type="hidden" name="EndOfSeq" id="EndOfSeq" value="" />  -->
    </div>
    
    <div id="StudentList" class="table_responsive abc">
    </div>
                      
</form>
<script type="text/javascript">
    $(".chosen").chosen();
</script>
</body>
</html>