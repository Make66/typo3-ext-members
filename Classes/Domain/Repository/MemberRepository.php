<?php

declare(strict_types=1);

namespace Taketool\Members\Domain\Repository;

use TYPO3\CMS\Extbase\Persistence\QueryResultInterface;
use TYPO3\CMS\Extbase\Persistence\Repository;

class MemberRepository extends Repository
{
    public function initializeObject(): void
    {
        // fe_users usually lives outside the site's own page tree (in a shared
        // sysfolder), so the default storage-page restriction doesn't apply here.
        // findAllInStorage() below applies the real, explicit PID constraint instead.
        $querySettings = $this->createQuery()->getQuerySettings();
        $querySettings->setRespectStoragePage(false);
        $this->setDefaultQuerySettings($querySettings);
    }

    /**
     * Every tenant site shares one fe_users table on this multi-tenant instance.
     * Never call findAll() directly - always scope to the current site's
     * members.feUsersStoragePid, or every tenant's members would leak into
     * each other's listing.
     */
    public function findAllInStorage(int $storagePid): QueryResultInterface
    {
        $query = $this->createQuery();
        if ($storagePid > 0) {
            $query->matching($query->equals('pid', $storagePid));
        }
        return $query->execute();
    }
}
