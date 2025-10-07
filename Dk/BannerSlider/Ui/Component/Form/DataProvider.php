<?php

namespace Dk\BannerSlider\Ui\Component\Form;

use Magento\Framework\App\RequestInterface;
use Magento\Ui\DataProvider\AbstractDataProvider;
use Dk\BannerSlider\Model\ResourceModel\Banner\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem\Io\File as IoFile;

class DataProvider extends AbstractDataProvider
{
    /**
     * @var \Dk\BannerSlider\Model\ResourceModel\Banner\Collection
     */
    protected $collection;
    protected $loadedData;
    protected $storeManager;
    protected $directoryList;
    protected $ioFile;


    public function __construct(
        $name,
        $primaryFieldName,
        $requestFieldName,
        CollectionFactory $collectionFactory,
        StoreManagerInterface $storeManager,
        DirectoryList $directoryList,
        IoFile $ioFile,
        array $meta = [],
        array $data = []
    ) {
        $this->collection = $collectionFactory->create();
        $this->storeManager = $storeManager;
        $this->directoryList = $directoryList;
        $this->ioFile = $ioFile;
        parent::__construct($name, $primaryFieldName, $requestFieldName, $meta, $data);
    }

    /**
     * Get data for UI listing
     *
     * @return array
     */
    public function getData()
    {
        if (isset($this->loadedData)) {
            return $this->loadedData;
        }

        if (!$this->collection->isLoaded()) {
            $this->collection->load();
        }

        $loaded = [];
        $mediaBase = rtrim($this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA), '/');
        foreach ($this->collection->getItems() as $banner) {
            $item = $banner->getData();
            // ensure we check the data array for image_url (not the model like an array)
            if (!empty($item['image_url']) && is_string($item['image_url'])) {
                $file = ltrim($item['image_url'], '/');
                $fullPath = $this->directoryList->getPath(DirectoryList::MEDIA) . DIRECTORY_SEPARATOR . $file;
                $size = 0;
                $type = '';
                if (is_file($fullPath)) {
                    $size = @filesize($fullPath) ?: 0;
                    if (function_exists('finfo_open')) {
                        $finfo = finfo_open(FILEINFO_MIME_TYPE);
                        $type = finfo_file($finfo, $fullPath);
                        finfo_close($finfo);
                    }
                }
                $item['image_url'] = [
                    [
                        'name' => basename($file),
                        'url'  => $mediaBase . '/' . $file,
                        'size' => $size,
                        'type' => $type,
                    ]
                ];
            }
            $loaded[$banner->getId()] = $item;
        }

        $this->loadedData = $loaded;
        return $this->loadedData;
    }
}
