<? 
$CgId_sess=$_SESSION['CgId'];
if ($CgId_sess) {
	$College_name=get_val("select CgName from Colleges where CgId='$CgId_sess' and EntryStat='1' limit 1","CgName");
	$cond="and t.CgId='$CgId_sess'";
}else{
	$cond="and t.CgId='$sel_college'";
	$College_name=get_val("select CgName from Colleges where CgId='$sel_college' and EntryStat='1' limit 1","CgName");
}
if($_SESSION['UserRole']=='R24') 
{
	$CondRole="and tt.ApproveStat='F' and tt.ApproveStat!='C'";
	$CondForReport="tt.ApproveStat in('C','H','COE')";
	$ApprovedBy="Approved By Bos User";   //$ApprovedBy="Not Submitted By Teacher";
}elseif($_SESSION['UserRole']=='R4')   
{
    $CondRole="and tt.ApproveStat='C'";
    $CondForReport="tt.ApproveStat in('H','COE')";
    $ApprovedBy="Approved By Academic Council";
}elseif($_SESSION['UserRole']=='R26')
{
    $CondRole="and tt.ApproveStat in('H','COE')";
    $CondForReport="tt.ApproveStat in('COE')";
    $ApprovedBy="Approved By COE";
}
else{
	$CondRole="and tt.ApproveStat='T' and tt.ApproveStat not in('C','F')";
	$CondForReport="tt.ApproveStat in('F','C','H','COE')";
	$ApprovedBy="Approved By Registrar";
}
?>
<style>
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
.body_overlay {background-color: rgba(0, 0, 0, 0.6);z-index: 999;position: fixed;left: 0;top: 0;width: 100%;height: 100%;display: none;}
.body_overlay div {position:absolute;left:50%;top:50%;margin-top:-32px;margin-left:-32px;}
</style>
<div class="row">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th>College Name</th>
                    <th>Full Name (Surname First ) of The Teacher </th>
                    <th>Subject</th>
                    <th>From Date</th>
                    <th>To Date</th>
                    <th style="text-align:center">Mobile Number</th>
                    <th style="text-align: left;">Email Id</th>
                    <th style="text-align: center;" >Age</th>
                    
                    <th>
                        <input type="button" id="toggle" class="btn btn-primary btn-sm" value="Select All For Approve" style="color:white;" onClick="do_this()" />
                    </th>
                    <? if($_SESSION['UserRole']=='R26'){ ?>
                    <th>
                        <input type="button" id="togglemail" class="btn btn-primary btn-sm" value="Select All For Bulk Mail" style="color:white;" onClick="do_Mail()" />
                    </th>

                        <?} ?>
                    
                    <!-- <th>Remarks (If debarred, specify) (Yes/No)</th> -->
                   <!--  <th style="text-align:center">Action</th> -->
                </tr>
            </thead>
            <tbody id="myTableBody">
            <?
            	$sql="SELECT t.TId,t.TeacherId, t.FullName, t.MiddleName, t.LastName, t.Mobile, t.EmailId,t.Dob, t.ProfileStat, t.CgId, t.CfFacId,tt.DtFrom, tt.DtTo, tt.CfSubId,tt.ApproveStat FROM `TeacherProfile` as t inner join teachertaughtsub as tt on t.TId=tt.TeacherId and t.CgId=tt.CgId where tt.CfFacId='$sel_faculty' and tt.CfCoId='$sel_course' and tt.CfCoLvlId='$sel_level' and tt.CfDeptId='$sel_dept' and tt.CfSubId='$sel_subject' and t.IsRelieved='0' and tt.CgId='$sel_college' and t.CgId='$sel_college' and t.ProfileStat='F' and tt.EntryStat='1' $CondRole ";//$CondRole
                //$sql="select * From TeacherProfile where CfFacId='$sel_faculty' and IsRelieved='0' and TeacherId in(select TeacherId from TeacherAcad where AcadCourse='$sel_course' and AcadDeptLvl='$sel_level' and CurrAcadTeachSub='$sel_subject' ) $cond $CondRole ";
                $sql_res=fexecute($sql);
                $count=0;
                while ($data=farray_fetch($sql_res)) 
                {
                    extract($data);
                    $count++;
                    	$SubjectName=get_val("select EsName from CtAcadSub where Id='$sel_subject' and IsActive='1' limit 1","EsName");
                        //Create a DateTime object using the user's date of birth.
                        $dob = new DateTime($Dob);
                         
                        //We need to compare the user's date of birth with today's date.
                        $now = new DateTime();
                         
                        //Calculate the time difference between the two dates.
                        $difference = $now->diff($dob);
                         
                        //Get the difference in years, as we are looking for the user's age.
                        $age = $difference->y;
            ?>
                    <tr>
                        <td style="text-align:center"><?echo $count;?></td>
                        <td ><?echo $College_name;?></td>
                        <td ><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
                        <td><? echo $SubjectName; ?></td>
                        <td><? echo date('d-m-Y', strtotime($DtFrom)); ?></td>
                        <td><? 
	                        if ($DtTo=='0000-00-00') {
								echo date('d-m-Y');
							}
							else
							{
								echo date('d-m-Y', strtotime($DtTo));
							} 
						?></td>
                        <td style="text-align:center"><?php echo $Mobile;?></td>
                        <td style="text-align: left;"><?php echo $EmailId;?></td>
                        <td style="text-align: center;"><? echo $age; ?></td>
                        <td style="text-align: center;" width="10%">
                            <?
                            if ($ApproveStat=='COE') 
                            {?>
                               <span style="font-size: 12px;color: red;">Approved.</span> 
                           <? }
                           else
                           { ?>
                            <input type="checkbox" name="CheckTid[]" id="CheckTid" value="<? echo $TId; ?>">
                            <input type="hidden" name="HiddTId[]" id="HiddTId" value="<? echo $TId; ?>">
                            <?} ?>
                        </td>
                        <? if ($_SESSION['UserRole']=='R26' and $ApproveStat=='COE') {?>
                        <td style="text-align: center;" width="10%">
                            <? $MailSentTId=get_val("select Id from TeacherApprovalDetails where TeId='$TId' and SnNo='$sel_session' and EntryStat='1' and FacId='$sel_faculty' and CgId='$sel_college' and CoId='$sel_course' and DeptId='$sel_dept' and SubId='$sel_subject' order by Id desc limit 1 ","Id");
                            if($MailSentTId!='') 
                            {?>
                                <span style="font-size: 12px;color: red;">Mail Sent.</span>  
                            <?}else{ ?>
                            <input type="checkbox" name="CheckEmailTid[]" id="CheckEmailTid" value="<? echo $TId; ?>">
                        <? }?>
                        </td>
                        <?} ?>
                        
                       <!--  <td style="text-align:center"><a href="SubjectWiseTpdf.php?a=<? echo base64_encode($TId);?>&b=<? echo base64_encode($sel_faculty);?>" target="_blank" style="color: red;font-size:20px;" ><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a></td> -->
                    </tr>
            <?  }
                if ($count==0) 
                {
                    ?> <tr><td colspan="17" style="font-size: 12px;color: red;text-align: center;">No Records Found..!</td></tr> 
                    <script type="text/javascript">$("#btn_print").attr("disabled",true); </script><?
                }else{?><script type="text/javascript">$("#btn_print").attr("disabled",false); </script><?}

            ?>
            </tbody>
        </table>
    </div>
</div>
<br><br>
<div class="row">
	<div class="col-md-6"><h4>Approved Teacher List</h4></div>
	<div class="col-md-6"><span style="float: right;"> <input type="submit" name="PdfApprov" id="PdfApprov" value="Approved Teacher PDF" class="btn btn-primary btn-xs" onclick="return ToPdApprov();"></span></div>
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table width="100%" id="myTable" class="table table-hover" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th style="text-align:left;">College Name</th>
                    <th style="text-align:left;">Full Name (Surname First ) of The Teacher </th>
                    <th style="text-align:left;">Subject</th>
                    <th style="text-align:center">Mobile Number</th>
                    <th style="text-align: left;">Email Id</th>
                    <th style="text-align: left;" >Status</th>
                    <th style="padding: 2px;text-align:center;" width="5%">View Profile</th>
                </tr>
            </thead>
            <tbody id="myTableBody">
            <?
                $sql="select t.TId,t.TeacherId,t.FullName,t.MiddleName,t.LastName,t.CgId,t.Mobile,t.EmailId,tt.ApproveStat,tt.CfSubId From TeacherProfile as t inner join teachertaughtsub as tt on  t.TId=tt.TeacherId and t.CgId=tt.CgId where  tt.CfFacId='$sel_faculty' and tt.CfCoId='$sel_course' and tt.CfCoLvlId='$sel_level' and tt.CfDeptId='$sel_dept' and tt.CfSubId='$sel_subject' and t.IsRelieved='0' and tt.CgId='$sel_college' and t.CgId='$sel_college' and t.ProfileStat='F' and tt.EntryStat='1' and $CondForReport $cond";
                $sql_res=fexecute($sql);
                $count=0;
                while ($data=farray_fetch($sql_res)) 
                {
                    extract($data);
                    $SubjectName=get_val("select EsName from CtAcadSub where Id='$sel_subject' and IsActive='1' limit 1","EsName");
                    
                ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td ><?echo $College_name;?></td>
                        <td ><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
                        <td><? echo $SubjectName; ?></td>
                        <td style="text-align:center"><?php echo $Mobile;?></td>
                        <td style="text-align: left;"><?php echo $EmailId;?></td>
                        <td style="text-align: left;">
                            <? ?>
                               <span style="font-size: 12px;color: red;"> <? echo $ApprovedBy;?> .</span> 
                        </td>
                        <td style="padding:2px;text-align:center;"><a href='teacher_profile.php?mode=edit&TId=<?echo base64_encode($TId);?>&TeacherId=<?echo base64_encode($TeacherId);?>'><i class="fa fa-pencil-square" aria-hidden="true" style="color:black;font-size:18px;"></i></a>&nbsp;&nbsp;</td>
                    </tr>
            <?  }
                
                if ($count==0) 
                {
                    $ShowButton="display:none;"
                    ?> <tr><td colspan="9" style="font-size: 12px;color: red;text-align: center;">No Records Found..!</td></tr> <?
                }
            ?>
            </tbody>
        </table>
    </div>
    
</div><br><br><br><br>
<? if ($_SESSION['UserRole']=='R26') { ?>
<h4>All Teacher Details</h4>
<div class="row">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table width="100%" id="myTable" class="table table-hover" style="border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th style="text-align:left;">College Name</th>
                    <th style="text-align:left;">Full Name (Surname First ) of The Teacher </th>
                    <th style="text-align:left;">Subject</th>
                    <th style="text-align:center">Mobile Number</th>
                    <th style="text-align: left;">Email Id</th>
                    <th style="text-align: center;" >Status</th>
                    <th style="text-align: left;">Accept / Reject</th>
                    <th>Remark </th>
                </tr>
            </thead>
            <tbody id="myTableBody">
            <?
                $sql="select t.TId,t.TeacherId,t.FullName,t.MiddleName,t.Mobile,t.EmailId,t.CgId,ta.Id,ta.AcptStat,ta.SubId,ta.Remark From TeacherProfile as t inner join TeacherApprovalDetails as ta on t.TId=ta.TeId and t.CgId=ta.CgId where t.IsRelieved='0' and ta.SnNo='$sel_session' and ta.SubId='$sel_subject' and ta.EntryStat='1' and ta.FacId='$sel_faculty' and ta.CoId='$sel_course' and ta.CgId='$sel_college' and ta.DeptId='$sel_dept' and t.ProfileStat='F'";
                $sql_res=fexecute($sql);
                $count=0;
                while ($data=farray_fetch($sql_res)) 
                {
                    extract($data);
                    $SubjectName=get_val("select EsName from CtAcadSub where Id='$SubId' limit 1","EsName");
                    if ($AcptStat=='Y') 
                    {
                        $AcptStat="Accepted";
                    }
                    elseif($AcptStat=='N') 
                    {
                        $AcptStat="Rejected";
                    }
                ?>
                    <tr>
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td ><?echo $College_name;?></td>
                        <td ><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
                        <td><? echo $SubjectName; ?></td>
                        <td style="text-align:center"><?php echo $Mobile;?></td>
                        <td style="text-align: left;"><?php echo $EmailId;?></td>
                        <td style="text-align: center;"><?echo $AcptStat; ?></td>
                        <td style="text-align: left;">
                            <input type="button" name="AcptStatus" id="AcptStatus" value="Accept" class="btn btn-primary btn-xs" onclick='ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","#SaveMsg",".body_overlay","AcceptStatus","<? echo $Id; ?>");' >
                            <input type="button" name="RejStatus" id="RejStatus" value="Reject" class="btn btn-danger btn-xs" onclick='ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","#SaveMsg",".body_overlay","RejectStatus","<? echo $Id; ?>");' >
                        </td>
                        <td>
                            <input type="text" name="remark[]" id="remark[]" value="<? echo $Remark;?>">
                            <input type="hidden" name="HidId[]" id="HidId[]" value="<? echo $Id;?>"> 
                        </td>
                    </tr>
            <?  }
                
                if ($count==0) 
                {
                    $ShowButton="display:none;"
                    ?> <tr><td colspan="9" style="font-size: 12px;color: red;text-align: center;">No Records Found..!</td></tr> <?
                }
            ?>
            </tbody>
        </table>
    </div>
    <div class="col-md-12" style="<? echo $ShowButton; ?>text-align: center;">
        <input type="button" name="SaveRmk" id="SaveRmk" value="Save Remark" class="btn btn-success btn-sm" onclick='ajax_combo3("SubjectWiseTlistApprSave.php","#SubTechList","#teacherlist","#SaveMsg",".body_overlay","SaveRemark");' >
        <input type="submit" name="PdfT" id="PdfT" value="Accepted Teacher PDF" class="btn btn-primary btn-sm" onclick="return ToPdf();" disabled="disabled" >
        <input type="submit" name="PdfR" id="PdfR" value="Rejected Teacher PDF" class="btn btn-primary btn-sm" onclick="return ToPdfRe();" disabled="disabled" >        
    </div>
</div><br><br><br><br>
<? }?>