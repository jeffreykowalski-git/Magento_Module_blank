<?php

declare(strict_types=1);

namespace VendorName\ModuleName\Logger;

use Magento\Framework\Logger\Handler\Base;
use Monolog\Logger;

class Handler extends Base
{
    protected $fileName = '/var/log/custom.log';
    protected $loggerType = Logger::DEBUG;
}