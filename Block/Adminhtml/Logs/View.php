<?php

/**
 * HiPay Fullservice Magento
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Apache 2.0 Licence
 * that is bundled with this package in the file LICENSE.md.
 * It is also available through the world-wide-web at this URL:
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * @copyright Copyright (c) 2016 - HiPay
 * @license   http://www.apache.org/licenses/LICENSE-2.0 Apache 2.0 Licence
 * @link      https://github.com/hipay/hipay-fullservice-sdk-magento2-log-viewer
 */

namespace HiPay\LogViewer\Block\Adminhtml\Logs;

use Magento\Backend\Block\Template;
use Magento\Framework\Filesystem;
use Magento\Framework\App\Filesystem\DirectoryList;

class View extends Template
{
    protected $filesystem;

    public function __construct(
        Template\Context $context,
        Filesystem $filesystem,
        array $data = []
    ) {
        $this->filesystem = $filesystem;
        parent::__construct($context, $data);
    }

    public function getLogFiles()
    {
        $logDirectory = $this->filesystem->getDirectoryRead(DirectoryList::LOG);
        $logDir = $logDirectory->getAbsolutePath();

        $files = glob($logDir . '*.log');

        if (empty($files)) {
            return ['system.log'];
        }

        return array_map('basename', $files);
    }
}
