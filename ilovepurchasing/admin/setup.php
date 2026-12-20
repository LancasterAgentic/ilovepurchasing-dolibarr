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

// Load Dolibarr environment
$res = 0;
if (!$res && file_exists('../../main.inc.php')) {
    $res = @include '../../main.inc.php';
}
if (!$res && file_exists('../../../main.inc.php')) {
    $res = @include '../../../main.inc.php';
}
if (!$res) {
    die('Include of main fails');
}

require_once DOL_DOCUMENT_ROOT.'/core/lib/admin.lib.php';

$langs->loadLangs(array('admin', 'ilovepurchasing@ilovepurchasing'));

if (!$user->admin) {
    accessforbidden();
}

$page_name = 'ILovePurchasingSetup';
llxHeader('', $langs->trans($page_name));

$linkback = '<a href="'.DOL_URL_ROOT.'/admin/modules.php?restore_lastsearch_values=1">'.$langs->trans('BackToModuleList').'</a>';
print load_fiche_titre($langs->trans($page_name), $linkback, 'title_setup');

print '<div class="fichecenter">';
print '<p>'.$langs->trans('ILovePurchasingSetupIntro').'</p>';
print '<ol>';
print '<li>'.$langs->trans('ILovePurchasingStep1').'</li>';
print '<li>'.$langs->trans('ILovePurchasingStep2').'</li>';
print '<li>'.$langs->trans('ILovePurchasingStep3').'</li>';
print '</ol>';
print '<p><a class="button" target="_blank" rel="noopener noreferrer" href="https://app.ilovepurchasing.com/connect?system=dolibarr">'.$langs->trans('ILovePurchasingConnectButton').'</a> ';
print '<a class="button" target="_blank" rel="noopener noreferrer" href="https://ilovepurchasing.com/how-to-run-purchasing-in-dolibarr">'.$langs->trans('ILovePurchasingGuideButton').'</a></p>';
print '<p class="opacitymedium">Remote MCP Endpoint: <code>https://api.ilovepurchasing.com/mcp</code> &middot; Support: <a href="mailto:support@ilovepurchasing.com">support@ilovepurchasing.com</a></p>';
print '<p class="opacitymedium"><em>'.$langs->trans('ILovePurchasingDisclaimer').'</em></p>';
print '</div>';

llxFooter();
$db->close();
