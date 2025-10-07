<?php
namespace Dk\BannerSlider\Controller\Adminhtml\Banner;

use Magento\Backend\App\Action;
use Dk\BannerSlider\Model\BannerFactory;

class Delete extends Action
{
    protected $bannerFactory;

    public function __construct(
        Action\Context $context,
        BannerFactory $bannerFactory
    ) {
        parent::__construct($context);
        $this->bannerFactory = $bannerFactory;
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('banner_id');
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($id) {
            try {
                $banner = $this->bannerFactory->create();
                $banner->load($id);
                $banner->delete();
                $this->messageManager->addSuccessMessage(__('Banner deleted successfully.'));
                return $resultRedirect->setPath('*/*/');
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
                return $resultRedirect->setPath('*/*/edit', ['banner_id' => $id]);
            }
        }
        $this->messageManager->addErrorMessage(__('Banner could not be deleted.'));
        return $resultRedirect->setPath('*/*/');
    }
}