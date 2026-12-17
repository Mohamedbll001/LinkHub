/* read */

<?php

function readData($file)
{
    if (!file_exists($file)) {
        return [];
    }

    $data = file_get_contents($file);

    return json_decode($data, true) ?? [];
}