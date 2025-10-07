<?php

namespace Dk\BannerSlider\Ui\DataProvider;

use Magento\Framework\App\RequestInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Dk\BannerSlider\Model\ResourceModel\Banner\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;

class BannerDataProvider extends AbstractDataProvider
{
    /**
     * @var \Dk\BannerSlider\Model\ResourceModel\Banner\Collection
     */
    protected $collection;
    protected $storeManager;


    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        StoreManagerInterface $storeManager,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->storeManager = $storeManager;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Get data for UI listing
     *
     * @return array
     */
    public function getData()
    {
        // die('here in dataprovider'); 
        if (!$this->collection->isLoaded()) {
            $this->collection->load();
        }

        $items = [];
        foreach ($this->collection as $banner) {
            $data = $banner->getData();

            // Add full image URL for thumbnail rendering
            if (!empty($data['image_url'])) {
                $data['image_url'] = $this->storeManager->getStore()->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA) . $data['image_url'];
            }

            $items[] = $data;
        }

        return [
            'totalRecords' => $this->collection->getSize(),
            'items' => array_values($items),
        ];
    }

}
