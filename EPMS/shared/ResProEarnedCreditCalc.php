<?
$HeadsForEarnCredit=['|S|IN|AS|','|S|EX|TH|','|S|EX|PR|','|S|'];

//This code is specially written for HBSU only, to update the earned credits of student on the basis of heads
foreach($ArrayOfEfAprEsId as $SingleExmEsId)
{
    $DontCalculate='0';
    foreach($HeadsForEarnCredit as $EarnCreditIndex => $EarnCreditHead)
    {
        if($EarnCreditHead=='|S|IN|AS|')
        {
            $IntAssEsCredittttt=0;
            $SearchFor0=$SingleExmEsId."_|S|IN|AS|";
            $IndexOfIntAss=array_search($SearchFor0,$ArrCreditEarnIdentifier);
            $IntAssPassFailStat=$ArrCreditEarnPassFail[$IndexOfIntAss];
            $IntAssMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfIntAss];
            if($IntAssMarksIdddddd!='' and in_array($SearchFor0,$ArrCreditEarnIdentifier))
            {
                if($IntAssPassFailStat=='1')
                {
                    $IntAssEsCredittttt=$ArrCreditEarnChildEsCredit[$IndexOfIntAss];
                }
                else {
                    $IntAssEsCredittttt='0';
                }
                $UpdateExtThEarnCredit="update CtStuMarksMaster set EarnedCredit='$IntAssEsCredittttt' where MarksId='$IntAssMarksIdddddd' limit 1";
                $ResyltExtThEarnCredit=fexecute($UpdateExtThEarnCredit);
            }
        }
        elseif($EarnCreditHead=='|S|EX|TH|')
        {
            $ExtThEsCredittttt=0;
            $SearchFor1=$SingleExmEsId."_|S|IN|AS|";
            $IndexOfIntAss=array_search($SearchFor1,$ArrCreditEarnIdentifier);
            $IntAssPassFailStat=$ArrCreditEarnPassFail[$IndexOfIntAss];
            $IntAssMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfIntAss];
            
            $SearchFor2=$SingleExmEsId."_|S|EX|TH|";
            $IndexOfExtTh=array_search($SearchFor2,$ArrCreditEarnIdentifier);
            $ExtThPassFailStat=$ArrCreditEarnPassFail[$IndexOfExtTh];
            $ExtThMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfExtTh];
            if($ExtThMarksIdddddd!='' and in_array($SearchFor1,$ArrCreditEarnIdentifier))
            {
                if($IntAssPassFailStat=='1' and $ExtThPassFailStat=='1')
                {
                    $ExtThEsCredittttt=$ArrCreditEarnChildEsCredit[$IndexOfExtTh];
                }
                else {
                    $ExtThEsCredittttt='0';
                }
                $UpdateExtThEarnCredit="update CtStuMarksMaster set EarnedCredit='$ExtThEsCredittttt' where MarksId='$ExtThMarksIdddddd' limit 1";
                $ResyltExtThEarnCredit=fexecute($UpdateExtThEarnCredit);
            }
        }
        elseif($EarnCreditHead=='|S|EX|PR|')
        {
            $ExtPrEsCredittttt='0';
            $SearchFor2=$SingleExmEsId."_|S|EX|PR|";
            $IndexOfExtPr=array_search($SearchFor2,$ArrCreditEarnIdentifier);
            $ExtPrPassFailStat=$ArrCreditEarnPassFail[$IndexOfExtPr];
            $ExtPrMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfExtPr];
            if($ExtPrMarksIdddddd!='' and in_array($SearchFor2,$ArrCreditEarnIdentifier))
            {
                if($ExtPrPassFailStat=='1')
                {
                    $ExtPrEsCredittttt=$ArrCreditEarnChildEsCredit[$IndexOfExtPr];
                }
                else{
                    $ExtPrEsCredittttt='0';
                }
                $UpdateExtThEarnCredit="update CtStuMarksMaster set EarnedCredit='$ExtPrEsCredittttt' where MarksId='$ExtPrMarksIdddddd' limit 1";
                $ResyltExtThEarnCredit=fexecute($UpdateExtThEarnCredit);
            }
        }
        elseif($EarnCreditHead=='|S|')
        {
            $IntAssEsCredittttt=0;
            $SearchFor0=$SingleExmEsId."_|S|IN|AS|";
            $IndexOfIntAss=array_search($SearchFor0,$ArrCreditEarnIdentifier);
            $IntAssPassFailStat=$ArrCreditEarnPassFail[$IndexOfIntAss];
            $IntAssMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfIntAss];
            if($IntAssMarksIdddddd!='' and in_array($SearchFor0,$ArrCreditEarnIdentifier))
            {
                if($IntAssPassFailStat=='1')
                {
                    $IntAssEsCredittttt=$ArrCreditEarnChildEsCredit[$IndexOfIntAss];
                }
                else {
                    $DontCalculate='1';
                    $IntAssEsCredittttt='0';
                }
            }

            $ExtThEsCredittttt=0;
            $SearchFor2=$SingleExmEsId."_|S|EX|TH|";
            $IndexOfExtTh=array_search($SearchFor2,$ArrCreditEarnIdentifier);
            $ExtThPassFailStat=$ArrCreditEarnPassFail[$IndexOfExtTh];
            $ExtThMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfExtTh];
            if($ExtThMarksIdddddd!='' and in_array($SearchFor2,$ArrCreditEarnIdentifier))
            {
                if($IntAssPassFailStat=='1' and $ExtThPassFailStat=='1')
                {
                    $ExtThEsCredittttt=$ArrCreditEarnChildEsCredit[$IndexOfExtTh];
                }
                else {
                    $DontCalculate='1';
                    $ExtThEsCredittttt='0';
                }
            }

            $ExtPrEsCredittttt='0';
            $SearchFor2=$SingleExmEsId."_|S|EX|PR|";
            $IndexOfExtPr=array_search($SearchFor2,$ArrCreditEarnIdentifier);
            $ExtPrPassFailStat=$ArrCreditEarnPassFail[$IndexOfExtPr];
            $ExtPrMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfExtPr];
            if($ExtPrMarksIdddddd!='' and in_array($SearchFor2,$ArrCreditEarnIdentifier))
            {
                if($ExtPrPassFailStat=='1')
                {
                    $ExtPrEsCredittttt=$ArrCreditEarnChildEsCredit[$IndexOfExtPr];
                }
                else{
                    $DontCalculate='1';
                    $ExtPrEsCredittttt='0';
                }
            }

            $SubEsCredittttt='0';
            $SearchFor3=$SingleExmEsId."_|S|";
            $IndexOfSub=array_search($SearchFor3,$ArrCreditEarnIdentifier);
            $SubPassFailStat=$ArrCreditEarnPassFail[$IndexOfSub];
            $SubMarksIdddddd=$ArrCreditEarnMarksIds[$IndexOfSub];


            $SubEsCredittttt=$IntAssEsCredittttt+$ExtThEsCredittttt+$ExtPrEsCredittttt;

            if($DontCalculate=='1')
            {
                $SubEsCredittttt='0';
            }

            if($SubMarksIdddddd!='' and in_array($SearchFor3,$ArrCreditEarnIdentifier))
            {
                $UpdateExtThEarnCredit="update CtStuMarksMaster set EarnedCredit='$SubEsCredittttt' where MarksId='$SubMarksIdddddd' limit 1";
                $ResyltExtThEarnCredit=fexecute($UpdateExtThEarnCredit);
            }
        }
    }
}
?>