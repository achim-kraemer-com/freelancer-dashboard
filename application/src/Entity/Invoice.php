<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;

#[ORM\Entity]
#[ORM\Table(name: 'invoice')]
class Invoice
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Customer::class, inversedBy: 'invoices')]
    #[ORM\JoinColumn(nullable: false, onDelete: 'CASCADE')]
    private ?Customer $customer = null;

    #[ORM\Column(type: 'date', nullable: true)]
    private ?\DateTimeInterface $invoiceDate = null;

    #[ORM\Column(type: 'decimal', precision: 10, scale: 2)]
    private string $totalAmount = '0.00';

    #[ORM\Column(type: 'string', length: 20, nullable: true)]
    private ?string $status = null;

    #[ORM\Column(type: 'string', length: 50, nullable: true)]
    private ?string $name = null;

    #[ORM\ManyToMany(targetEntity: TimeEntry::class, inversedBy: 'invoices')]
    #[ORM\JoinTable(name: 'invoice_time_entry')]
    private Collection $timeEntries;

    public function __construct()
    {
        $this->timeEntries = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }
    public function getCustomer(): ?Customer { return $this->customer; }
    public function setCustomer(?Customer $c): self { $this->customer = $c; return $this; }
    public function getInvoiceDate(): ?\DateTimeInterface { return $this->invoiceDate; }
    public function setInvoiceDate(?\DateTimeInterface $d): self { $this->invoiceDate = $d; return $this; }
    public function getTotalAmount(): string { return $this->totalAmount; }
    public function setTotalAmount(string $a): self { $this->totalAmount = $a; return $this; }
    public function getStatus(): ?string { return $this->status; }
    public function setStatus(?string $s): self { $this->status = $s; return $this; }
    public function getName(): ?string { return $this->name; }
    public function setName(?string $n): self { $this->name = $n; return $this; }

    /** @return Collection<int, TimeEntry> */
    public function getTimeEntries(): Collection { return $this->timeEntries; }
    public function addTimeEntry(TimeEntry $t): self { if (!$this->timeEntries->contains($t)) { $this->timeEntries->add($t); } return $this; }
    public function removeTimeEntry(TimeEntry $t): self { $this->timeEntries->removeElement($t); return $this; }
}
