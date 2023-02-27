<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use ApiPlatform\Serializer\Filter\PropertyFilter;
use App\ApiPlatform\ArtistSearchFilter;
use App\Repository\ArtistRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use SweetSallyBe\Helpers\Entity\AbstractEntity;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ArtistRepository::class)]
#[ApiResource(
    description: "Our world renowned artists",
    operations: [
        new Get(),
        new GetCollection(),
    ],
    paginationClientItemsPerPage: true,
)]
#[ApiFilter(PropertyFilter::class)]
#[ApiFilter(ArtistSearchFilter::class)]
class Artist extends AbstractEntity
{
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 1, max: 255)]
    private string $firstName;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 1, max: 255)]
    private string $lastName;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(min: 0, max: 255)]
    private ?string $displayName = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $about = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(min: 0, max: 255)]
    private ?string $contactAddressStreet = null;

    #[ORM\Column(length: 20, nullable: true)]
    #[Assert\Length(min: 0, max: 20)]
    private ?string $contactAddressNumber = null;

    #[ORM\Column(length: 10, nullable: true)]
    #[Assert\Length(min: 0, max: 10)]
    private ?string $contactAddressZip = null;

    #[ORM\Column(length: 255, nullable: true)]
    #[Assert\Length(min: 0, max: 255)]
    private ?string $contactAddressCity = null;

    #[ORM\Column(length: 2)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 0, max: 2)]
    #[Assert\Country]
    private ?string $contactAddressCountry = null;

    #[ORM\Column(length: 30, nullable: true)]
    #[Assert\Length(min: 0, max: 30)]
    private ?string $contactPhoneHome = null;

    #[ORM\Column(length: 30, nullable: true)]
    #[Assert\Length(min: 0, max: 30)]
    private ?string $contactPhoneMobile = null;

    #[ORM\Column(length: 255)]
    #[Assert\NotBlank]
    #[Assert\Length(min: 0, max: 255)]
    #[Assert\Email(mode: 'strict')]
    private ?string $mail = null;

    #[ORM\OneToMany(mappedBy: 'artist', targetEntity: Work::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $works;

    #[ORM\OneToMany(mappedBy: 'artist', targetEntity: Photo::class, cascade: ['persist'], orphanRemoval: true)]
    private Collection $photos;

    public function __construct(?string $firstName = null, ?string $lastName = null)
    {
        parent::__construct();
        if ($firstName) {
            $this->firstName = $firstName;
        }
        if ($lastName) {
            $this->lastName = $lastName;
        }
        $this->works = new ArrayCollection();
        $this->photos = new ArrayCollection();
    }

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(string $firstName): self
    {
        $this->firstName = $firstName;

        return $this;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): self
    {
        $this->lastName = $lastName;

        return $this;
    }

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(?string $displayName): self
    {
        $this->displayName = $displayName;

        return $this;
    }

    public function getFullName(): ?string
    {
        return (($this->displayName) ? $this->displayName . ' - ' : '') . $this->lastName . ', ' . $this->firstName;
    }

    public function getAbout(): ?string
    {
        return $this->about;
    }

    public function setAbout(?string $about): self
    {
        $this->about = $about;

        return $this;
    }

    public function getContactAddressStreet(): ?string
    {
        return $this->contactAddressStreet;
    }

    public function setContactAddressStreet(?string $contactAddressStreet): self
    {
        $this->contactAddressStreet = $contactAddressStreet;

        return $this;
    }

    public function getContactAddressNumber(): ?string
    {
        return $this->contactAddressNumber;
    }

    public function setContactAddressNumber(?string $contactAddressNumber): self
    {
        $this->contactAddressNumber = $contactAddressNumber;

        return $this;
    }

    public function getContactAddressZip(): ?string
    {
        return $this->contactAddressZip;
    }

    public function setContactAddressZip(?string $contactAddressZip): self
    {
        $this->contactAddressZip = $contactAddressZip;

        return $this;
    }

    public function getContactAddressCity(): ?string
    {
        return $this->contactAddressCity;
    }

    public function setContactAddressCity(?string $contactAddressCity): self
    {
        $this->contactAddressCity = $contactAddressCity;

        return $this;
    }

    public function getContactAddressCountry(): ?string
    {
        return $this->contactAddressCountry;
    }

    public function setContactAddressCountry(string $contactAddressCountry): self
    {
        $this->contactAddressCountry = $contactAddressCountry;

        return $this;
    }

    public function getContactAddress(): ?string
    {
        return implode(
            ', ',
            [trim($this->getContactAddressStreet() . ' ' . $this->getContactAddressNumber()),
             trim($this->getContactAddressZip() . ' ' . $this->getContactAddressCity()),
             trim($this->getContactAddressCountry())]
        );
    }

    public function getContactPhoneHome(): ?string
    {
        return $this->contactPhoneHome;
    }

    public function setContactPhoneHome(?string $contactPhoneHome): Artist
    {
        $this->contactPhoneHome = $contactPhoneHome;
        return $this;
    }

    public function getContactPhoneMobile(): ?string
    {
        return $this->contactPhoneMobile;
    }

    public function setContactPhoneMobile(?string $contactPhoneMobile): Artist
    {
        $this->contactPhoneMobile = $contactPhoneMobile;
        return $this;
    }

    public function getMail(): ?string
    {
        return $this->mail;
    }

    public function setMail(?string $mail): void
    {
        $this->mail = $mail;
    }

    /**
     * @return Collection<int, Work>
     */
    public function getWorks(): Collection
    {
        return $this->works;
    }

    public function addWork(Work $work): self
    {
        if (!$this->works->contains($work)) {
            $this->works->add($work);
            $work->setArtist($this);
        }

        return $this;
    }

    public function removeWork(Work $work): self
    {
        if ($this->works->removeElement($work)) {
            // set the owning side to null (unless already changed)
            if ($work->getArtist() === $this) {
                $work->setArtist(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, Photo>
     */
    public function getPhotos(): Collection
    {
        return $this->photos;
    }

    public function addPhoto(Photo $photo): self
    {
        if (!$this->photos->contains($photo)) {
            $this->photos->add($photo);
            $photo->setArtist($this);
        }

        return $this;
    }

    public function removePhoto(Photo $photo): self
    {
        if ($this->photos->removeElement($photo)) {
            // set the owning side to null (unless already changed)
            if ($photo->getArtist() === $this) {
                $photo->setArtist(null);
            }
        }

        return $this;
    }
}
