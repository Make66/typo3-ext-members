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
     * each other's listing. Fails closed (matches nothing) rather than open
     * when no storage PID is configured - the extension's TypoScript now
     * auto-loads instance-wide (see ext_localconf.php), so an unconfigured
     * site must render an empty list, not every tenant's members.
     *
     * @param int[] $storagePids
     */
    public function findAllInStorage(array $storagePids): QueryResultInterface
    {
        $storagePids = array_values(array_filter($storagePids, static fn(int $pid): bool => $pid > 0));
        $query = $this->createQuery();
        $query->matching($query->in('pid', $storagePids ?: [-1]));
        return $query->execute();
    }
}
