<?php

namespace Dk\BannerSlider\Model;

use Magento\Framework\Model\AbstractModel;

class Banner extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Dk\BannerSlider\Model\ResourceModel\Banner::class);
    }

    public function getImageUrl()
    {
        if ($this->getData('image_url')) {
            $objectManager = \Magento\Framework\App\ObjectManager::getInstance();
            $storeManager = $objectManager->get(\Magento\Store\Model\StoreManagerInterface::class);
            return $storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . $this->getData('image_url');
        }
        return '';
    }
}

