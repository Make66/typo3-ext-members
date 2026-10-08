<?php

declare(strict_types=1);

namespace Taketool\Members\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Domain\Repository\PageRepository;
use TYPO3\CMS\Core\Utility\GeneralUtility;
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
        private readonly PageRepository $pageRepository,
    ) {
    }

    protected function initializeAction(): void
    {
        $site = $this->request->getAttribute('site');
        $this->siteSettings = $site?->getConfiguration()['settings']['members'] ?? [];
    }

    /**
     * Extbase plugin settings (TypoScript constants, TYPO3 v12 fallback - see
     * Configuration/TypoScript/setup.typoscript) take precedence over the Site Set's
     * settings (TYPO3 v13, see Configuration/Sets/Members/).
     */
    private function setting(string $key): int
    {
        return (int)($this->settings[$key] ?? 0) ?: (int)($this->siteSettings[$key] ?? 0);
    }

    public function indexAction(): ResponseInterface
    {
        $detailPid = $this->setting('detailPid');
        $members = $this->memberRepository->findAllInStorage($this->storagePids());

        $uriBuilder = $this->uriBuilder->reset()->setTargetPageUid($detailPid);

        $degreeProgramParent = $this->setting('degreeProgramParent');
        $areasOfTeachingParent = $this->setting('areasOfTeachingParent');
        $expertiseParent = $this->setting('expertiseParent');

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
                'status' => $member->getStatus(),
                'imageUrl' => $this->imageUrl($member->getImage()),
                'degreeProgramIds' => $this->categoryIds($member->getDegreeProgram()),
                'areasOfTeachingIds' => $this->categoryIds($member->getAreasOfTeaching()),
                'expertiseIds' => $this->categoryIds($member->getExpertise()),
                'showUrl' => (string)$uriBuilder->uriFor('show', ['member' => $member], 'Member', 'members', 'Detail'),
            ];

            $this->collectCategories($member->getDegreeProgram(), $degreeProgramCats, $degreeProgramParent);
            $this->collectCategories($member->getAreasOfTeaching(), $areasOfTeachingCats, $areasOfTeachingParent);
            $this->collectCategories($member->getExpertise(), $expertiseCats, $expertiseParent);
        }

        $this->view->assignMultiple([
            'memberDataJson' => $this->dataIslandJson($memberData),
            'degreeProgramCategoriesJson' => $this->dataIslandJson($this->groupByParent($degreeProgramCats)),
            'areasOfTeachingCategoriesJson' => $this->dataIslandJson($this->groupByParent($areasOfTeachingCats)),
            'expertiseCategoriesJson' => $this->dataIslandJson($this->groupByParent($expertiseCats)),
        ]);

        return $this->htmlResponse();
    }

    #[IgnoreValidation(['argumentName' => 'member'])]
    public function showAction(Member $member): ResponseInterface
    {
        $this->view->assign('member', $member);
        return $this->htmlResponse();
    }

    /**
     * The content element's "Record Storage Page" (tt_content.pages, + "recursive") takes
     * precedence; without one, fall back to the members.feUsersStoragePid setting.
     *
     * @return int[]
     */
    private function storagePids(): array
    {
        $data = $this->request->getAttribute('currentContentObject')?->data ?? [];
        $pids = GeneralUtility::intExplode(',', (string)($data['pages'] ?? ''), true);
        if ($pids === []) {
            return [$this->setting('feUsersStoragePid')];
        }
        $depth = (int)($data['recursive'] ?? 0);
        return $depth > 0 ? $this->pageRepository->getPageIdsRecursive($pids, $depth) : $pids;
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
     * $taxonomyParentUid is the site's configured taxonomy root (e.g.
     * members.degreeProgramParent) - excluded even if a member has it directly
     * assigned, since it represents the taxonomy itself, not a filterable value.
     *
     * @param array<int, array{uid: int, title: string, group: string}> $collected
     */
    private function collectCategories(ObjectStorage $categories, array &$collected, int $taxonomyParentUid): void
    {
        foreach ($categories as $category) {
            $uid = $category->getUid();
            if ($uid === $taxonomyParentUid || isset($collected[$uid])) {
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

    /**
     * JSON_UNESCAPED_SLASHES on purpose: this site's page rendering strips the "/" out of any
     * "/>" it finds anywhere in the final HTML (a self-closing-tag cleanup that isn't aware of
     * <script> boundaries), which turns json_encode()'s default "\/>"  escape into the illegal
     * JSON escape "\>" - breaking JSON.parse() for any richtext field containing a self-closing
     * tag like "<br/>". Leaving slashes unescaped means that same stripping only degrades
     * "<br/>" to "<br>" in the decoded value - harmless - instead of corrupting the JSON.
     * The "</script" replacement below is what would normally be prevented by escaping slashes:
     * without it, richtext content containing a literal "</script" would prematurely close the
     * surrounding data-island <script> tag.
     */
    private function dataIslandJson(array $data): string
    {
        $json = json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        return str_ireplace('</script', '<\/script', $json);
    }
}
