<?php

declare(strict_types=1);

namespace VendorName\ModuleName\Model;

use VendorName\ModuleName\Api\CategoryInterface as Category;

class Product
{

    function __construct(
        private Category $category,
    ) {}


    function getCategoryName(): string 
    {
        return $this->category->getName();
    }

}