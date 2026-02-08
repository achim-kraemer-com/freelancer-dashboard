<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'time_entry')]
class TimeEntry
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Project::class, inversedBy: 'timeEntries')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Project $project = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $date = null;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2)]
    private string $hours = '0.00';

    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $description = null;

    #[ORM\Column(type: 'boolean')]
    private bool $invoiced = false;

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $status = null;

    #[ORM\Column(type: 'decimal', precision: 5, scale: 2)]
    private string $price = '0.00';

    #[ORM\ManyToMany(targetEntity: Invoice::class, mappedBy: 'timeEntries')]
    private $invoices;

    public function __construct()
    {
        $this->invoices = new \Doctrine\Common\Collections\ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getProject(): ?Project { return $this->project; }
    public function setProject(?Project $p): self { $this->project = $p; return $this; }
    public function getDate(): ?\DateTimeInterface { return $this->date; }
    public function setDate(?\DateTimeInterface $d): self { $this->date = $d; return $this; }
    public function getHours(): string { return $this->hours; }
    public function setHours(string $h): self { $this->hours = $h; return $this; }
    public function getDescription(): ?string { return $this->description; }
    public function setDescription(?string $d): self { $this->description = $d; return $this; }
    public function isInvoiced(): bool { return $this->invoiced; }
    public function setInvoiced(bool $b): self { $this->invoiced = $b; return $this; }
    public function getStatus(): ?string { return $this->status; }
    public function setStatus(?string $s): self { $this->status = $s; return $this; }
    public function getPrice(): string { return $this->price; }
    public function setPrice(string $p): self { $this->price = $p; return $this; }
}
