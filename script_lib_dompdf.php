<?php
/**
 * @package     Joomla.Library
 * @subpackage  J2Commerce.lib_dompdf
 *
 * @copyright Copyright (C) 2014-2024 Weblogicx India. All rights reserved.
 * @copyright Copyright (C) 2025 J2Commerce, LLC. All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.html GNU/GPLv3 or later
 * @website https://www.j2commerce.com
 */

defined('_JEXEC') or die;

use Joomla\CMS\Component\ComponentHelper;
use Joomla\CMS\Factory;
use Joomla\CMS\Installer\InstallerAdapter;
use Joomla\CMS\Installer\InstallerScript;
use Joomla\Filesystem\Path;

class lib_dompdfInstallerScript extends InstallerScript
{
    public function __construct($installer)
    {
        $this->minimumJoomla = '4.0.0';
    }
}
