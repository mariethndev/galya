<?php

namespace App\Entity;

use App\Repository\DemandeAdoptionRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: DemandeAdoptionRepository::class)]
#[ORM\HasLifecycleCallbacks]
class DemandeAdoption
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $prenom = null;

    #[ORM\Column(length: 180)]
    private ?string $email = null;

    #[ORM\Column(length: 20)]
    private ?string $telephone = null;

    #[ORM\Column(length: 100)]
    private ?string $ville = null;

    #[ORM\Column(length: 10)]
    private ?string $codePostal = null;

    #[ORM\Column(length: 50)]
    private ?string $logement = null;

    #[ORM\Column]
    private ?bool $jardin = null;

    #[ORM\Column(nullable: true)]
    private ?bool $jardinCloture = null;

    #[ORM\Column]
    private ?bool $enfants = null;

    #[ORM\Column]
    private ?bool $autresAnimaux = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $precisionAnimaux = null;

    #[ORM\Column(length: 100)]
    private ?string $tempsAbsence = null;

    #[ORM\Column]
    private ?bool $experienceChien = null;

    #[ORM\Column(type: Types::TEXT)]
    private ?string $motivation = null;

    #[ORM\Column(length: 50)]
    private ?string $statut = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'demandesAdoption')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Chien $chien = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->statut = 'EN_ATTENTE';
    }

    #[ORM\PreUpdate]
    public function onPreUpdate(): void
    {
        $this->updatedAt = new \DateTimeImmutable();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(string $nom): static
    {
        $this->nom = $nom;

        return $this;
    }

    public function getPrenom(): ?string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): static
    {
        $this->prenom = $prenom;

        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getTelephone(): ?string
    {
        return $this->telephone;
    }

    public function setTelephone(string $telephone): static
    {
        $this->telephone = $telephone;

        return $this;
    }

    public function getVille(): ?string
    {
        return $this->ville;
    }

    public function setVille(string $ville): static
    {
        $this->ville = $ville;

        return $this;
    }

    public function getCodePostal(): ?string
    {
        return $this->codePostal;
    }

    public function setCodePostal(string $codePostal): static
    {
        $this->codePostal = $codePostal;

        return $this;
    }

    public function getLogement(): ?string
    {
        return $this->logement;
    }

    public function setLogement(string $logement): static
    {
        $this->logement = $logement;

        return $this;
    }

    public function isJardin(): ?bool
    {
        return $this->jardin;
    }

    public function setJardin(bool $jardin): static
    {
        $this->jardin = $jardin;

        return $this;
    }

    public function isJardinCloture(): ?bool
    {
        return $this->jardinCloture;
    }

    public function setJardinCloture(?bool $jardinCloture): static
    {
        $this->jardinCloture = $jardinCloture;

        return $this;
    }

    public function isEnfants(): ?bool
    {
        return $this->enfants;
    }

    public function setEnfants(bool $enfants): static
    {
        $this->enfants = $enfants;

        return $this;
    }

    public function isAutresAnimaux(): ?bool
    {
        return $this->autresAnimaux;
    }

    public function setAutresAnimaux(bool $autresAnimaux): static
    {
        $this->autresAnimaux = $autresAnimaux;

        return $this;
    }

    public function getPrecisionAnimaux(): ?string
    {
        return $this->precisionAnimaux;
    }

    public function setPrecisionAnimaux(?string $precisionAnimaux): static
    {
        $this->precisionAnimaux = $precisionAnimaux;

        return $this;
    }

    public function getTempsAbsence(): ?string
    {
        return $this->tempsAbsence;
    }

    public function setTempsAbsence(string $tempsAbsence): static
    {
        $this->tempsAbsence = $tempsAbsence;

        return $this;
    }

    public function isExperienceChien(): ?bool
    {
        return $this->experienceChien;
    }

    public function setExperienceChien(bool $experienceChien): static
    {
        $this->experienceChien = $experienceChien;

        return $this;
    }

    public function getMotivation(): ?string
    {
        return $this->motivation;
    }

    public function setMotivation(string $motivation): static
    {
        $this->motivation = $motivation;

        return $this;
    }

    public function getStatut(): ?string
    {
        return $this->statut;
    }

    public function setStatut(string $statut): static
    {
        $this->statut = $statut;

        return $this;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getChien(): ?Chien
    {
        return $this->chien;
    }

    public function setChien(?Chien $chien): static
    {
        $this->chien = $chien;

        return $this;
    }
}
