<?php

declare(strict_types=1);

namespace VendorName\ModuleName\Controller\Example;

use Magento\Framework\App\Action\HttpGetActionInterface;
use Magento\Framework\View\Result\Page;
use Magento\Framework\View\Result\PageFactory;
use VendorName\ModuleName\Logger\CustomLogger;

class Index implements HttpGetActionInterface
{
    public function __construct(
        private CustomLogger $mylog,
        private PageFactory $pageFactory,
    ){}

    public function execute(): Page
    {

        $this->mylog->debug('testing 1 2 3');

        return $this->pageFactory->create();
    }
}