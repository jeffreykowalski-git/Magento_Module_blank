<?php

/**
 * Event Custom Observer
 */

declare(strict_types=1);

namespace VendorName\ModuleName\Observer;

use Magento\Framework\Event\{Observer,ObserverInterface};
use Psr\Log\LoggerInterface;


class ProductSaveObserver implements ObserverInterface
{
    public function __construct(
        private readonly LoggerInterface $logger
    ){}

    public function execute(Observer $observer): void
    {
        $product = $observer->getEvent()->getProduct();
    
        $this->logger->debug(
            'Product saved: ' . $product->getName() . ' Id: ' . $product->getId()
        );
    }

}