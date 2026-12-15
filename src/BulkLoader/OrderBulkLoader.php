<?php

declare(strict_types=1);

namespace AntonyThorpe\SilverShopUnleashed\BulkLoader;

use AntonyThorpe\Consumer\BulkLoader;
use SilverShop\Model\Order;

class OrderBulkLoader extends BulkLoader
{
    public $columnMap = [
        'Guid' => 'Guid',
        'OrderStatus' => 'Status'
    ];

    public $duplicateChecks = [
        'Guid'
    ];
}
