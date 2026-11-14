<?php
declare(strict_types=1);

function startSN($result)
{
    return ($result->currentPage() * $result->perPage()) - $result->perPage() + 1;
}

function endSN($result)
{
    return $result->total() - (($result->currentPage() - 1) * $result->perPage());
}