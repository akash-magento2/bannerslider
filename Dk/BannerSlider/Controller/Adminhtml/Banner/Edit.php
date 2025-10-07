<?php
namespace Dk\BannerSlider\Controller\Adminhtml\Banner;

use Magento\Backend\App\Action;
use Magento\Framework\View\Result\PageFactory;
use Dk\BannerSlider\Model\BannerFactory;

class Edit extends Action
{
    protected $resultPageFactory;
    protected $bannerFactory;

    public function __construct(
        Action\Context $context,
        PageFactory $resultPageFactory,
        BannerFactory $bannerFactory
    ) {
        parent::__construct($context);
        $this->resultPageFactory = $resultPageFactory;
        $this->bannerFactory = $bannerFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('banner_id');
        $banner = $this->bannerFactory->create();

        if ($id) {
            $banner->load($id);
            if (!$banner->getId()) {
                $this->messageManager->addErrorMessage(__('This banner no longer exists.'));
                return $this->_redirect('*/*/');
            }
        }

        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Dk_BannerSlider::banner');
        $resultPage->getConfig()->getTitle()->prepend($id ? __('Edit Banner') : __('New Banner'));
        return $resultPage;
    }
}