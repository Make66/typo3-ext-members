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
        'members-plugin-list',
        'members',
        'LLL:EXT:members/Resources/Private/Language/locallang.xlf:plugin.list.description'
    );
    ExtensionManagementUtility::addToAllTCAtypes(
        'tt_content',
        '--div--;Configuration,pi_flexform,pages,recursive',
        $listPluginSignature,
        'after:subheader'
    );
    // CType-based plugins have an empty list_type, so the ds_pointerField
    // ("list_type,CType") lookup key is "*,<CType>" - NOT "<CType>,list"
    // (that default $CTypeToMatch='list' is only for old-style list_type
    // plugins). Matches the pattern every other CType plugin in this vendor
    // tree uses (e.g. "*,news_pi1", "*,gridelements_pi1").
    ExtensionManagementUtility::addPiFlexFormValue(
        '*',
        'FILE:EXT:members/Configuration/FlexForm/MemberList.xml',
        $listPluginSignature
    );
    $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes'][$listPluginSignature] = 'members-plugin-list';

    $detailPluginSignature = ExtensionUtility::registerPlugin(
        'Members',
        'Detail',
        'LLL:EXT:members/Resources/Private/Language/locallang.xlf:plugin.detail.title',
        'members-plugin-detail',
        'members',
        'LLL:EXT:members/Resources/Private/Language/locallang.xlf:plugin.detail.description'
    );
    ExtensionManagementUtility::addToAllTCAtypes(
        'tt_content',
        '--div--;Configuration,pi_flexform',
        $detailPluginSignature,
        'after:subheader'
    );
    ExtensionManagementUtility::addPiFlexFormValue(
        '*',
        'FILE:EXT:members/Configuration/FlexForm/MemberDetail.xml',
        $detailPluginSignature
    );
    $GLOBALS['TCA']['tt_content']['ctrl']['typeicon_classes'][$detailPluginSignature] = 'members-plugin-detail';
});
