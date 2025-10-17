<?
function padding($num, $size) {
    $s = $num."";
    while (strlen($s) < $size) {
        $s = "0".$s;
    }
    return $s;
}

function encodeDigit($digit) {
    return base_convert($digit,10,36);
}

function decodeDigit($digit) {
    return base_convert($digit,36,10);
}

function encode($license, $exam, $student, $template) 
{
    // if (empty($template)) 
    // {
    //     $template='1';
    // }
    
    if ($license > 35 or $license < 0) {
        return false;
    }
    if ($exam > 1679615 or $exam < 0) {
        return false;
    }
    if ($student > 1679615 or $student < 0) {
        return false;
    }
    if ($template > 46655 or $template < 0) {
        return false;
    }

    $code = '';
    $l = encodeDigit($license);
    $l = padding($l, 1);

    $e = encodeDigit($exam);
    $e = padding($e, 4);

    $s = encodeDigit($student);
    $s = padding($s, 4);

    $t = encodeDigit($template);
    $t = padding($t, 3);

    $code = $l."".$e."".$s."".$t;

    $code = strtoupper($code);

    return $code;

}

function decode($code) {
    if (strlen($code)!= 12) {
        return false;
    }

    $l = substr($code,0, 1);
    $l = decodeDigit($l);

    $e = substr($code,1, 4);
    $e = decodeDigit($e);

    $s = substr($code,5, 4);
    $s = decodeDigit($s);

    $t = substr($code,9, 3);
    $t = decodeDigit($t);
    
    unset($Key);
    $Key[]=$l;
    $Key[]=$e;
    $Key[]=$s;
    $Key[]=$t;
    return $Key;
}
?>