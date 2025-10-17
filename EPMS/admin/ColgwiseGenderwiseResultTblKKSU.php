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
height: 40px;
}
.th-subhead{
    background: #21315e !important;
    color: #fff;
    height: 10px;
}
.th-subhead:hover{
   background: #21315e !important;
}
</style>
<div class="col-md-8 col-md-offset-2">
    <?
        $B= $sel_college;
        $A=  explode("|",$B);
        $SinglCgId=array_filter($A);
       // $ArrCoId=$sel_course;     $CoId=  explode("|",$ArrCoId);
        $GetCollege="select CgId,CgName from Colleges where CfFcId like '%|$sel_faculty|%' and CgId in ('" . implode($SinglCgId, "', '") . "')";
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
?>
             <table id="abc" class="table table-hover" border="1" style="width:100%!important;">
                <thead>
                    <tr>
                        <th colspan="6">Collage : <?echo $ColgName;?></th>
                    </tr>
                    <tr>
                        <th style="text-align:left;vertical-align: middle;">Course</th>
                        <th style="text-align:center;vertical-align: middle;">Boys (Total)</th>
                        <th style="text-align:center;vertical-align: middle;">Boys (Pass)</th>
                        <th style="text-align:center;vertical-align: middle;">Girls (Total)</th>
                        <th style="text-align:center;vertical-align: middle;">Girls (Pass)</th>
                        <th style="text-align:center;vertical-align: middle;">Total Students(Pass)</th>
                    </tr>
                </thead>
                <tbody>
                    <?
                       $CoName=get_val("select CoName from Courses where CfCoId='$sel_course' limit 1","CoName");

                    $Sql="select distinct(c.RgNo) from CtStuWrkFlwElgMaster as a inner join ExamForms as b inner join CtAdmsnForm as c on  a.RgNo=b.EfRgId and a.RgNo=c.RgNo and a.EmId=c.EmId where a.ElgStat=1 and a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$SingleCgId' and a.RgNo=b.EfRgId and a.ExmId=b.ExmId order by EfRollNo";
                      $ResSql=fexecute($Sql);
                      $MaleCount=0;
                      $FeMaleCount=0;
                      while($GetResult=farray_fetch($ResSql))
                      {
                            extract($GetResult);
                            $StuCount = get_val("select Sex from icrregnforms where CfCoId='$sel_course' and BatchNo='$sel_session' and CgId='$SingleCgId' and CfFcId='$sel_faculty' and Branch in (select branch_code from branch where CfBrId='$sel_branch') AND RgNo='$RgNo'","Sex");
                            if($StuCount == 'M')
                            {
                                $MaleCount++;
                            }
                            elseif($StuCount == 'F')
                            {
                                $FeMaleCount++;
                            }
                            

                            /* $StuPass=get_val("select Sex from icrregnforms as a inner join ExamForms as b on a.RgNo=b.EfRgId where a.CfCoId='$sel_course' and a.BatchNo='$sel_session' and a.CgId='$SingleCgId' and a.CfFcId='$sel_faculty' and a.Branch in (select branch_code from branch where CfBrId='$sel_branch') AND a.RgNo='$RgNo' and b.EfRgId='$RgNo' and b.EfResult='P'","Sex");
                          
                            
                            if($StuPass == 'M')
                            {
                                $MalePassCount++;
                            }
                            elseif($StuPass == 'F')
                            {
                                $FeMalePassCount++;
                            } */
                          
                      }

                      $SqlPass="select distinct(c.RgNo) from CtStuWrkFlwElgMaster as a inner join ExamForms as b inner join CtAdmsnForm as c on  a.RgNo=b.EfRgId and a.RgNo=c.RgNo and a.EmId=c.EmId where a.ElgStat=1 and a.WrkFlwId='5' and a.EmId=b.EfEmId and a.SnNo='$sel_session' and a.ExmId='$ExmId' and a.EmId='$EmId' and a.CgId='$SingleCgId' and a.RgNo=b.EfRgId and a.ExmId=b.ExmId and b.EfResult='P' order by EfRollNo";
                      $ResSqlPass=fexecute($SqlPass);
                      $MaleCountPass=0;
                      $FeMaleCountPass=0;
                      while($GetResultPass=farray_fetch($ResSqlPass))
                      {
                            extract($GetResultPass);
                            $StuCountPass = get_val("select Sex from icrregnforms where CfCoId='$sel_course' and BatchNo='$sel_session' and CgId='$SingleCgId' and CfFcId='$sel_faculty' and Branch in (select branch_code from branch where CfBrId='$sel_branch') AND RgNo='$RgNo'","Sex");
                            if($StuCountPass == 'M')
                            {
                                $MaleCountPass++;
                            }
                            elseif($StuCountPass == 'F')
                            {
                                $FeMaleCountPass++;
                            }
                            $Total=$MaleCountPass+$FeMaleCountPass;

                      }


                       ?><tr>
                           <td style="text-align:center;"><?echo $CoName;?></td>
                           <td style="text-align:center;"><?echo $MaleCount;?></td>
                           <td style="text-align:center;"><?echo $MaleCountPass;?></td>
                           <td style="text-align:center;"><?echo $FeMaleCount;?></td>
                           <td style="text-align:center;"><?echo $FeMaleCountPass;?></td>
                           <td style="text-align:center;"><?echo $Total;?></td>
                        </tr><?
                    ?>
                </tbody>
             </table>
<?
        
        }

    ?>
</div>