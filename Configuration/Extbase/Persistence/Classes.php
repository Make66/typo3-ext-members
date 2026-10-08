<?php

declare(strict_types=1);

use Taketool\Members\Domain\Model\Member;

return [
    Member::class => [
        'tableName' => 'fe_users',
        'properties' => [
            'highschool' => ['fieldName' => 'tx_members_highschool'],
            'institut' => ['fieldName' => 'tx_members_institut'],
            'denomination' => ['fieldName' => 'tx_members_denomination'],
            'role' => ['fieldName' => 'tx_members_role'],
            'linkedin' => ['fieldName' => 'tx_members_linkedin'],
            'profile' => ['fieldName' => 'tx_members_profile'],
            'superpower' => ['fieldName' => 'tx_members_superpower'],
            'teachingProject' => ['fieldName' => 'tx_members_teaching_project'],
            'teachingProjectLink' => ['fieldName' => 'tx_members_teaching_project_link'],
            'austausch' => ['fieldName' => 'tx_members_austausch'],
            'gender' => ['fieldName' => 'tx_members_gender'],
            'degreeProgram' => ['fieldName' => 'tx_members_degree_program'],
            'areasOfTeaching' => ['fieldName' => 'tx_members_areas_of_teaching'],
            'expertise' => ['fieldName' => 'tx_members_expertise'],
            'status' => ['fieldName' => 'tx_members_status'],
            'bio' => ['fieldName' => 'tx_members_bio'],
            'honors' => ['fieldName' => 'tx_members_honors'],
            'education' => ['fieldName' => 'tx_members_education'],
            'publications' => ['fieldName' => 'tx_members_publications'],
            'contact' => ['fieldName' => 'tx_members_contact'],
        ],
    ],
];
