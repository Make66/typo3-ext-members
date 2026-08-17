<?php

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use Taketool\Members\Controller\MemberController;

if (!defined('TYPO3')) {
    die('Access denied.');
}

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
