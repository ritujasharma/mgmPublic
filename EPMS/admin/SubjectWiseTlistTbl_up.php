<? 
$CgId_sess=$_SESSION['CgId'];
if ($CgId_sess) {
	$College_name=get_val("select CgName from Colleges where CgId='$CgId_sess' limit 1","CgName");
	$cond="and CgId='$CgId_sess'";
}else{
	$cond="and CgId='$sel_college'";
	$College_name=get_val("select CgName from Colleges where CgId='$sel_college' limit 1","CgName");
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
<div class="col-md-12">
    <div class="col-md-12 col-md-offset-0 table-responsive" style="border:0px;">
        <table id="myTable" class="table table-hover">
            <thead>
                <tr>
                    <th style="text-align:center">Sr No.</th>
                    <th>College Name</th>
                    <th>Full Name (Surname First ) of The Teacher </th>
                    <th>Current Post</th>
                    <th>Qualification</th>
                    <?  if ($sel_level=='2'){ $UP="UG";$gp_name="Graduate";}
                        elseif($sel_level=='3'){$UP="PG";$gp_name="Post Graduate";}?>
                    <th><? echo $UP; ?> Qualification Passing Year</th>
                    <th>Date Of Joining</th>
                    <th style="text-align: center;">Total Teaching Experience (<? echo $gp_name; ?>)</th>
                    <th>Type Of Appointment</th>
                    <th style="text-align: center;">Approval Status</th>
                    <? if ($sel_level=='3') { ?>
                        <th>PG Recognition</th>
                        <th>Central Council Recognition (Y/N)</th>
                        <th>PG Guide</th>
                    <? } ?>
                    <th style="text-align:center">Mobile Number</th>
                    <th style="text-align: left;">Email Id</th>
                    <th style="text-align: center;" >Age</th>
                    <!-- <th>Remarks (If debarred, specify) (Yes/No)</th> -->
                   <!--  <th style="text-align:center">Action</th> -->
                </tr>
            </thead>
            <tbody id="myTableBody">
            <?
                $sql="select * From TeacherProfile where CfFacId='$sel_faculty' and IsRelieved='0' and TeacherId in(select TeacherId from TeacherAcad where AcadCourse='$sel_course' and AcadDeptLvl='$sel_level' and CurrAcadTeachSub='$sel_subject' ) $cond";
                $sql_res=fexecute($sql);
                while ($data=farray_fetch($sql_res)) 
                {
                    extract($data);
                $CrntDesig[]=get_val("select DesigId from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by TeacherId DESC limit 1","DesigId");
                $JoinDate[]=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by TeacherId DESC limit 1","DtOfJoin");
                $JoinDat=get_val("select DtOfJoin from TeacherAcadDesig where TeacherId='$TeacherId' and LevelId='$sel_level' and CgId='$CgId' order by TeacherId DESC limit 1","DtOfJoin");
                if ($JoinDat!='0000-00-00' and $JoinDat!="") {
                    
                    $JoinD=date("d-m-Y", strtotime($JoinDat));
                }else{ $JoinD=""; }
                $AppointStat=get_val("select AppointStat from TeacherAcad where TeacherId='$TeacherId' limit 1","AppointStat"); 
                $AptName=get_val("select AptName from CtAppointMaster where AptId='$AppointStat' limit 1","AptName");
                $QualPasYr=get_val("select QualPasYr from TeacherQual where TeacherId='$TeacherId'  limit 1","QualPasYr");
                $Qual=get_val("select Qual from TeacherQual where TeacherId='$TeacherId'  limit 1","Qual");
                $Qualfica=get_val("select CoName from Courses where CoCode='$Qual' limit 1","CoName");

                if ($sel_level=='2') {
                    $approv="UgApprov";
                }elseif ($sel_level=='3') {
                    $approv="PgApprov";
                    $CntCouRecog=get_val("select CntCouRecog from TeacherAcad where TeacherId='$TeacherId' limit 1","CntCouRecog");
                    $PgGuide=get_val("select PgGuide from TeacherAcad where TeacherId='$TeacherId' limit 1","PgGuide");
                }
                $PgApprov=get_val("select $approv from TeacherAcad where TeacherId='$TeacherId' limit 1",$approv);
                if ($PgApprov==1 or $CntCouRecog==1 or $PgGuide==1) {
                    $PgApprov="Yes";
                    $CntCouRecog="Yes";
                    $PgGuide="Yes";
                }else{
                    $PgApprov="No";
                    $CntCouRecog="No";
                    $PgGuide="No";
                }
                 
                $sql_pre="select * from TeacherExp where TeacherId='$TeacherId'";
                unset($Arr_ExpLvl);unset($Arr_ExpDesig);unset($Arr_ExpIsAppr);
                $res_pre=fexecute($sql_pre);
                while ($data_pre=farray_fetch($res_pre)) {
                    $TeacherId=$data_pre['TeacherId'];
                    $muhs_apr=$data_pre['ExpIsAppr'];
                    if ($muhs_apr=='1' or $muhs_apr=='3' or $muhs_apr=='4') 
                    {
                        $Arr_ExpLvl[]=$data_pre['ExpLvl'];
                        $Arr_ExpDesig[]=$data_pre['ExpDesig'];
                        $Arr_ExpIsAppr[]=$data_pre['ExpIsAppr'];
                    }
                }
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
                        <td style="text-align:center"><?echo ++$count;?></td>
                        <td ><?echo $College_name;?></td>
                        <td ><?php echo $FullName." ".$MiddleName." ".$LastName;?></td>
                        <td><? 
                        foreach ($CrntDesig as $key => $value) {
                          echo $CrntDesigname=get_val("select DesName from CtDesigMaster where DesId='$value' limit 1","DesName");
                        }?>   
                        </td>
                        <td><? echo $Qualfica; ?></td>
                        <td><? echo $QualPasYr; ?></td>
                        <td><? echo $JoinD; ?></td>
                        <td align="center"><? 
                        $total_exp=CalculateExperience($TeacherId,$Arr_ExpLvl,$Arr_ExpDesig,$Arr_ExpIsAppr,$CrntDesig,$JoinDate);
                        echo $total_exp; ?></td>
                        <td><? echo $AptName; ?></td>
                        <td align="center"><? echo $PgApprov; ?></td>
                        <? if ($sel_level=='3') { ?>
                            <td><? echo $PgApprov; ?></td>
                            <td><? $CntCouRecog; ?></td>
                            <td><? echo $PgGuide; ?></td>
                        <? } ?>
                        <td style="text-align:center"><?php echo $Mobile;?></td>
                        <td style="text-align: left;"><?php echo $EmailId;?></td>
                        <td style="text-align: center;"><? echo $age; ?></td>
                        <!-- <td></td> -->
                       <!--  <td style="text-align:center"><a href="SubjectWiseTpdf.php?a=<? echo base64_encode($TId);?>&b=<? echo base64_encode($sel_faculty);?>" target="_blank" style="color: red;font-size:20px;" ><i class="fa fa-file-pdf-o" aria-hidden="true"></i></a></td> -->
                    </tr>
            <?  }?>
            </tbody>
        </table>
    </div>
</div>