<?php

declare(strict_types=1);

namespace Taketool\Members\Domain\Model;

use TYPO3\CMS\Extbase\Domain\Model\Category;
use TYPO3\CMS\Extbase\Domain\Model\FileReference;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;
use TYPO3\CMS\Extbase\Persistence\ObjectStorage;

/**
 * Represents an fe_users record shown in the Members (Hochschullehre) directory.
 *
 * Extends AbstractEntity directly, not Extbase's own FrontendUser model - that
 * class was removed in TYPO3 v12 (see Documentation/Architecture.md). Only the
 * fe_users properties this extension actually reads/writes are declared here.
 */
class Member extends AbstractEntity
{
    protected string $username = '';

    /** Academic title (fe_users.title), e.g. "Prof. Dr." */
    protected string $title = '';

    protected string $firstName = '';

    protected string $lastName = '';

    protected string $email = '';

    protected string $highschool = '';

    protected string $institut = '';

    protected string $denomination = '';

    protected string $role = '';

    protected string $linkedin = '';

    protected string $profile = '';

    protected string $superpower = '';

    protected string $teachingProject = '';

    protected string $teachingProjectLink = '';

    protected string $austausch = '';

    protected string $gender = '';

    protected string $status = '';

    protected string $bio = '';

    protected string $honors = '';

    protected string $education = '';

    protected string $publications = '';

    protected string $contact = '';

    /** @var ObjectStorage<FileReference> */
    protected ObjectStorage $image;

    /** @var ObjectStorage<Category> */
    protected ObjectStorage $degreeProgram;

    /** @var ObjectStorage<Category> */
    protected ObjectStorage $areasOfTeaching;

    /** @var ObjectStorage<Category> */
    protected ObjectStorage $expertise;

    public function __construct()
    {
        $this->initializeObject();
    }

    /**
     * Extbase does NOT call the constructor when reconstituting an existing
     * fe_users record from the database (DataMapper::createEmptyObject()
     * deliberately skips it) - it calls initializeObject() instead, if present.
     * The ObjectStorage properties must be initialized here, not only in
     * __construct(), or every getter on a loaded Member throws "must not be
     * accessed before initialization" (same reason EXT:coaches' User model
     * does this in initializeObject() rather than __construct()).
     */
    public function initializeObject(): void
    {
        $this->image ??= new ObjectStorage();
        $this->degreeProgram ??= new ObjectStorage();
        $this->areasOfTeaching ??= new ObjectStorage();
        $this->expertise ??= new ObjectStorage();
    }

    public function getUsername(): string
    {
        return $this->username;
    }

    public function setUsername(string $username): void
    {
        $this->username = $username;
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getHighschool(): string
    {
        return $this->highschool;
    }

    public function setHighschool(string $highschool): void
    {
        $this->highschool = $highschool;
    }

    public function getInstitut(): string
    {
        return $this->institut;
    }

    public function setInstitut(string $institut): void
    {
        $this->institut = $institut;
    }

    public function getDenomination(): string
    {
        return $this->denomination;
    }

    public function setDenomination(string $denomination): void
    {
        $this->denomination = $denomination;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getLinkedin(): string
    {
        return $this->linkedin;
    }

    public function setLinkedin(string $linkedin): void
    {
        $this->linkedin = $linkedin;
    }

    public function getProfile(): string
    {
        return $this->profile;
    }

    public function setProfile(string $profile): void
    {
        $this->profile = $profile;
    }

    public function getSuperpower(): string
    {
        return $this->superpower;
    }

    public function setSuperpower(string $superpower): void
    {
        $this->superpower = $superpower;
    }

    public function getTeachingProject(): string
    {
        return $this->teachingProject;
    }

    public function setTeachingProject(string $teachingProject): void
    {
        $this->teachingProject = $teachingProject;
    }

    public function getTeachingProjectLink(): string
    {
        return $this->teachingProjectLink;
    }

    public function setTeachingProjectLink(string $teachingProjectLink): void
    {
        $this->teachingProjectLink = $teachingProjectLink;
    }

    public function getAustausch(): string
    {
        return $this->austausch;
    }

    public function setAustausch(string $austausch): void
    {
        $this->austausch = $austausch;
    }

    public function getGender(): string
    {
        return $this->gender;
    }

    public function setGender(string $gender): void
    {
        $this->gender = $gender;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function getBio(): string
    {
        return $this->bio;
    }

    public function setBio(string $bio): void
    {
        $this->bio = $bio;
    }

    public function getHonors(): string
    {
        return $this->honors;
    }

    public function setHonors(string $honors): void
    {
        $this->honors = $honors;
    }

    public function getEducation(): string
    {
        return $this->education;
    }

    public function setEducation(string $education): void
    {
        $this->education = $education;
    }

    public function getPublications(): string
    {
        return $this->publications;
    }

    public function setPublications(string $publications): void
    {
        $this->publications = $publications;
    }

    public function getContact(): string
    {
        return $this->contact;
    }

    public function setContact(string $contact): void
    {
        $this->contact = $contact;
    }

    /** @return ObjectStorage<FileReference> */
    public function getImage(): ObjectStorage
    {
        return $this->image;
    }

    /** @param ObjectStorage<FileReference> $image */
    public function setImage(ObjectStorage $image): void
    {
        $this->image = $image;
    }

    /** @return ObjectStorage<Category> */
    public function getDegreeProgram(): ObjectStorage
    {
        return $this->degreeProgram;
    }

    /** @param ObjectStorage<Category> $degreeProgram */
    public function setDegreeProgram(ObjectStorage $degreeProgram): void
    {
        $this->degreeProgram = $degreeProgram;
    }

    /** @return ObjectStorage<Category> */
    public function getAreasOfTeaching(): ObjectStorage
    {
        return $this->areasOfTeaching;
    }

    /** @param ObjectStorage<Category> $areasOfTeaching */
    public function setAreasOfTeaching(ObjectStorage $areasOfTeaching): void
    {
        $this->areasOfTeaching = $areasOfTeaching;
    }

    /** @return ObjectStorage<Category> */
    public function getExpertise(): ObjectStorage
    {
        return $this->expertise;
    }

    /** @param ObjectStorage<Category> $expertise */
    public function setExpertise(ObjectStorage $expertise): void
    {
        $this->expertise = $expertise;
    }
}
