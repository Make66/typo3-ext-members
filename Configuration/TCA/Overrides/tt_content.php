<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;

if (!defined('TYPO3')) {
    die('Access denied.');
}

call_user_func(function () {
    ExtensionManagementUtility::addTcaSelectItemGroup('tt_content', 'CType', 'members', 'Members', 'before:default');

    $listPluginSignature = ExtensionUtility::registerPlugin(
        'Members',
        'List',
        'LLL:EXT:members/Resources/Private/Language/locallang.xlf:plugin.list.title',
        null,
        'members',
        'LLL:EXT:members/Resources/Private/Language/locallang.xlf:plugin.list.description'
    );
    ExtensionManagementUtility::addToAllTCAtypes(
        'tt_content',
        '--div--;Configuration,pi_flexform',
        $listPluginSignature,
        'after:subheader'
    );
    ExtensionManagementUtility::addPiFlexFormValue(
        $listPluginSignature,
        'FILE:EXT:members/Configuration/FlexForm/MemberList.xml'
    );

    ExtensionUtility::registerPlugin(
        'Members',
        'Detail',
        'LLL:EXT:members/Resources/Private/Language/locallang.xlf:plugin.detail.title',
        null,
        'members',
        'LLL:EXT:members/Resources/Private/Language/locallang.xlf:plugin.detail.description'
    );
});
