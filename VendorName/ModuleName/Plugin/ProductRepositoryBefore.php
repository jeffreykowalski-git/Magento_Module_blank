<?php

/**
 * BEFORE plugin example interceptor
 */

declare(strict_types=1);

namespace VendorName\ModuleName\Plugin;

use Magento\Catalog\Api\ProductRepositoryInterface;
use Psr\Log\LoggerInterface;

class ProductRepositoryBefore
{

    public function __construct(
        private readonly LoggerInterface $logger
    ){}

    public function beforeGetById(
        ProductRepositoryInterface $subject,
        $productId,
        $editMode = false,
        $storeId = null,
        $forceReload = false
    ){
        //Modify or inspect here

        $this->logger->debug("Product ID: " . $productId);

        return[
            $productId,
            $editMode,
            $storeId,
            $forceReload
        ];
    }

}