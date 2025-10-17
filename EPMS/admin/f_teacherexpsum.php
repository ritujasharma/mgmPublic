<div class="panel panel-default" style="margin-bottom:0px;">
	<div class="panel-heading" style="padding-top:3px;padding-bottom:3px;"><strong>Previous Experience Summary</strong></div>
	<div class="panel-body" style="background-color:#EEEEEE;" id="pbody_exp_det">
        <h5><strong>UG Experience</strong></h5>
		<div class="row">
            <?
                $sql_1="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='2'";
                $res_1=fexecute($sql_1);
                while($data_1=farray_fetch($res_1)){
                    $Arr_UgDesig[]=$data_1['ExpDesig'];
                }

                foreach($Arr_UgDesig as $DesId)
                {
                    $DesName=get_val("select DesName from CtDesigMaster where DesId='$DesId' limit 1","DesName");
                    $sql_2="select ExpTot from ". TABLE_TEXP ." where TeacherId='$TeacherId' and ExpDesig='$DesId' and ExpLvl='2' and ExpIsAppr in ('1','3','4')";
                    $res_2=fexecute($sql_2);
                    while($data_2=farray_fetch($res_2))
                    {
                        $ExpTot=$data_2['ExpTot'];
                        $ExpTot=str_replace("^","",$ExpTot);
                        $ExpTot=str_replace("-","|",$ExpTot);
                        $Arr_ExpTot=(explode("|",$ExpTot));
                        $ArrYrs[]=$Arr_ExpTot[0];
                        $ArrMnt[]=$Arr_ExpTot[1];
                        $ArrDay[]=$Arr_ExpTot[2];
                    }
                    $TotYr=array_sum($ArrYrs);
                    $TotMnt=array_sum($ArrMnt);
                    $TotDay=array_sum($ArrDay);

                    $Days=$TotDay%30;
                    $RemDays=$TotDay-$Days;
                    $ExtMnt=$RemDays/30;
                    $TotMnt=$TotMnt+$ExtMnt;

                    $Mnt=$TotMnt%12;
                    $RemMnt=$TotMnt-$Mnt;
                    $ExtYr=$RemMnt/12;
                    $TotYr=$TotYr+$ExtYr;

                    $TotExp=$TotYr." Y - ".$Mnt." M - ".$Days." D";
                ?>
                    <div class="col-md-3">
                        <span><?echo $DesName.":";?></span><span style="color:green"><?echo " ".$TotExp;?></span>
                    </div>
                <?

                    unset($ArrYrs);
                    unset($ArrMnt);
                    unset($ArrDay);
                }

                if(empty($Arr_UgDesig))
                {
                ?>
                    <div class="col-md-3">
                        <span style="color:red">Not Mentioned...!</span>
                    </div>
                <?
                }
            ?>
		</div>

        <h5><strong>PG Experience</strong></h5>
		<div class="row">
            <?
                $sql_3="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='3'";
                $res_3=fexecute($sql_3);
                while($data_3=farray_fetch($res_3)){
                    $Arr_PgDesig[]=$data_3['ExpDesig'];
                }

                foreach($Arr_PgDesig as $DesId)
                {
                    $DesName=get_val("select DesName from CtDesigMaster where DesId='$DesId' limit 1","DesName");
                    $sql_4="select ExpTot from ". TABLE_TEXP ." where TeacherId='$TeacherId' and ExpDesig='$DesId' and ExpLvl='3' and ExpIsAppr in ('1','3','4')";
                    $res_4=fexecute($sql_4);
                    while($data_4=farray_fetch($res_4))
                    {
                        $ExpTot=$data_4['ExpTot'];
                        $ExpTot=str_replace("^","",$ExpTot);
                        $ExpTot=str_replace("-","|",$ExpTot);
                        $Arr_ExpTot=(explode("|",$ExpTot));
                        $ArrYrs[]=$Arr_ExpTot[0];
                        $ArrMnt[]=$Arr_ExpTot[1];
                        $ArrDay[]=$Arr_ExpTot[2];
                    }
                    $TotYr=array_sum($ArrYrs);
                    $TotMnt=array_sum($ArrMnt);
                    $TotDay=array_sum($ArrDay);

                    $Days=$TotDay%30;
                    $RemDays=$TotDay-$Days;
                    $ExtMnt=$RemDays/30;
                    $TotMnt=$TotMnt+$ExtMnt;

                    $Mnt=$TotMnt%12;
                    $RemMnt=$TotMnt-$Mnt;
                    $ExtYr=$RemMnt/12;
                    $TotYr=$TotYr+$ExtYr;

                    $TotExp=$TotYr." Y - ".$Mnt." M - ".$Days." D";
                ?>
                    <div class="col-md-3">
                        <span><?echo $DesName.":";?></span><span style="color:green"><?echo " ".$TotExp;?></span>
                    </div>
                <?

                    unset($ArrYrs);
                    unset($ArrMnt);
                    unset($ArrDay);
                }

                if(empty($Arr_PgDesig))
                {
                ?>
                    <div class="col-md-3">
                        <span style="color:red">Not Mentioned...!</span>
                    </div>
                <?
                }
            ?>
		</div>

        <h5><strong>PHD Experience</strong></h5>
		<div class="row">
            <?
               $sql_5="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='6'";
                $res_5=fexecute($sql_5);
                while($data_5=farray_fetch($res_5)){
                    $Arr_PhdDesig[]=$data_5['ExpDesig'];
                }
                
                foreach($Arr_PhdDesig as $DesId)
                {
                    $DesName=get_val("select DesName from CtDesigMaster where DesId='$DesId' limit 1","DesName");
                    $sql_6="select ExpTot from ". TABLE_TEXP ." where TeacherId='$TeacherId' and ExpDesig='$DesId' and ExpLvl='6' and ExpIsAppr in ('1','3','4')";
                    $res_6=fexecute($sql_6);
                    while($data_6=farray_fetch($res_6))
                    {
                        $ExpTot=$data_6['ExpTot'];
                        $ExpTot=str_replace("^","",$ExpTot);
                        $ExpTot=str_replace("-","|",$ExpTot);
                        $Arr_ExpTot=(explode("|",$ExpTot));
                        $ArrYrs[]=$Arr_ExpTot[0];
                        $ArrMnt[]=$Arr_ExpTot[1];
                        $ArrDay[]=$Arr_ExpTot[2];
                    }
                    $TotYr=array_sum($ArrYrs);
                    $TotMnt=array_sum($ArrMnt);
                    $TotDay=array_sum($ArrDay);

                    $Days=$TotDay%30;
                    $RemDays=$TotDay-$Days;
                    $ExtMnt=$RemDays/30;
                    $TotMnt=$TotMnt+$ExtMnt;

                    $Mnt=$TotMnt%12;
                    $RemMnt=$TotMnt-$Mnt;
                    $ExtYr=$RemMnt/12;
                    $TotYr=$TotYr+$ExtYr;

                    $TotExp=$TotYr." Y - ".$Mnt." M - ".$Days." D";
                ?>
                    <div class="col-md-3">
                        <span><?echo $DesName.":";?></span><span style="color:green"><?echo " ".$TotExp;?></span>
                    </div>
                <?

                    unset($ArrYrs);
                    unset($ArrMnt);
                    unset($ArrDay);
                }

                if(empty($Arr_PhdDesig))
                {
                ?>
                    <div class="col-md-3">
                        <span style="color:red">Not Mentioned...!</span>
                    </div>
                <?
                }
            ?>
		</div>
		<h5><strong>Superspeciality Experience</strong></h5>
		<div class="row">
            <?
                $sql_7="select distinct(ExpDesig) from TeacherExp where TeacherId='$TeacherId' and ExpLvl='5'";
                $res_7=fexecute($sql_7);
                while($data_7=farray_fetch($res_7)){
                    $Arr_SpDesig[]=$data_7['ExpDesig'];
                }

                foreach($Arr_SpDesig as $DesId)
                {
                    $DesName=get_val("select DesName from CtDesigMaster where DesId='$DesId' limit 1","DesName");
                    $sql_8="select ExpTot from ". TABLE_TEXP ." where TeacherId='$TeacherId' and ExpDesig='$DesId' and ExpLvl='5' and ExpIsAppr in ('1','3','4')";
                    $res_8=fexecute($sql_8);
                    while($data_8=farray_fetch($res_8))
                    {
                        $ExpTot=$data_8['ExpTot'];
                        $ExpTot=str_replace("^","",$ExpTot);
                        $ExpTot=str_replace("-","|",$ExpTot);
                        $Arr_ExpTot=(explode("|",$ExpTot));
                        $ArrYrs[]=$Arr_ExpTot[0];
                        $ArrMnt[]=$Arr_ExpTot[1];
                        $ArrDay[]=$Arr_ExpTot[2];
                    }
                    $TotYr=array_sum($ArrYrs);
                    $TotMnt=array_sum($ArrMnt);
                    $TotDay=array_sum($ArrDay);

                    $Days=$TotDay%30;
                    $RemDays=$TotDay-$Days;
                    $ExtMnt=$RemDays/30;
                    $TotMnt=$TotMnt+$ExtMnt;

                    $Mnt=$TotMnt%12;
                    $RemMnt=$TotMnt-$Mnt;
                    $ExtYr=$RemMnt/12;
                    $TotYr=$TotYr+$ExtYr;

                    $TotExp=$TotYr." Y - ".$Mnt." M - ".$Days." D";
                ?>
                    <div class="col-md-3">
                        <span><?echo $DesName.":";?></span><span style="color:green"><?echo " ".$TotExp;?></span>
                    </div>
                <?

                    unset($ArrYrs);
                    unset($ArrMnt);
                    unset($ArrDay);
                }

                if(empty($Arr_SpDesig))
                {
                ?>
                    <div class="col-md-3">
                        <span style="color:red">Not Mentioned...!</span>
                    </div>
                <?
                }
            ?>
		</div>
	</div>
</div>