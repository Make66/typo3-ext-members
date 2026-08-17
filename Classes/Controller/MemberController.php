<?php

declare(strict_types=1);

namespace Taketool\Members\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Annotation\IgnoreValidation;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\Service\ImageService;
use Taketool\Members\Domain\Model\Member;
use Taketool\Members\Domain\Repository\MemberRepository;

class MemberController extends ActionController
{
    /** @var array<string, mixed> */
    private array $siteSettings = [];

    public function __construct(
        private readonly MemberRepository $memberRepository,
        private readonly ImageService $imageService,
    ) {
    }

    protected function initializeAction(): void
    {
        $site = $this->request->getAttribute('site');
        $this->siteSettings = $site?->getConfiguration()['settings']['members'] ?? [];
    }

    public function indexAction(): ResponseInterface
    {
        $storagePid = (int)($this->siteSettings['feUsersStoragePid'] ?? 0);
        $detailPid = (int)($this->settings['detailPid'] ?? 0) ?: (int)($this->siteSettings['detailPid'] ?? 0);
        $members = $this->memberRepository->findAllInStorage($storagePid);

        $uriBuilder = $this->uriBuilder->reset()->setTargetPageUid($detailPid);

        $memberData = [];
        $degreeProgramCats = [];
        $areasOfTeachingCats = [];
        $expertiseCats = [];

        foreach ($members as $member) {
            /** @var Member $member */
            $memberData[] = [
                'uid' => $member->getUid(),
                'firstName' => $member->getFirstName(),
                'lastName' => $member->getLastName(),
                'highschool' => $member->getHighschool(),
                'institut' => $member->getInstitut(),
                'denomination' => $member->getDenomination(),
                'role' => $member->getRole(),
                'linkedin' => $member->getLinkedin(),
                'profile' => $member->getProfile(),
                'superpower' => $member->getSuperpower(),
                'teachingProject' => $member->getTeachingProject(),
                'teachingProjectLink' => $member->getTeachingProjectLink(),
                'austausch' => $member->getAustausch(),
                'gender' => $member->getGender(),
                'imageUrl' => $this->imageUrl($member->getImage()),
                'degreeProgramIds' => $this->categoryIds($member->getDegreeProgram()),
                'areasOfTeachingIds' => $this->categoryIds($member->getAreasOfTeaching()),
                'expertiseIds' => $this->categoryIds($member->getExpertise()),
                'showUrl' => (string)$uriBuilder->uriFor('show', ['member' => $member], 'Member', 'members', 'Detail'),
            ];

            $this->collectCategories($member->getDegreeProgram(), $degreeProgramCats);
            $this->collectCategories($member->getAreasOfTeaching(), $areasOfTeachingCats);
            $this->collectCategories($member->getExpertise(), $expertiseCats);
        }

        $this->view->assignMultiple([
            'memberDataJson' => json_encode($memberData, JSON_THROW_ON_ERROR),
            'degreeProgramCategoriesJson' => json_encode($this->groupByParent($degreeProgramCats), JSON_THROW_ON_ERROR),
            'areasOfTeachingCategoriesJson' => json_encode($this->groupByParent($areasOfTeachingCats), JSON_THROW_ON_ERROR),
            'expertiseCategoriesJson' => json_encode($this->groupByParent($expertiseCats), JSON_THROW_ON_ERROR),
        ]);

        return $this->htmlResponse();
    }

    #[IgnoreValidation(['argumentName' => 'member'])]
    public function showAction(Member $member): ResponseInterface
    {
        $this->view->assign('member', $member);
        return $this->htmlResponse();
    }

    private function imageUrl(ObjectStorage $image): ?string
    {
        $image->rewind();
        if (!$image->valid()) {
            return null;
        }

        /** @var \TYPO3\CMS\Extbase\Domain\Model\FileReference $fileReference */
        $fileReference = $image->current();
        try {
            $processedImage = $this->imageService->applyProcessingInstructions(
                $fileReference->getOriginalResource(),
                ['width' => '240c', 'height' => '240c']
            );
            return $this->imageService->getImageUri($processedImage, true);
        } catch (\Throwable) {
            return null;
        }
    }

    /** @return int[] */
    private function categoryIds(ObjectStorage $categories): array
    {
        $ids = [];
        foreach ($categories as $category) {
            $ids[] = $category->getUid();
        }
        return $ids;
    }

    /**
     * Accumulates unique {uid, title, group} entries into $collected, keyed by
     * category uid, where "group" is the parent category's title. Used to build
     * the "grouped by parent title" JSON shape consumed by membersController.js
     * (same technique as EXT:coaches' catsTotal/userCategories()).
     *
     * @param array<int, array{uid: int, title: string, group: string}> $collected
     */
    private function collectCategories(ObjectStorage $categories, array &$collected): void
    {
        foreach ($categories as $category) {
            $uid = $category->getUid();
            if (isset($collected[$uid])) {
                continue;
            }
            $parent = $category->getParent();
            $collected[$uid] = [
                'uid' => $uid,
                'title' => $category->getTitle(),
                'group' => $parent ? $parent->getTitle() : '',
            ];
        }
    }

    /**
     * @param array<int, array{uid: int, title: string, group: string}> $collected
     * @return array<string, array<int, array{uid: int, title: string}>>
     */
    private function groupByParent(array $collected): array
    {
        $grouped = [];
        foreach ($collected as $entry) {
            $grouped[$entry['group']][] = ['uid' => $entry['uid'], 'title' => $entry['title']];
        }
        return $grouped;
    }
}
