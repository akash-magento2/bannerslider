<?php
namespace Dk\BannerSlider\Model\ResourceModel\Banner;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(\Dk\BannerSlider\Model\Banner::class, \Dk\BannerSlider\Model\ResourceModel\Banner::class);
    }
}