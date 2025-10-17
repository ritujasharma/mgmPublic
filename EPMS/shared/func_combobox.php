
<?
$role=$_SESSION['user_role'];
if($role=='s')
{?>
        <script src="../js/ajax_func.js"></script>
<? }
else
{?>
    <script src="../js/ajax_func.js"></script>
<?}
ini_set("display_errors","1");
						//****This page consists of functions regarding COMBOBOXES****//

//======================================================================================================================================================================================
//                                             Function sel_property                                                                     //
//===================================================================================================================================//
//  Created By  :-Arun                                                                                                                     //
//  Created Date:-05/03/2013                                                                                                                    //
//  Modify By   :-                                                                                                                    //
//  Modify Date :-                                                                                                                    //
//  Discription :- This is the function that is use for creating a static dropdown or selsect box.                                    //
//                 In this function we have to pass total 6 parameter where each parameter having its own meanign.                   //
//                 Sach as                                                                                                           //
//                 ===========================================================================================                       //
//                 $selectname  :- It is the NAME of that select box or dropdown                                                     //
//                 $sql         :- It is the name of that SQL QUERY using this we get appropriate result                             //
//                 $optval      :- It is the OPTION Value for select box                                                             //
//                 $selval      :- It is the SELECTED Value for select box                                                           //
//                 $selectedval :- It is the MEMORY VARIABLE NAME for select box                                                     //
//                 $refresh     :- Use for refress the page according to selected value in select box                                //
//                                          If it is 0 there it will not referesh after the selection                                    //
//                                          If it is 1 there it will referesh after the selection & get appropite val
//				   $size		:-It is use for set size of select box.
//											if it is set it will change the size of select box
//											Otherwise it will take by default size for that select box
//				   $required    :-This is used if field is required(for validation purpose)
//											If it is 1 then field is rewuired
//											By default it is set to 0 that is not required. 
	//             (Note:-If you want to set only size for select box and don't want to validate select box as reuired field
	//						then you must have to set parameter for $required as following  eg."" )
//===================================================================================================================================//	
  function sel_property($selectname,$sql,$optval,$selval,$selectedval,$refresh,$required=0,$size=160,$m_bootstrap_css ,$onclick,$disable,$disable_option)
/*   ($selectname,$sql,$optval,$selval,$selectedval,$refresh,$required=0,$size=160,$m_bootstrap_css,$disabled,$onclick)
 */    { 
       ?>
        <select name="<?=$selectname;?>" id="<?=$selectname;?>" class="<?=$m_bootstrap_css;?>" <?if($size){?> style="width:<?echo $size;?>px" <?}?><? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?> <? echo $disable;?>>
            <option value="">Select</option>
            <?
				global $conn;			
                $result1 = $conn->query($sql);
				
				while($orow1 = $result1->fetch_assoc()) 
                {
                    $a1 =$orow1[$optval];
                    $a2 =$orow1[$selval];
					?>
                    <option value="<?=$a1;?>" <?if($disable_option=='1'){ echo "disabled"; } if($selectedval == $a1) {?> selected <?}?>><?=$a2;?></option>
				<?}?>
        </select>
    <?}
	
	function sel_propertys/* ($selectname,$sql,$optval,$selval,$selectedval,$refresh,$required=0,$size=160,$m_bootstrap_css ,$onclick,$disable,$disable_option) */
  ($selectname,$sql,$optval,$selval,$selectedval,$refresh,$required=0,$size=160,$m_bootstrap_css,$disabled,$onclick)
   { 
       ?>
        <select name="<?=$selectname;?>" id="<?=$selectname;?>" class="<?=$m_bootstrap_css;?>" <?if($size){?> style="width:<?echo $size;?>px" <?}?><? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?> <? echo $disable;?>>
            <option value="">Select</option>
            <?
				global $conn;			
                $result1 = $conn->query($sql);
				
				while($orow1 = $result1->fetch_assoc()) 
                {
                    $a1 =$orow1[$optval];
                    $a2 =$orow1[$selval];
					?>
                    <option value="<?=$a1;?>" <?if($disable_option=='1'){ echo "disabled"; } if($selectedval == $a1) {?> selected <?}?>><?=$a2;?></option>
				<?}?>
        </select>
    <?}


	//used for login////
	function Program($Department,$refresh,$required,$size,$m_bootstrap_css,$disabled)//for registration module
	{
		global $Department?>
		
		<select name="Department" id="Department" class="form-control input-sm" <?if($size){?> style="width:<?echo $size;?>px" <?}?> <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>>
			<option value="">Select</option>
			<!--<option value="p" <?if($Department=="p"){echo "selected";}?>>PG</option>-->
			<option value="u" <?if($Department=="u"){echo "selected";}?>>UG</option>
		</select><?
	}
/* 
    function sel_property1($selectname,$sql,$optval,$selval,$selectedval,$refresh,$required=0,$size=160,$m_bootstrap_css ,$onclick, $link, $nxt_id , $self_id,$form_id)
    { ?>
        <select name="<?=$selectname;?>" class="<?=$m_bootstrap_css;?>" <?if($size){?> style="width:<?echo $size;?>px" <?}?><? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if($onclick!=1){?>onchange='form.submit()'<?}elseif($onclick==1){ ?> onchange="ajax_drop1('<? echo $link ?>',this.value,'<? echo $nxt_id ?>','<? echo $self_id ?>','<? echo $form_id?>')"
        <?} } ?> >
            <option value="">Select</option>
            <?
                global $conn;           
                $result1 = $conn->query($sql);
                
                while($orow1 = $result1->fetch_assoc()) 
                {
                    $a1 =$orow1[$optval];
                    $a2 =$orow1[$selval];
                    ?>
                    <option value="<?=$a1;?>"<?if($selectedval == $a1) {?> selected <?}?>><?=$a2;?></option>
                <?}?>
        </select>
    <?}

	
    function sel_property2($selectname,$sql,$optval,$selval,$selectedval,$refresh,$required=0,$size=160,$m_bootstrap_css ,$onclick, $link, $nxt_id , $self_id)
    { ?>
        <select name="<?=$selectname;?>" class="<?=$m_bootstrap_css;?>" <?if($size){?> style="width:<?echo $size;?>px" <?}?><? if($required=="1"){?> required="required" <?}?><?if($refresh==1){ if($onclick!=1){?>onchange='form.submit()'<?}elseif($onclick==1){ ?> onchange="ajax_drop1(this.value,'<? echo $link ?>','<? echo $nxt_id ?>','<? echo $self_id ?>')"
        <?} } ?> >
            <option value="">Select</option>
            <?
                global $conn;           
                $result1 = $conn->query($sql);
                
                while($orow1 = $result1->fetch_assoc()) 
                {
                    $a1 =$orow1[$optval];
                    $a2 =$orow1[$selval];
                    ?>
                    <option value="<?=$a1;?>"<?if($selectedval == $a1) {?> selected <?}?>><?=$a2;?></option>
                <?}?>
        </select>
    <?}
 */
	/*function sel_course()
    { //echo "test";
        $m_sql="SELECT w.CoCode, w.CoName FROM " . TABLE_COURSE  . " as w inner join " . TABLE_COCOLLEGES . " as c on w.CoCode=c.CCoCode where c. CCgCode='$m_sel_CgCode'";
		sel_property("CoCode",$m_sql,"CoCode","CoName",$m_sel_CoCode,1,1,"",'form-control');
    }*/
	$fees_type=$_REQUEST['fees_type'];
	$student_type=$_REQUEST['student_type'];
$study_centre=$_REQUEST['study_centre'];
$course=$_REQUEST['course'];
$sel_prog_code=$_REQUEST['sel_prog_code'];
$sel_branch_code=$_REQUEST['sel_branch_code'];
$sel_sem_code=$_REQUEST['sel_sem_code'];
    
    function sel_courseregn($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled)
    {  ?>
        <label>Courses</label><?
       if($condition)
        {
            $where=" where $condition";
        }
        global $study_centre,$course;
       $sql="SELECT CoName,CoCode from ".TABLE_COURSE."  $where";
        sel_property("course",$sql,"CoCode","CoName",$course,$refresh,$required,$size,$m_bootstrap_css,$disabled);
       // where CCgCode='$study_centre' and course_active='yes'
    } 

	function FeesType($fees_type,$refresh,$required,$size,$m_bootstrap_css,$disabled)//for registration module
{
	global $fees_type?>
	
	<select name="fees_type" id="fees_type" class="form-control" <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>>
		<option value="">Select</option>
		<option value="EL" <?if($fees_type=="EL"){echo "selected";}?>>Semester Level</option>
		<!--<option value="SL" <?if($fees_type=="SL"){echo "selected";}?>>Subject Level</option>
		<option value="PL" <?if($fees_type=="CL"){echo "selected";}?>>Paper Level </option>-->
		
		
	</select><?
}

function FeeType($fees_type,$refresh,$required,$size,$m_bootstrap_css,$disabled)//for exam module
{
	global $fees_type?>
	
	<select name="fees_type" id="fees_type" class="form-control" <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>>
		<option value="">Select</option>
		<option value="EL" <?if($fees_type=="EL"){echo "selected";}?>>Semester Level</option>
		<option value="SL" <?if($fees_type=="SL"){echo "selected";}?>>Subject Level</option>
		<!--<option value="PL" <?if($fees_type=="CL"){echo "selected";}?>>Paper Level </option>-->
		
		
	</select><?
}
function Stutype($student_type,$refresh,$required,$size,$m_bootstrap_css,$disabled)//for regular and repeater student
{
	global $student_type?>
	
	<select name="student_type" id="student_type" class="form-control" <?if($refresh==1){ if(empty($onclick)){?>onchange='form.submit()'<?}else{ ?> onchange='<? echo $onclick;?>;'<?} } ?>>
		<option value="">Select</option>
		<option  value="R" <? if($student_type=="R"){ echo "Selected";} ?>>Regular</option>
        <option  value="X" <? if($student_type=="X"){ echo "Selected";} ?> >Repeater</option>
        <option  value="R,X" <? if($student_type=="R,X"){ echo "Selected";} ?> >Both Regular and Repeater</option>	
	</select><?
}
	
    function sel_branchregn($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled)
    {  ?>
        <label>Branch</label><?
       if($condition)
        {
            $where=" where $condition";
        }
        global $course,$sel_branch_code;
        $sql_c="SELECT * FROM `webstrregn` $where"; 
        sel_property("sel_branch_code",$sql_c,"StrCode","StrName",$sel_branch_code,$refresh,$required,$size,$m_bootstrap_css,$disabled);
    }

    function sel_examregn($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled)
    {  ?>
        <label>Exam</label><?
       if($condition)
        {
            $where=" where $condition";
        }
        global $sel_sem_code ,$course;
        $sql_e="SELECT * FROM `webexamsregn` $where"; 
        sel_property("sel_sem_code",$sql_e,"EmSrNo","EmShName",$sel_sem_code,$refresh,$required,$size,$m_bootstrap_css,$disabled);
    }


 function college_combo($condition,$refresh,$required,$size,$m_bootstrap_css,$disabled)
    { ?>
        <label>Study Center</label>
        <? global $study_centre;
        if($condition)
        {
            $where=" where $condition";
        }
       
        $sql="select CONCAT(CgCode,'-',CgName) as CgName ,CgCode from ".TABLE_COLLEGE." $where ";
        sel_property("study_centre","$sql","CgCode","CgName","$study_centre",$refresh,$required,$size,$m_bootstrap_css,"",$disabled); 
    }
	
	function pagination($tbl_name1,$tbl_name2,$adjacents,$condi,$orderby,$sortby,$targetpage,$limit,$pagi_condi,$btn_search,$myInput,$para)
{
    if($orderby)
    {
        $order_cond="ORDER BY $orderby $sortby";
    }
    if($tbl_name1 and $tbl_name2)
    {
        $join_con=" join $tbl_name2";
    }
	if(!empty($para)){
		
		$para=$para;
	}else{
		$para="*";
	}
     $query ="SELECT count(*) as num  FROM $tbl_name1 $join_con $condi $order_cond";
    $total_pages = farray_fetch(fexecute($query));
    $total_pages = $total_pages[num];
    $targetpage = $targetpage;  
    $limit = $limit;  
    $page = $_GET['page'];
    if($page) 
    $start = ($page - 1) * $limit;             
    else
    $start = 0;
    if($btn_search and !empty($myInput))
    {
        $limit_cond="";
    }
    else
    {
        $limit_cond="LIMIT $start, $limit";
    }
	if(!empty($para)){
		
		$para=$para;
	}else{
		$para="*";
	}
    $query ="SELECT  $para FROM  $tbl_name1 $join_con $condi $order_cond LIMIT $start, $limit"; //die();
    $result = fexecute($query); 
    if ($page == 0) $page = 1;         
        $prev = $page - 1;                            //previous page is page - 1
        $next = $page + 1;                            //next page is page + 1
        $lastpage = ceil($total_pages/$limit);     
        $lpm1 = $lastpage - 1;                        //last page minus 1
        //$pagi_condi="&sel_prog_code=$sel_prog_code&sel_sem_code=$sel_sem_code";
        $pagination = ""; 
        if($lastpage > 1)
        {    
            $pagination .= "<div class=\"pagination\" style=\"background-color:white\">";
            //previous button
            if ($page > 1) 
                $pagination.= "<a href=\"$targetpage?page=$prev$pagi_condi\"> Previous </a>";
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
                        $pagination.= "<a href=\"$targetpage?page=$counter$pagi_condi\">   $counter </a>";                    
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
                            $pagination.= "<a href=\"$targetpage?page=$counter$pagi_condi\">  $counter</a>";                    
                    }
                    $pagination.= "...";
                    $pagination.= "<a href=\"$targetpage?page=$lpm1$pagi_condi\">$lpm1</a>";
                    $pagination.= "<a href=\"$targetpage?page=$lastpage$pagi_condi\">$lastpage</a>";        
                }
                //in middle; hide some front and some back
                elseif($lastpage - ($adjacents * 2) > $page && $page > ($adjacents * 2))
                {
                    $pagination.= "<a href=\"$targetpage?page=1$pagi_condi\"> 1 </a>";
                    $pagination.= "<a href=\"$targetpage?page=2$pagi_condi\"> 2 </a>";
                    $pagination.= "...";
                    for ($counter = $page - $adjacents; $counter <= $page + $adjacents; $counter++)
                    {
                        if ($counter == $page)
                            $pagination.= "<span class=\"current\">  $counter </span>";
                        else
                            $pagination.= "<a href=\"$targetpage?page=$counter$pagi_condi\">  $counter</a>";                    
                    }
                    $pagination.= "...";
                    $pagination.= "<a href=\"$targetpage?page=$lpm1$pagi_condi\"> $lpm1 </a>";
                    $pagination.= "<a href=\"$targetpage?page=$lastpage$pagi_condi\"> $lastpage </a>";        
                }
                else
                {
                    $pagination.= "<a href=\"$targetpage?page=1$pagi_condi\"> 1 </a>";
                    $pagination.= "<a href=\"$targetpage?page=2$pagi_condi\"> 2 </a>";
                    $pagination.= "...";
                    for ($counter = $lastpage - (2 + ($adjacents * 2)); $counter <= $lastpage; $counter++)
                    {
                        if ($counter == $page)
                            $pagination.= "<span class=\"current\">  $counter</span>";
                        else
                            $pagination.= "<a href=\"$targetpage?page=$counter$pagi_condi\">  $counter</a>";                    
                    }
                }
            }
            if ($page < $counter - 1) 
                $pagination.= "<a href=\"$targetpage?page=$next$pagi_condi\">&nbsp; Next </a>";
            else
                $pagination.= "<span class=\"disabled\"> Next </span>";
            $pagination.= "</div>\n";        
        }  

        $ret_arr=array($query,$pagination,$start);
        return $ret_arr; 
}
   ?>