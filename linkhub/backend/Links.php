<?php

require_once __DIR__ . "/storage.php";

function addLink($file, $title, $url) {

    $links = readData($file);

    $newLink = [
        "link_id" => uniqid(),
        "user_id" => 1,
        "title" => $title,
        "url" => $url
    ];

    $links[] = $newLink;

    return writeData($file, $links);
}

function deleteLink($file, $linkId) {
    $links = readData($file);

    $updatedLinks = array_filter($links, function ($link) use ($linkId) {
        return $link["link_id"] !== $linkId;
    });

    return writeData($file, array_values($updatedLinks));
}
