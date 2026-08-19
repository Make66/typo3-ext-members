<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use Taketool\Members\Controller\MemberController;

if (!defined('TYPO3')) {
    die('Access denied.');
}

// TYPO3 v12 fallback for the "taketool/members" Site Set (TYPO3 v13-only, see
// Configuration/Sets/Members/): auto-load the same constants/setup instance-wide instead of
// requiring a manual "Include static (from extensions)" step - see Documentation/Architecture.md.
ExtensionManagementUtility::addTypoScriptConstants(
    (string)file_get_contents(GeneralUtility::getFileAbsFileName('EXT:members/Configuration/TypoScript/constants.typoscript'))
);
ExtensionManagementUtility::addTypoScriptSetup(
    (string)file_get_contents(GeneralUtility::getFileAbsFileName('EXT:members/Configuration/TypoScript/setup.typoscript'))
);

ExtensionUtility::configurePlugin(
    'Members',
    'List',
    [MemberController::class => 'index'],
    [MemberController::class => 'index'],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);

ExtensionUtility::configurePlugin(
    'Members',
    'Detail',
    [MemberController::class => 'show'],
    [MemberController::class => 'show'],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);
