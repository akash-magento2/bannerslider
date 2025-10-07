<?php
namespace Dk\BannerSlider\Block\Adminhtml\Banner\Edit;

use Magento\Framework\View\Element\UiComponent\Control\ButtonProviderInterface;

class DeleteButton implements ButtonProviderInterface
{
    public function getButtonData()
    {
        $data = [];
        if ($this->getBannerId()) {
            $data = [
                'label' => __('Delete Banner'),
                'class' => 'delete',
                'data_attribute' => [
                    'mage-init' => [
                        'button' => ['event' => 'delete', 'target' => '#edit_form'],
                    ],
                    'form-role' => 'delete',
                ],
                'sort_order' => 20,
            ];
        }
        return $data;
    }

    private function getBannerId()
    {
        return (int) $this->getRequest()->getParam('banner_id');
    }

    private function getRequest()
    {
        return \Magento\Framework\App\ObjectManager::getInstance()->get(\Magento\Framework\App\RequestInterface::class);
    }
}