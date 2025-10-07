<?php

declare (strict_types = 1);

namespace Dk\BannerSlider\Model\Resolver;

use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Exception\GraphQlNoSuchEntityException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\App\ResourceConnection;
use Dk\BannerSlider\Model\ResourceModel\Banner\CollectionFactory;
use Magento\Store\Model\StoreManagerInterface;
use Magento\Framework\UrlInterface;

class BannerResolver implements ResolverInterface
{
    /**
     * Data Constructor
     *
     * @param ResourceConnection $resourceConnection
     */
    public function __construct(
        protected ResourceConnection $resourceConnection,
        protected CollectionFactory $collectionFactory,
        protected StoreManagerInterface $storeManager
    ) {
    }

    /**
     * @inheritdoc
     */
    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        array $value = null,
        array $args = null
    ) {
        $response = [];
        $response['data'] = [];
        $response['message'] = 'Failure';

        $message = $this->validateData($args);
        if (!empty($message)) {
            $response['message'] = $message;
        } else {
            $status = $args['status'] ?? null;
            $collection = $this->collectionFactory->create();
            $collection->addFieldToFilter('status', $status);
            $collection->setOrder('sort_order', 'ASC');

            if ($collection->getSize() > 0) {
                $response['message'] = 'Success';
                $mediaBase = rtrim($this->storeManager->getStore()->getBaseUrl(UrlInterface::URL_TYPE_MEDIA), '/');
                foreach($collection as $banner) {
                    $imageUrl = '';
                    $item = $banner->getData();
                    if (!empty($item['image_url'])) {
                        $item['image_url'] = $mediaBase . '/' . $item['image_url'];
                    }
                    $response['data'][] = $item;
                }
            }
        }
        return $response;
    }

    /**
     * Validates the 'type' argument.
     *
     * @param array $args Input arguments containing 'type'.
     * @throws GraphQlInputException If 'type' is not set, empty, or not a string.
     */
    private function validateData(array $args): string
    {
        $message = '';
        if (!isset($args['status'])) {
            $message = 'Status should be specified';
        }

        if (is_string($args['status'])) {
            $message = 'Status should not be string';
        }
        return $message;
    }

}