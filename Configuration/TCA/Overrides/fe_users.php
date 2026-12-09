<?php

use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

if (!defined('TYPO3')) {
    die('Access denied.');
}

call_user_func(function () {
    ExtensionManagementUtility::addTCAcolumns('fe_users', [
        'tx_members_highschool' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_highschool',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'tx_members_institut' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_institut',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'tx_members_denomination' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_denomination',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'tx_members_role' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_role',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'tx_members_linkedin' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_linkedin',
            'config' => [
                'type' => 'input',
                'size' => 30,
                'eval' => 'trim',
            ],
        ],
        'tx_members_gender' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_gender',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => '', 'value' => ''],
                    ['label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_gender.female', 'value' => 'female'],
                    ['label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_gender.male', 'value' => 'male'],
                    ['label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_gender.diverse', 'value' => 'diverse'],
                ],
            ],
        ],
        'tx_members_profile' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_profile',
            'config' => [
                'type' => 'link',
                'size' => 30,
            ],
        ],
        'tx_members_superpower' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_superpower',
            'config' => [
                'type' => 'text',
                'rows' => 3,
                'cols' => 40,
                'enableRichtext' => false,
            ],
        ],
        'tx_members_teaching_project' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_teaching_project',
            'config' => [
                'type' => 'text',
                'rows' => 5,
                'cols' => 40,
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
        'tx_members_teaching_project_link' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_teaching_project_link',
            'config' => [
                'type' => 'link',
                'size' => 30,
            ],
        ],
        'tx_members_austausch' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_austausch',
            'config' => [
                'type' => 'text',
                'rows' => 5,
                'cols' => 40,
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],

        // "Academy profile" fields - used by the "academy" layout (settings.layout), e.g. the
        // IAE fellows directory on the iaoed tenant. See Documentation/Architecture.md.
        'tx_members_status' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_status',
            'config' => [
                'type' => 'select',
                'renderType' => 'selectSingle',
                'items' => [
                    ['label' => '', 'value' => ''],
                    ['label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_status.fellow', 'value' => 'fellow'],
                    ['label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_status.lifetime', 'value' => 'lifetime'],
                    ['label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_status.deceased', 'value' => 'deceased'],
                ],
            ],
        ],
        'tx_members_bio' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_bio',
            'config' => [
                'type' => 'text',
                'rows' => 8,
                'cols' => 40,
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
        'tx_members_honors' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_honors',
            'config' => [
                'type' => 'text',
                'rows' => 8,
                'cols' => 40,
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
        'tx_members_education' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_education',
            'config' => [
                'type' => 'text',
                'rows' => 2,
                'cols' => 40,
                'enableRichtext' => false,
            ],
        ],
        'tx_members_publications' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_publications',
            'config' => [
                'type' => 'text',
                'rows' => 10,
                'cols' => 40,
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],
        'tx_members_contact' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_contact',
            'config' => [
                'type' => 'text',
                'rows' => 5,
                'cols' => 40,
                'enableRichtext' => true,
                'richtextConfiguration' => 'default',
            ],
        ],

        // Category taxonomies - kept as compact as possible: no tree header, no
        // auto-expand, small fixed height. The BE tree-picker root ("startingPoints")
        // is resolved per-site via core's "###SITE:path###" placeholder (TcaCategory /
        // AbstractItemProvider::parseStartingPointsFromSiteConfiguration()), which reads
        // $site->getConfiguration() for the site the record's pid belongs to - the same
        // site.yaml "settings.members.*Parent" values MemberController reads. See
        // Documentation/Architecture.md.
        'tx_members_degree_program' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_degree_program',
            'config' => [
                'type' => 'category',
                'relationship' => 'manyToMany',
                'treeConfig' => [
                    'startingPoints' => '###SITE:settings.members.degreeProgramParent###',
                    'appearance' => [
                        'showHeader' => false,
                        'expandAll' => false,
                    ],
                ],
                'size' => 5,
                'minitems' => 0,
            ],
        ],
        'tx_members_areas_of_teaching' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_areas_of_teaching',
            'config' => [
                'type' => 'category',
                'relationship' => 'manyToMany',
                'treeConfig' => [
                    'startingPoints' => '###SITE:settings.members.areasOfTeachingParent###',
                    'appearance' => [
                        'showHeader' => false,
                        'expandAll' => false,
                    ],
                ],
                'size' => 5,
                'minitems' => 0,
            ],
        ],
        'tx_members_expertise' => [
            'exclude' => true,
            'label' => 'LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tx_members_expertise',
            'config' => [
                'type' => 'category',
                'relationship' => 'manyToMany',
                'treeConfig' => [
                    'startingPoints' => '###SITE:settings.members.expertiseParent###',
                    'appearance' => [
                        'showHeader' => false,
                        'expandAll' => false,
                    ],
                ],
                'size' => 5,
                'minitems' => 0,
            ],
        ],
    ]);

    $GLOBALS['TCA']['fe_users']['palettes']['members_identity'] = [
        'showitem' => 'tx_members_highschool, tx_members_institut, --linebreak--, '
            . 'tx_members_denomination, tx_members_role, --linebreak--, '
            . 'tx_members_linkedin, tx_members_gender',
    ];
    $GLOBALS['TCA']['fe_users']['palettes']['members_teaching'] = [
        'showitem' => 'tx_members_profile, --linebreak--, '
            . 'tx_members_superpower, --linebreak--, '
            . 'tx_members_teaching_project, tx_members_teaching_project_link, --linebreak--, '
            . 'tx_members_austausch',
    ];

    ExtensionManagementUtility::addToAllTCAtypes(
        'fe_users',
        '--div--;LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tab.teaching,'
            . '--palette--;;members_identity,'
            . '--palette--;;members_teaching,'
            . '--div--;LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tab.academy,'
            . 'tx_members_status, tx_members_bio, tx_members_honors, tx_members_education, '
            . 'tx_members_publications, tx_members_contact,'
            . '--div--;LLL:EXT:members/Resources/Private/Language/locallang_db.xlf:fe_users.tab.categories,'
            . 'tx_members_degree_program, tx_members_areas_of_teaching, tx_members_expertise',
        '',
        'after:usergroup'
    );
});
