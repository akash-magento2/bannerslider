<?php
namespace Dk\BannerSlider\Controller\Adminhtml\Banner;

use Magento\Backend\App\Action;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\Filesystem;
use Magento\Framework\Controller\ResultFactory;
use Magento\MediaStorage\Model\File\UploaderFactory;
use Psr\Log\LoggerInterface;

class Upload extends Action
{
    protected $filesystem;
    protected $uploaderFactory;
    protected $logger;

    public function __construct(
        Action\Context $context,
        Filesystem $filesystem,
        UploaderFactory $uploaderFactory,
        LoggerInterface $logger
    ) {
        parent::__construct($context);
        $this->filesystem = $filesystem;
        $this->uploaderFactory = $uploaderFactory;
        $this->logger = $logger;
    }

    public function execute()
    {
        try {
            // Create uploader for 'image_url' field
            $uploader = $this->uploaderFactory->create(['fileId' => 'image_url']);
            $uploader->setAllowedExtensions(['jpg', 'jpeg', 'png']);
            $uploader->setAllowRenameFiles(true);
            $uploader->setFilesDispersion(false);

            // Get media directory
            $mediaDir = $this->filesystem->getDirectoryWrite(DirectoryList::MEDIA);
            $target = $mediaDir->getAbsolutePath('banners');

            // Save the file
            $result = $uploader->save($target);

            if (!$result) {
                throw new \Magento\Framework\Exception\LocalizedException(__('File cannot be saved to the destination folder.'));
            }

            // Create final URL
            $mediaUrl = $this->getMediaUrl() . 'banners/' . ltrim($result['file'], '/');

            $response = [
                'name' => $result['file'],
                'type' => $result['type'],
                'url'  => $mediaUrl,
                'size' => $result['size'],
            ];

            return $this->resultFactory->create(ResultFactory::TYPE_JSON)->setData($response);

        } catch (\Exception $e) {
            // Log error to var/log/system.log
            $this->logger->error('Banner upload error: ' . $e->getMessage(), ['exception' => $e]);

            return $this->resultFactory->create(ResultFactory::TYPE_JSON)->setData([
                'error' => $e->getMessage(),
                'errorcode' => $e->getCode(),
            ]);
        }
    }

    protected function getMediaUrl()
    {
        return $this->_objectManager->get(\Magento\Store\Model\StoreManagerInterface::class)
            ->getStore()
            ->getBaseUrl(\Magento\Framework\UrlInterface::URL_TYPE_MEDIA);
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Dk_BannerSlider::banner');
    }
}
