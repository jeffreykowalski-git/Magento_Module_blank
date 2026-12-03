<?php

/**
 * AROUND interceptor Example
 */

declare(strict_types=1);

namespace VendorName\ModuleName\Plugin;

use Psr\Log\LoggerInterface;
use Magento\Catalog\Api\ProductRepositoryInterface;

class ProductRepositoryAround
{
    public function __construct(
        private readonly LoggerInterface $logger
    ){}

    public function aroundGetById(
        ProductRepositoryInterface $subject,
        callable $proceed,//Note callable here
        $productId, 
        $editMode = false,
        $storeId = null,
        $forceReload = false
    ){

        $this->logger->debug("Before original method");

        $result = $proceed(
            $productId, 
            $editMode,
            $storeId,
            $forceReload
        );

        $this->logger->debug("After original method");

        return $result;
    }
}