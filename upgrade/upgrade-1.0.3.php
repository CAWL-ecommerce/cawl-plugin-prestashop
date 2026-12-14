<?php
/**
 * 2021 CAWL Online Payments
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Academic Free License 3.0 (AFL-3.0).
 * It is also available through the world-wide-web at this URL: https://opensource.org/licenses/AFL-3.0
 *
 * @author    PrestaShop partner
 * @copyright 2021 CAWL Online Payments
 * @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

const ADVANCED_SETTINGS_COLUMN_NAME = 'WORLDLINEOP_ADVANCED_SETTINGS';
const THREE_DS_EXEMPTED_DEFAULT_TYPE = 'low-value';
const THREE_DS_EXEMPTED_DEFAULT_VALUE = '30';

/**
 * Updates module from previous versions to the version 1.0.3
 * Modify database: Update threeDS advanced settings
 */
function upgrade_module_1_0_3()
{
    $previousShopContext = cawlop_get_shop_context_1_0_3();
    Shop::setContext(Shop::CONTEXT_ALL);

    $db = Db::getInstance();

    $sql = 'SELECT * FROM ' . _DB_PREFIX_ . 'configuration WHERE name = "WORLDLINEOP_ADVANCED_SETTINGS"';
    $results = $db->executeS($sql);

    foreach ($results as $result) {
        if (!array_key_exists('value', $result) || empty($result['value'])) {
            continue;
        }
        $advancedSettingsArray = json_decode($result['value'], true);

        if (shouldUpdateThreeDSConfiguration($advancedSettingsArray)) {
            $advancedSettingsArray['threeDSExemptedType'] = THREE_DS_EXEMPTED_DEFAULT_TYPE;
            $advancedSettingsArray['threeDSExemptedValue'] = THREE_DS_EXEMPTED_DEFAULT_VALUE;
        }

        Configuration::updateValue(
            ADVANCED_SETTINGS_COLUMN_NAME,
            json_encode($advancedSettingsArray),
            false,
            $result['id_shop_group'],
            $result['id_shop']
        );
    }

    $sql = 'UPDATE ' . _DB_PREFIX_ . 'configuration
        SET name = CASE 
            WHEN name = "WORLDLINEOP_ADVANCED_SETTINGS" THEN "CAWLOP_ADVANCED_SETTINGS"
            WHEN name = "WORLDLINEOP_SHOW_ADVANCED_SETTINGS" THEN "CAWLOP_SHOW_ADVANCED_SETTINGS"
            WHEN name = "WORLDLINEOP_ACCOUNT_SETTINGS" THEN "CAWLOP_ACCOUNT_SETTINGS"
            WHEN name = "WORLDLINEOP_PAYMENT_METHODS_SETTINGS" THEN "CAWLOP_PAYMENT_METHODS_SETTINGS"
        END
        WHERE name IN (
            "WORLDLINEOP_ADVANCED_SETTINGS",
            "WORLDLINEOP_ACCOUNT_SETTINGS",
            "WORLDLINEOP_PAYMENT_METHODS_SETTINGS",
            "WORLDLINEOP_SHOW_ADVANCED_SETTINGS"
        )';

    $db->execute($sql);

    cawlop_restore_shop_context_1_0_3($previousShopContext);

    return true;
}

/**
 * @param array $advancedSettingsArray
 *
 * @return bool
 */
function shouldUpdateThreeDSConfiguration($advancedSettingsArray)
{
    return array_key_exists('threeDSExempted', $advancedSettingsArray) && $advancedSettingsArray['threeDSExempted'];
}

/**
 * Captures the current shop context together with the shop and shop group IDs,
 * so it can be fully restored after switching to Shop::CONTEXT_ALL.
 *
 * @return array
 */
function cawlop_get_shop_context_1_0_3()
{
    return [
        'context' => Shop::getContext(),
        'idShop' => Shop::getContextShopID(),
        'idShopGroup' => Shop::getContextShopGroupID(),
    ];
}

/**
 * Restores a shop context captured by cawlop_get_shop_context_1_0_3().
 * Shop::setContext(Shop::CONTEXT_SHOP) must never be called with a null ID: on PrestaShop 9
 * it throws a TypeError from Shop::getGroupIdFromShopId().
 *
 * @param array $savedShopContext
 *
 * @return void
 */
function cawlop_restore_shop_context_1_0_3(array $savedShopContext)
{
    $context = (int) $savedShopContext['context'];

    if ($context === Shop::CONTEXT_ALL) {
        Shop::setContext(Shop::CONTEXT_ALL);

        return;
    }

    if ($context === Shop::CONTEXT_GROUP && !empty($savedShopContext['idShopGroup'])) {
        Shop::setContext(Shop::CONTEXT_GROUP, (int) $savedShopContext['idShopGroup']);

        return;
    }

    Shop::setContext(Shop::CONTEXT_SHOP, cawlop_resolve_shop_id_1_0_3($savedShopContext['idShop']));
}

/**
 * @param int|null $idShop
 *
 * @return int
 */
function cawlop_resolve_shop_id_1_0_3($idShop)
{
    if (!empty($idShop)) {
        return (int) $idShop;
    }

    $contextShop = Context::getContext()->shop;
    if (Validate::isLoadedObject($contextShop)) {
        return (int) $contextShop->id;
    }

    return (int) Configuration::get('PS_SHOP_DEFAULT');
}
