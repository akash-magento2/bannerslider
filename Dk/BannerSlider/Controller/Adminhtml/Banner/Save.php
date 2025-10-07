<?php
namespace Dk\BannerSlider\Controller\Adminhtml\Banner;

use Magento\Backend\App\Action;
use Dk\BannerSlider\Model\BannerFactory;
use Dk\BannerSlider\Model\ResourceModel\Banner as BannerResource;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Psr\Log\LoggerInterface;

class Save extends Action
{
    protected $bannerFactory;
    protected $bannerResource;
    protected $filesystem;
    protected $uploaderFactory;
    protected $logger;

    public function __construct(
        Action\Context $context,
        BannerFactory $bannerFactory,
        BannerResource $bannerResource,
        Filesystem $filesystem,
        UploaderFactory $uploaderFactory,
        LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->bannerFactory = $bannerFactory;
        $this->bannerResource = $bannerResource;
        $this->filesystem = $filesystem;
        $this->uploaderFactory = $uploaderFactory;
        $this->logger = $logger;
    }

    public function execute()
    {
        $data = $this->getRequest()->getPostValue();
        
        $resultRedirect = $this->resultRedirectFactory->create();

        $this->logger->info('Banner Save Request Data', $data ?? []);

        try {
            if (empty($data)) {
                throw new \Exception('No data received from form.');
            }

            // Create or load model
            $banner = $this->bannerFactory->create();
            if (!empty($data['banner_id'])) {
                $this->bannerResource->load($banner, $data['banner_id']);
            }

            // Handle image_url from form (uploaded via Upload.php)
            if (isset($data['image_url']) && is_array($data['image_url']) && !empty($data['image_url'][0]['name'])) {
                $data['image_url'] = 'banners/' . $data['image_url'][0]['name'];
            } elseif (isset($data['image_url'][0]['url'])) {
                $urlParts = explode('/media/', $data['image_url'][0]['url']);
                $data['image_url'] = isset($urlParts[1]) ? $urlParts[1] : $data['image_url'][0]['url'];
            } elseif (isset($data['image_url']['delete']) && $data['image_url']['delete'] == '1') {
                $data['image_url'] = null;
            } else {
                unset($data['image_url']);
            }
            
            // Map only valid DB fields (ignore UI metadata)
            if (!empty($data['banner_id'])) {
                $allowedFields = ['banner_id', 'title', 'image_url', 'link', 'status', 'sort_order'];
            } else {
                $allowedFields = ['title', 'image_url', 'link', 'status', 'sort_order'];
            }
            $filteredData = array_intersect_key($data, array_flip($allowedFields));

            $this->logger->info('Filtered Data before save', $filteredData);

            $banner->setData($filteredData);
            $banner->setDataChanges(true);
            $this->bannerResource->save($banner);

            if (!$banner->getId()) {
                throw new \Exception('Failed to save banner — no ID returned. Data: ' . json_encode($filteredData));
            }

            $this->logger->info('Banner saved successfully', ['id' => $banner->getId()]);
            $this->messageManager->addSuccessMessage(__('Banner saved successfully.'));
            return $resultRedirect->setPath('*/*/index');

        } catch (\Exception $e) {echo $e->getMessage();die;
            $this->logger->error('Banner save failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'data' => $data,
                'filtered_data' => $filteredData ?? []
            ]);
            $this->messageManager->addErrorMessage(__('Error: %1', $e->getMessage()));
            return $resultRedirect->setPath('*/*/edit', ['banner_id' => $this->getRequest()->getParam('banner_id')]);
        }
    }
}