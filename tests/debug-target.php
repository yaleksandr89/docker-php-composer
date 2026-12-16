<?php
// Синтетический сценарий пошаговой отладки.
function twice($number)
{
    return $number * 2;
}
$probe = 21;
$result = twice($probe);
echo $result, PHP_EOL;
