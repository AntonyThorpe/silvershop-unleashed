<?php

declare(strict_types=1);

namespace AntonyThorpe\SilverShopUnleashed\BulkLoader;

use AntonyThorpe\Consumer\BulkLoader;

class ProductCategoryBulkLoader extends BulkLoader
{
    /**
     * Column Map
     * @var array
     */
    public $columnMap = [
        'Guid' => 'Guid',
        'GroupName' => 'Title'
    ];

    /**
     * Keys that need to be unique
     * @var array
     */
    public $duplicateChecks = [
        'Guid', 'Title'
    ];
}
