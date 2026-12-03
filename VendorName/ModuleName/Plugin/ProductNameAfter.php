<?php

/**
 * AFTER plugin example interceptor
 */
 
declare(strict_types=1);

namespace VendorName\ModuleName\Plugin;

use Magento\Catalog\Model\Product;

class ProductNameAfter
{
    public function afterGetName(
        Product $subject,
        $result,
    ){
        return $result . ' - Added After!';
    }
}
