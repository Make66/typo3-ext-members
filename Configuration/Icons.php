<?php

use TYPO3\CMS\Core\Imaging\IconProvider\SvgIconProvider;

return [
    'members-extension' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:members/Resources/Public/Icons/Extension.svg',
    ],
    'members-plugin-list' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:members/Resources/Public/Icons/PluginList.svg',
    ],
    'members-plugin-detail' => [
        'provider' => SvgIconProvider::class,
        'source' => 'EXT:members/Resources/Public/Icons/PluginDetail.svg',
    ],
];
