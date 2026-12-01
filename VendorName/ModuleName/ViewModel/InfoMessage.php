<?php

declare(strict_types=1);

namespace VendorName\ModuleName\ViewModel;

use Magento\Framework\View\Element\Block\ArgumentInterface;
use Magento\Framework\Phrase;

class InfoMessage implements ArgumentInterface
{
    public function __construct()
    {}

    public function getMessage(): Phrase
    {
        return __("Hello from inside block.");
    }

    public function getCurrentTimestamp(): string
    {
        return date('n/j/Y H:i:s');
    }
}