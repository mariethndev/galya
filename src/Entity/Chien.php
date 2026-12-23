<?php

namespace App\Entity;

use App\Repository\ChienRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

#[ORM\Entity(repositoryClass: ChienRepository::class)]
class Chien
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    // Identité de l'animal

    #[ORM\Column(length: 100)]
    private ?string $nom = null;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $race = null;

    // Le sexe de l'animal peut être inconnu lors de son arrivée
    // au refuge. Cette information est donc facultative.

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $sexe = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateNaissance = null;

    #[ORM\Column(nullable: true)]
    private ?float $poids = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $image = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $description = null;

    #[ORM\Column]
    private bool $disponible = false;

    #[ORM\Column(length: 100, nullable: true)]
    private ?string $couleur = null;
    
    #[ORM\Column(nullable: true)]
    private ?bool $vaccinsAJour = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $taille = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $numeroIdentification = null;

    // Santé de l'animal

    #[ORM\Column(nullable: true)]
    private ?bool $sterilise = null;

    #[ORM\Column(nullable: true)]
    private ?bool $identifie = null;

    #[ORM\Column(nullable: true)]
    private ?bool $handicape = null;

    #[ORM\Column(nullable: true)]
    private ?bool $traitementEnCours = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $informationsMedicales = null;

    // Caractère et comporement

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $caractere = null;

    #[ORM\Column(nullable: true)]
    private ?bool $compatibleChiens = null;

    #[ORM\Column(nullable: true)]
    private ?bool $compatibleChats = null;

    #[ORM\Column(nullable: true)]
    private ?bool $compatibleEnfants = null;

    #[ORM\Column(nullable: true)]
    private ?bool $propre = null;

    #[ORM\Column(nullable: true)]
    private ?bool $supporteSolitude = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $niveauEnergie = null;

    // Conditions d'adoption

    #[ORM\Column(nullable: true)]
    private ?bool $jardinRequis = null;

    #[ORM\Column(nullable: true)]
    private ?bool $compatibleAppartement = null;

    #[ORM\Column(nullable: true)]
    private ?int $fraisAdoption = null;

    // Suivi administratif

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateArrivee = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $dateAdoption = null;
   
    // Mise en avant des animaux à adopter en priorité
    #[ORM\Column]
    private bool $adoptionUrgente = false;

    // Publication de la fiche sur le site
    #[ORM\Column]
    private bool $publie = false;

    // Date de création de la fiche
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    // Date de dernière modification
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    private ?\DateTimeImmutable $updatedAt = null;

    /**
     * @var Collection<int, DemandeAdoption>
     */
    #[ORM\OneToMany(targetEntity: DemandeAdoption::class, mappedBy: 'chien')]
    private Collection $demandesAdoption;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->demandesAdoption = new ArrayCollection();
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

    public function getRace(): ?string
    {
        return $this->race;
    }

    public function setRace(?string $race): static
    {
        $this->race = $race;

        return $this;
    }

    // sexe
    public function getSexe(): ?string
    {
        return $this->sexe;
    }

    public function setSexe(?string $sexe): static
    {
        $this->sexe = $sexe;

        return $this;
    }

    // date de naissance

    public function getDateNaissance(): ?\DateTimeImmutable
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(?\DateTimeImmutable $dateNaissance): static
    {
        $this->dateNaissance = $dateNaissance;

        return $this;
    }

    // Poids
    public function getPoids(): ?float
    {
        return $this->poids;
    }

    public function setPoids(?float $poids): static
    {
        $this->poids = $poids;

        return $this;
    }

    // image
    public function getImage(): ?string 
    {
        return $this->image;
    }

    public function setImage(?string $image): static {
        $this->image = $image; 
        return $this;
    }

        // Description

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(?string $description): static
    {
        $this->description = $description;

        return $this;
    }

    // Disponibilité

    public function isDisponible(): bool
    {
        return $this->disponible;
    }

    public function setDisponible(bool $disponible): static
    {
        $this->disponible = $disponible;

        return $this;
    }

    // Couleur

    public function getCouleur(): ?string
    {
        return $this->couleur;
    }

    public function setCouleur(?string $couleur): static
    {
        $this->couleur = $couleur;

        return $this;
    }

    // Vaccins à jour

    public function isVaccinsAJour(): ?bool
    {
        return $this->vaccinsAJour;
    }

    public function setVaccinsAJour(?bool $vaccinsAJour): static
    {
        $this->vaccinsAJour = $vaccinsAJour;

        return $this;
    }

    // Taille

    public function getTaille(): ?string
    {
        return $this->taille;
    }

    public function setTaille(?string $taille): static
    {
        $this->taille = $taille;

        return $this;
    }

    // Numéro d'identification

    public function getNumeroIdentification(): ?string
    {
        return $this->numeroIdentification;
    }

    public function setNumeroIdentification(?string $numeroIdentification): static
    {
        $this->numeroIdentification = $numeroIdentification;

        return $this;
    }

    // Stérilisation

    public function isSterilise(): ?bool
    {
        return $this->sterilise;
    }

    public function setSterilise(?bool $sterilise): static
    {
        $this->sterilise = $sterilise;

        return $this;
    }

    // Identification

    public function isIdentifie(): ?bool
    {
        return $this->identifie;
    }

    public function setIdentifie(?bool $identifie): static
    {
        $this->identifie = $identifie;

        return $this;
    }

    // Handicap

    public function isHandicape(): ?bool
    {
        return $this->handicape;
    }

    public function setHandicape(?bool $handicape): static
    {
        $this->handicape = $handicape;

        return $this;
    }

    // Traitement en cours

    public function isTraitementEnCours(): ?bool
    {
        return $this->traitementEnCours;
    }

    public function setTraitementEnCours(?bool $traitementEnCours): static
    {
        $this->traitementEnCours = $traitementEnCours;

        return $this;
    }

    // Informations médicales

    public function getInformationsMedicales(): ?string
    {
        return $this->informationsMedicales;
    }

    public function setInformationsMedicales(?string $informationsMedicales): static
    {
        $this->informationsMedicales = $informationsMedicales;

        return $this;
    }

    // Caractère

    public function getCaractere(): ?string
    {
        return $this->caractere;
    }

    public function setCaractere(?string $caractere): static
    {
        $this->caractere = $caractere;

        return $this;
    }

    // Compatibilité avec les chiens

    public function isCompatibleChiens(): ?bool
    {
        return $this->compatibleChiens;
    }

    public function setCompatibleChiens(?bool $compatibleChiens): static
    {
        $this->compatibleChiens = $compatibleChiens;

        return $this;
    }

    // Compatibilité avec les chats

    public function isCompatibleChats(): ?bool
    {
        return $this->compatibleChats;
    }

    public function setCompatibleChats(?bool $compatibleChats): static
    {
        $this->compatibleChats = $compatibleChats;

        return $this;
    }

    // Compatibilité avec les enfants

    public function isCompatibleEnfants(): ?bool
    {
        return $this->compatibleEnfants;
    }

    public function setCompatibleEnfants(?bool $compatibleEnfants): static
    {
        $this->compatibleEnfants = $compatibleEnfants;

        return $this;
    }

    // Propreté

    public function isPropre(): ?bool
    {
        return $this->propre;
    }

    public function setPropre(?bool $propre): static
    {
        $this->propre = $propre;

        return $this;
    }

    // Solitude

    public function isSupporteSolitude(): ?bool
    {
        return $this->supporteSolitude;
    }

    public function setSupporteSolitude(?bool $supporteSolitude): static
    {
        $this->supporteSolitude = $supporteSolitude;

        return $this;
    }

    // Niveau d'énergie

    public function getNiveauEnergie(): ?string
    {
        return $this->niveauEnergie;
    }

    public function setNiveauEnergie(?string $niveauEnergie): static
    {
        $this->niveauEnergie = $niveauEnergie;

        return $this;
    }

    // Jardin requis

    public function isJardinRequis(): ?bool
    {
        return $this->jardinRequis;
    }

    public function setJardinRequis(?bool $jardinRequis): static
    {
        $this->jardinRequis = $jardinRequis;

        return $this;
    }

    // Compatibilité avec un appartement

    public function isCompatibleAppartement(): ?bool
    {
        return $this->compatibleAppartement;
    }

    public function setCompatibleAppartement(?bool $compatibleAppartement): static
    {
        $this->compatibleAppartement = $compatibleAppartement;

        return $this;
    }

    // Frais d'adoption

    public function getFraisAdoption(): ?int
    {
        return $this->fraisAdoption;
    }

    public function setFraisAdoption(?int $fraisAdoption): static
    {
        $this->fraisAdoption = $fraisAdoption;

        return $this;
    }

    // Date d'arrivée

    public function getDateArrivee(): ?\DateTimeImmutable
    {
        return $this->dateArrivee;
    }

    public function setDateArrivee(\DateTimeImmutable $dateArrivee): static
    {
        $this->dateArrivee = $dateArrivee;

        return $this;
    }

    // Date d'adoption

    public function getDateAdoption(): ?\DateTimeImmutable
    {
        return $this->dateAdoption;
    }

    public function setDateAdoption(?\DateTimeImmutable $dateAdoption): static
    {
        $this->dateAdoption = $dateAdoption;

        return $this;
    }

    // Adoption urgente

    public function isAdoptionUrgente(): bool
    {
        return $this->adoptionUrgente;
    }

    public function setAdoptionUrgente(bool $adoptionUrgente): static
    {
        $this->adoptionUrgente = $adoptionUrgente;

        return $this;
    }

    // Publication

    public function isPublie(): bool
    {
        return $this->publie;
    }

    public function setPublie(bool $publie): static
    {
        $this->publie = $publie;

        return $this;
    }

    // Date de création

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function setCreatedAt(\DateTimeImmutable $createdAt): static
    {
        $this->createdAt = $createdAt;

        return $this;
    }

    // Date de dernière modification

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(?\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    /**
     * @return Collection<int, DemandeAdoption>
     */
    public function getDemandesAdoption(): Collection
    {
        return $this->demandesAdoption;
    }

    public function addDemandesAdoption(DemandeAdoption $demandesAdoption): static
    {
        if (!$this->demandesAdoption->contains($demandesAdoption)) {
            $this->demandesAdoption->add($demandesAdoption);
            $demandesAdoption->setChien($this);
        }

        return $this;
    }

    public function removeDemandesAdoption(DemandeAdoption $demandesAdoption): static
    {
        if ($this->demandesAdoption->removeElement($demandesAdoption)) {
            // set the owning side to null (unless already changed)
            if ($demandesAdoption->getChien() === $this) {
                $demandesAdoption->setChien(null);
            }
        }

        return $this;
    }

}
