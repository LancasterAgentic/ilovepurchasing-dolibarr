<?php
/* Copyright (C) 2026 Lancaster Agentic LLC <support@ilovepurchasing.com>
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with this program.  If not, see <https://www.gnu.org/licenses/>.
 */

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

/**
 * Module descriptor for the I Love Purchasing connector for Dolibarr ERP/CRM.
 */
class modILovePurchasing extends DolibarrModules
{
    /**
     * Constructor.
     *
     * @param DoliDB $db Database handler
     */
    public function __construct($db)
    {
        global $conf;

        $this->db = $db;
        $this->numero = 500912;
        $this->rights_class = 'ilovepurchasing';
        $this->family = 'products';
        $this->module_position = '90';
        $this->name = preg_replace('/^mod/i', '', get_class($this));
        $this->description = 'ILovePurchasingDesc';
        $this->descriptionlong = 'ILovePurchasingDescLong';
        $this->editor_name = 'Lancaster Agentic LLC';
        $this->editor_url = 'https://ilovepurchasing.com/purchasing/dolibarr';
        $this->version = '1.0.0';
        $this->const_name = 'MAIN_MODULE_'.strtoupper($this->name);
        $this->picto = 'ilovepurchasing@ilovepurchasing';

        $this->module_parts = array(
            'triggers' => 0,
            'login' => 0,
            'substitutions' => 0,
            'menus' => 0,
            'tpl' => 0,
            'barcode' => 0,
            'models' => 0,
            'printing' => 0,
            'theme' => 0,
            'css' => array(),
            'js' => array(),
            'hooks' => array(),
            'moduleforexternal' => 0,
        );

        $this->dirs = array();
        $this->config_page_url = array('setup.php@ilovepurchasing');
        $this->hidden = false;
        $this->depends = array('modProduct', 'modStock', 'modFournisseur');
        $this->requiredby = array();
        $this->conflictwith = array();
        $this->langfiles = array('ilovepurchasing@ilovepurchasing');
        $this->phpmin = array(7, 4);
        $this->need_dolibarr_version = array(16, 0);
        $this->warnings_activation = array();
        $this->warnings_activation_ext = array();
        $this->const = array();
        $this->tabs = array();
        $this->dictionaries = array();
        $this->boxes = array();
        $this->cronjobs = array();
        $this->rights = array();
        $this->menu = array();

        if (!isset($conf->ilovepurchasing) || !isset($conf->ilovepurchasing->enabled)) {
            $conf->ilovepurchasing = new stdClass();
            $conf->ilovepurchasing->enabled = 0;
        }
    }

    /**
     * Enable module.
     *
     * @param string $options Options
     * @return int 1 if OK, 0 if KO
     */
    public function init($options = '')
    {
        $sql = array();
        return $this->_init($sql, $options);
    }

    /**
     * Disable module.
     *
     * @param string $options Options
     * @return int 1 if OK, 0 if KO
     */
    public function remove($options = '')
    {
        $sql = array();
        return $this->_remove($sql, $options);
    }
}
