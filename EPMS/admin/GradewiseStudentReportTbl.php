<style type="text/css">
table tr tr {
background-color:#d8d6d4;
}
table tr th {
font-size:12px;
padding:3px !important;
padding-left:05px !important;
}
table tbody td {
font-size:12px;
padding:2px !important;
padding-left:05px !important;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
.clgName{ font-size: 14px; font-weight: bolder; }
</style>
<div class="col-md-8 col-md-offset-2 text-center">
<?
    $B= $sel_college;
    $A=  explode("|",$B);
    $SinglCgId=array_filter($A);
    $GetCollege="select CgId,CONCAT(CgCode,' - ',CgName) AS CgName from Colleges where CgId in ('" . implode($SinglCgId, "', '") . "')";
    $ResultClg=fexecute($GetCollege);
    unset($ArrCgId); unset($ArrCgName);
    while($GetResult=farray_fetch($ResultClg))
    {
        extract($GetResult);
        $ArrCgId[]=$CgId;
        $ArrCgName[]=$CgName;
    }
    foreach($ArrCgId as $Key => $SingleCgId)
    {
        $ColgName=$ArrCgName[$Key];
    
        $ArrGradePointMaster=CgpaGradePointMaster($sel_faculty,$sel_course,$sel_branch,$EmId);
        if(sizeof($ArrGradePointMaster)>0)
        {
           /*  $FacName=GetMasterName("Faculty",$sel_faculty);
            $CoName=GetMasterName("Courses",$sel_course);
            $EmName=GetEmName($EmId); */
            ?>
            <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
                <caption class="clgName">Collage : <?echo $ColgName;?></caption>
                <thead>
                    <!-- <tr>
                        <th colspan="9">Collage : <?echo $ColgName;?></th>
                    </tr> -->
                    <tr>
                   <!--  <th style="text-align: center;" width="5%">Faculty</th>
                    <th style="text-align: center;" width="5%">Course</th>
                    <th style="text-align: center;" width="5%">Exam</th> -->
                        <?
                            foreach($ArrGradePointMaster as $Grade)  
                            {
                                ?>
                                <th style="text-align: center;">
                                    <?echo $Grade['GradeName'];?>
                                </th>
                                <?   
                            }
                        ?>
                        <th style="text-align: center;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?
                    $TotalNoOfStudPass = get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E'  and ResProStat='1' and EfCgId='$SingleCgId' and EfResult='P'","cnt"); //and EfCgId='$sel_college' //EfCgId in ('" . implode($A, "', '") . "')//and EfPayStat='E'
                    
                    $TotCountOfStud=get_val("SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E'  and ResProStat='1' and EfCgId='$SingleCgId'","cnt");
                   
                    ?>
                    <tr>
                   <!--  <td><?php echo $FacName;?></td>
                    <td><?php echo $CoName;?></td>
                    <td><?php echo $EmName;?></td> -->
                    <?
                    foreach($ArrGradePointMaster as $Grade)
                    {
                        $GradeName=$Grade['GradeName'];
                        ?>
                            <td align="center" style="vertical-align: middle;">
                                    <?
                                    //$GetGradeWiseStudSql="SELECT count(icr.RgNo) as cnt FROM `icrregnforms` as icr join `ExamForms` as exm on exm.EfRgId = icr.RgNo where exm.SnNo ='$sel_session' and exm.ExmId ='$ExmId' and exm.EfStrId='$sel_branch'and exm.EfEmId='$EmId' and exm.EfCgId='$sel_college' and exm.EfPayStat='E' and exm.ResProStat='1' and exm.EfGrdPts='$GradeName' and exm.EntryFlag='E'";

                                    $GetGradeWiseStudSql="SELECT count(EfId) as cnt FROM `ExamForms` where SnNo='$sel_session' and ExmId='$ExmId' and EfStrId='$sel_branch' and EfEmId='$EmId'  and EntryFlag='E' and ResProStat='1' AND EfGrdPts='$GradeName' and EfCgId='$SingleCgId'"; //and EfCgId='$sel_college' 
                                    echo $CountOfStud = get_val($GetGradeWiseStudSql,"cnt");
                                    ?>
                                </td>
                            
                        <?
                        //$TotCountOfStud = $CountOfStud+$TotCountOfStud;
                    }
                    ?>
                        <td align="center" style="vertical-align: middle;"><?echo $TotCountOfStud;?></td>
                    </tr>
                </tbody>
            </table>
            <?
        }
        else
        {
            ?>
            <script>$("#Entpdf").prop("disabled", true);</script>
            <span style="color: red;">No Records Found...</span>
            <?
        }
    }
?>
</div>