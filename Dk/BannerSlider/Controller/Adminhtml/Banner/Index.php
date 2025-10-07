<?php
namespace Dk\BannerSlider\Controller\Adminhtml\Banner;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    protected $resultPageFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
    }

    public function execute()
    {
        // die('raghav');
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Dk_BannerSlider::banner');
        $resultPage->getConfig()->getTitle()->prepend(__('Banner Sliders'));
        return $resultPage;
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Dk_BannerSlider::banner');
    }
}