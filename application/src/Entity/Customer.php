<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
#[ORM\Table(name: 'customer')]
class Customer
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $firstname = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $lastname = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $companyName = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $street = null;

    #[ORM\Column(type: 'string', length: 10, nullable: true)]
    private ?string $housenumber = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $plz = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $city = null;

    #[ORM\Column(type: 'boolean')]
    private bool $isActive = true;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $email = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $phone = null;

    #[ORM\Column(type: 'string', length: 7, nullable: true)]
    private ?string $primaryColor = null;

    #[ORM\Column(type: 'string', length: 7, nullable: true)]
    private ?string $secondaryColor = null;

    #[ORM\Column(type: 'string', length: 7, nullable: true)]
    private ?string $accentColor = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $logo = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $website = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $title = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $linkedin = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $xing = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $facebook = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $instagram = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $github = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $mobile = null;

    #[ORM\Column(type: 'string', length: 255, nullable: true)]
    private ?string $fax = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'customers')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?User $user = null;

    #[ORM\OneToMany(mappedBy: 'customer', targetEntity: Project::class, cascade: ['remove'])]
    private Collection $projects;

    #[ORM\OneToMany(mappedBy: 'customer', targetEntity: Invoice::class, cascade: ['remove'])]
    private Collection $invoices;

    #[ORM\Column]
    private ?bool $active = null;

    public function __construct()
    {
        $this->projects = new ArrayCollection();
        $this->invoices = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getFirstname(): ?string { return $this->firstname; }
    public function setFirstname(?string $v): self { $this->firstname = $v; return $this; }
    public function getLastname(): ?string { return $this->lastname; }
    public function setLastname(?string $v): self { $this->lastname = $v; return $this; }
    public function getCompanyName(): ?string { return $this->companyName; }
    public function setCompanyName(?string $v): self { $this->companyName = $v; return $this; }
    public function getStreet(): ?string { return $this->street; }
    public function setStreet(?string $v): self { $this->street = $v; return $this; }
    public function getHousenumber(): ?string { return $this->housenumber; }
    public function setHousenumber(?string $v): self { $this->housenumber = $v; return $this; }
    public function getPlz(): ?string { return $this->plz; }
    public function setPlz(?string $v): self { $this->plz = $v; return $this; }
    public function getCity(): ?string { return $this->city; }
    public function setCity(?string $v): self { $this->city = $v; return $this; }
    public function isActive(): bool { return $this->isActive; }
    public function setIsActive(bool $v): self { $this->isActive = $v; return $this; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $v): self { $this->email = $v; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(?string $v): self { $this->phone = $v; return $this; }
    public function getPrimaryColor(): ?string { return $this->primaryColor; }
    public function setPrimaryColor(?string $v): self { $this->primaryColor = $v; return $this; }
    public function getSecondaryColor(): ?string { return $this->secondaryColor; }
    public function setSecondaryColor(?string $v): self { $this->secondaryColor = $v; return $this; }
    public function getAccentColor(): ?string { return $this->accentColor; }
    public function setAccentColor(?string $v): self { $this->accentColor = $v; return $this; }
    public function getLogo(): ?string { return $this->logo; }
    public function setLogo(?string $v): self { $this->logo = $v; return $this; }
    public function getWebsite(): ?string { return $this->website; }
    public function setWebsite(?string $v): self { $this->website = $v; return $this; }
    public function getTitle(): ?string { return $this->title; }
    public function setTitle(?string $v): self { $this->title = $v; return $this; }
    public function getLinkedin(): ?string { return $this->linkedin; }
    public function setLinkedin(?string $v): self { $this->linkedin = $v; return $this; }
    public function getXing(): ?string { return $this->xing; }
    public function setXing(?string $v): self { $this->xing = $v; return $this; }
    public function getFacebook(): ?string { return $this->facebook; }
    public function setFacebook(?string $v): self { $this->facebook = $v; return $this; }
    public function getInstagram(): ?string { return $this->instagram; }
    public function setInstagram(?string $v): self { $this->instagram = $v; return $this; }
    public function getGithub(): ?string { return $this->github; }
    public function setGithub(?string $v): self { $this->github = $v; return $this; }
    public function getMobile(): ?string { return $this->mobile; }
    public function setMobile(?string $v): self { $this->mobile = $v; return $this; }
    public function getFax(): ?string { return $this->fax; }
    public function setFax(?string $v): self { $this->fax = $v; return $this; }

    public function getAddress(): ?string
    {
        $addressParts = [];
        if ($this->street) {
            $addressParts[] = $this->street . ($this->housenumber ? ' ' . $this->housenumber : '');
        }
        if ($this->plz || $this->city) {
            $addressParts[] = trim(($this->plz ?: '') . ' ' . ($this->city ?: ''));
        }
        return implode(', ', $addressParts) ?: null;
    }

    public function getUser(): ?User { return $this->user; }
    public function setUser(?User $u): self { $this->user = $u; return $this; }

    /** @return Collection<int, Project> */
    public function getProjects(): Collection { return $this->projects; }

    /** @return Collection<int, Invoice> */
    public function getInvoices(): Collection { return $this->invoices; }

    public function setActive(bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    public function getName()
    {
        return $this->firstname.' '.$this->lastname;
    }

    public function getLocation()
    {
        return $this->street.' '.$this->housenumber.', '.$this->plz.' '.$this->city;
    }
}
