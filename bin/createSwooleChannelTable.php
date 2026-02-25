<?php

use Laravel\Octane\Tables\TableFactory;
use Swoole\Table;

require_once __DIR__ . '/../src/Tables/TableFactory.php';


$channelTable = TableFactory::make(
    1000
);
$channelTable->column('channel', Table::TYPE_STRING,  10000);
$channelTable->column('fd', Table::TYPE_INT);

$channelTable->create();

return $channelTable;
