<?php

declare(strict_types=1);

namespace VendorName\ModuleName\Block;

use Magento\Catalog\Helper\Data as CatalogHelper;
use Magento\Catalog\Model\Product;
use Magento\InventorySalesApi\Api\{StockResolverInterface,GetProductSalableQtyInterface};
use Magento\InventorySalesApi\Api\Data\SalesChannelInterface;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\View\Element\Template;

class StockLeft extends Template 
{

    public function __construct(
        Template\Context $context,
        private CatalogHelper $catalogHelper,
        private StockResolverInterface $stockResolver,
        private StoreManagerInterface $storeManager,
        private Product $product,
        private GetProductSalableQtyInterface $salableQty,
        array $data = []
    ) {
        $this->product = $this->catalogHelper->getProduct();
        parent::__construct($context, $data);
    }

    public function getRemainingQuantity(): float
    {
        $websiteCode = $this->storeManager
            ->getWebsite()
            ->getCode();

        $stock = $this->stockResolver->execute(
            SalesChannelInterface::TYPE_WEBSITE,
            $websiteCode
        );

        return $this->salableQty->execute(
            $this->product->getSku(),
            (int) $stock->getStockId()
        );
    }

    protected function getCurrentProduct(): ?Product
    {
        return $this->catalogHelper->getProduct();
    }

}