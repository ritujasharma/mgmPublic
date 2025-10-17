<?
$MarksssLimit=$ThfMarks;
$SubjectLimit=$ThfEsCount;

unset($ArrOfThfMarks);
for($i=0;$i<=$MarksssLimit;$i++)
{
    $ArrOfThfMarks[]=$i;
}

//print_r($ArrOfThfMarks);
for($j=1;$j<=$SubjectLimit;$j++)
{
    $VariableName="ArrMarksSub_".$j;
    $$VariableName=$ArrOfThfMarks;
}

for($j=1;$j<=$SubjectLimit;$j++)
{
    $VariableName="ArrMarksSub_".$j;
    //print_r($$VariableName);
}

if($SubjectLimit=='1')
{
    //for 1 subject
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        if(($SingleSub1)<=$MarksssLimit)
        {
            $AllMarks="|".$SingleSub1."|";
            $ArrOfDistThfComb[]=$AllMarks;
        } 
    }
}
elseif($SubjectLimit=='2')
{
    //for 2 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            if(($SingleSub1+$SingleSub2)<=$MarksssLimit)
            {
                $AllMarks="|".$SingleSub1."|".$SingleSub2."|";
                $ArrOfDistThfComb[]=$AllMarks;
            }
        }
    }
}
elseif($SubjectLimit=='3')
{
    //for 3 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                if(($SingleSub1+$SingleSub2+$SingleSub3)<=$MarksssLimit)
                {
                    $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|";
                    $ArrOfDistThfComb[]=$AllMarks;
                }
            }
        }
    }
}
elseif($SubjectLimit=='4')
{
    //for 4 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                foreach($ArrMarksSub_4 as $SingleSub4)
                {
                    if(($SingleSub1+$SingleSub2+$SingleSub3+$SingleSub4)<=$MarksssLimit)
                    {
                        $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|".$SingleSub4."|";
                        $ArrOfDistThfComb[]=$AllMarks;
                    }
                }
            }
        }
    }
}
elseif($SubjectLimit=='5')
{
    //for 5 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                foreach($ArrMarksSub_4 as $SingleSub4)
                {
                    foreach($ArrMarksSub_5 as $SingleSub5)
                    {
                        if(($SingleSub1+$SingleSub2+$SingleSub3+$SingleSub4+$SingleSub5)<=$MarksssLimit)
                        {
                            $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|".$SingleSub4."|".$SingleSub5."|";
                            $ArrOfDistThfComb[]=$AllMarks;
                        }
                    }
                }
            }
        }
    }
}
elseif($SubjectLimit=='6')
{
    //for 6 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                foreach($ArrMarksSub_4 as $SingleSub4)
                {
                    foreach($ArrMarksSub_5 as $SingleSub5)
                    {
                        foreach($ArrMarksSub_6 as $SingleSub6)
                        {
                            if(($SingleSub1+$SingleSub2+$SingleSub3+$SingleSub4+$SingleSub5+$SingleSub6)<=$MarksssLimit)
                            {
                                $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|".$SingleSub4."|".$SingleSub5."|".$SingleSub6."|";
                                $ArrOfDistThfComb[]=$AllMarks;
                            }
                        }
                    }
                }
            }
        }
    }
}
elseif($SubjectLimit=='7')
{
    //for 7 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                foreach($ArrMarksSub_4 as $SingleSub4)
                {
                    foreach($ArrMarksSub_5 as $SingleSub5)
                    {
                        foreach($ArrMarksSub_6 as $SingleSub6)
                        {
                            foreach($ArrMarksSub_7 as $SingleSub7)
                            {
                                if(($SingleSub1+$SingleSub2+$SingleSub3+$SingleSub4+$SingleSub5+$SingleSub6+$SingleSub7)<=$MarksssLimit)
                                {
                                    $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|".$SingleSub4."|".$SingleSub5."|".$SingleSub6."|".$SingleSub7."|";
                                    $ArrOfDistThfComb[]=$AllMarks;
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
elseif($SubjectLimit=='8')
{
    //for 8 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                foreach($ArrMarksSub_4 as $SingleSub4)
                {
                    foreach($ArrMarksSub_5 as $SingleSub5)
                    {
                        foreach($ArrMarksSub_6 as $SingleSub6)
                        {
                            foreach($ArrMarksSub_7 as $SingleSub7)
                            {
                                foreach($ArrMarksSub_8 as $SingleSub8)
                                {
                                    if(($SingleSub1+$SingleSub2+$SingleSub3+$SingleSub4+$SingleSub5+$SingleSub6+$SingleSub7+$SingleSub8)<=$MarksssLimit)
                                    {
                                        $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|".$SingleSub4."|".$SingleSub5."|".$SingleSub6."|".$SingleSub7."|".$SingleSub8."|";
                                        $ArrOfDistThfComb[]=$AllMarks;
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
elseif($SubjectLimit=='9')
{
    //for 9 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                foreach($ArrMarksSub_4 as $SingleSub4)
                {
                    foreach($ArrMarksSub_5 as $SingleSub5)
                    {
                        foreach($ArrMarksSub_6 as $SingleSub6)
                        {
                            foreach($ArrMarksSub_7 as $SingleSub7)
                            {
                                foreach($ArrMarksSub_8 as $SingleSub8)
                                {
                                    foreach($ArrMarksSub_9 as $SingleSub9)
                                    {
                                        if(($SingleSub1+$SingleSub2+$SingleSub3+$SingleSub4+$SingleSub5+$SingleSub6+$SingleSub7+$SingleSub8+$SingleSub9)<=$MarksssLimit)
                                        {
                                            $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|".$SingleSub4."|".$SingleSub5."|".$SingleSub6."|".$SingleSub7."|".$SingleSub8."|".$SingleSub9."|";
                                            $ArrOfDistThfComb[]=$AllMarks;
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
elseif($SubjectLimit=='10')
{
    //for 10 subjects
    foreach($ArrMarksSub_1 as $SingleSub1)
    {
        foreach($ArrMarksSub_2 as $SingleSub2)
        {
            foreach($ArrMarksSub_3 as $SingleSub3)
            {
                foreach($ArrMarksSub_4 as $SingleSub4)
                {
                    foreach($ArrMarksSub_5 as $SingleSub5)
                    {
                        foreach($ArrMarksSub_6 as $SingleSub6)
                        {
                            foreach($ArrMarksSub_7 as $SingleSub7)
                            {
                                foreach($ArrMarksSub_8 as $SingleSub8)
                                {
                                    foreach($ArrMarksSub_9 as $SingleSub9)
                                    {
                                        foreach($ArrMarksSub_10 as $SingleSub10)
                                        {
                                            if(($SingleSub1+$SingleSub2+$SingleSub3+$SingleSub4+$SingleSub5+$SingleSub6+$SingleSub7+$SingleSub8+$SingleSub9+$SingleSub10)<=$MarksssLimit)
                                            {
                                                $AllMarks="|".$SingleSub1."|".$SingleSub2."|".$SingleSub3."|".$SingleSub4."|".$SingleSub5."|".$SingleSub6."|".$SingleSub7."|".$SingleSub8."|".$SingleSub9."|".$SingleSub10."|";
                                                $ArrOfDistThfComb[]=$AllMarks;
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
    }
}
//print_r($ArrOfDistThfComb);
?>