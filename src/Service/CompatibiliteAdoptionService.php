<?php

namespace App\Service;

use App\Entity\DemandeAdoption;

class CompatibiliteAdoptionService
{
    // ==========================
    // Analyse de la compatibilité
    // ==========================

    public function analyser(DemandeAdoption $demande): array
    {
        $chien = $demande->getChien();

        if ($chien === null) {
            throw new \LogicException(
                'Aucun chien associé à cette demande.'
            );
        }

        $nom = $chien->getNom();

        $incompatibilites = [];
        $avertissements = [];
        $pointsPositifs = [];

        // ==========================
        // Vérification du logement
        // ==========================

        if ($demande->getLogement() === 'Appartement') {

            if ($chien->isCompatibleAppartement() === false) {

                $incompatibilites[] =
                    "$nom n'est pas compatible avec la vie en appartement.";

            } elseif ($chien->isCompatibleAppartement() === true) {

                $pointsPositifs[] =
                    "$nom peut vivre en appartement.";

            } else {

                $avertissements[] =
                    "La compatibilité de $nom avec la vie en appartement reste à vérifier.";
            }
        }

        // ==========================
        // Vérification du jardin
        // ==========================

        if ($chien->isJardinRequis() === true) {

            if ($demande->isJardin() === false) {

                $incompatibilites[] =
                    "$nom nécessite un jardin, mais le demandeur n'en possède pas.";

            } elseif ($demande->isJardin() === true) {

                $pointsPositifs[] =
                    "Le demandeur dispose du jardin nécessaire à $nom.";
            }

        } elseif (
            $chien->isJardinRequis() === null
            && $demande->isJardin() === false
        ) {

            $avertissements[] =
                "Le besoin d'un jardin pour $nom reste à vérifier.";
        }

        // ==========================
        // Vérification de la clôture
        // ==========================

        if ($demande->isJardin() === true) {

            if ($demande->isJardinCloture() === true) {

                $pointsPositifs[] =
                    "Le demandeur possède un jardin clôturé.";

            } elseif ($demande->isJardinCloture() === false) {

                $avertissements[] =
                    "Le jardin n'est pas clôturé. Vérifier les conditions de sécurité.";

            } else {

                $avertissements[] =
                    "La présence d'une clôture reste à préciser.";
            }
        }

        // ==========================
        // Présence d'enfants
        // ==========================

        if ($demande->isEnfants() === true) {

            if ($chien->isCompatibleEnfants() === false) {

                $incompatibilites[] =
                    "$nom n'est pas compatible avec la présence d'enfants.";

            } elseif ($chien->isCompatibleEnfants() === true) {

                $pointsPositifs[] =
                    "$nom est compatible avec la présence d'enfants.";

            } else {

                $avertissements[] =
                    "La compatibilité de $nom avec les enfants reste à vérifier.";
            }
        }

        // ==========================
        // Présence d'autres animaux
        // ==========================

        if ($demande->isAutresAnimaux() === true) {

            $avertissements[] =
                "Le foyer possède déjà des animaux. Vérifier les espèces présentes et leurs compatibilités.";

            if ($chien->isCompatibleChiens() === false) {

                $avertissements[] =
                    "$nom n'est pas compatible avec les autres chiens. Vérifier leur présence dans le foyer.";
            }

            if ($chien->isCompatibleChats() === false) {

                $avertissements[] =
                    "$nom n'est pas compatible avec les chats. Vérifier leur présence dans le foyer.";
            }
        }

        // ==========================
        // Temps d'absence
        // ==========================

        $tempsAbsence = $demande->getTempsAbsence();

        if ($tempsAbsence === 'Jamais') {

            $pointsPositifs[] =
                "Le demandeur indique que le chien ne restera pas seul.";

        } elseif ($chien->isSupporteSolitude() === false) {

            $avertissements[] =
                "$nom supporte difficilement la solitude. Vérifier l'organisation quotidienne du demandeur.";

        } elseif ($chien->isSupporteSolitude() === null) {

            $avertissements[] =
                "La capacité de $nom à rester seul n'est pas renseignée.";
        }

        // ==========================
        // Durée d'absence importante
        // ==========================

        if (in_array($tempsAbsence, [
            'Entre 6 et 8 heures',
            'Plus de 8 heures',
        ], true)) {

            $avertissements[] =
                "Le demandeur prévoit une absence quotidienne importante. Vérifier les solutions de promenade et de garde.";
        }

        // ==========================
        // Expérience du demandeur
        // ==========================

        if ($demande->isExperienceChien() === true) {

            $pointsPositifs[] =
                "Le demandeur possède déjà une expérience avec les chiens.";
        }

        // ==========================
        // Disponibilité du chien
        // ==========================

        if ($chien->isDisponible() === false) {

            $avertissements[] =
                "$nom n'est actuellement plus disponible à l'adoption.";
        }

        // ==========================
        // Résultat de l'analyse
        // ==========================

        return [
            'incompatibilites' => $incompatibilites,
            'avertissements' => $avertissements,
            'pointsPositifs' => $pointsPositifs,

            'nombreIncompatibilites' => count($incompatibilites),
            'nombreAvertissements' => count($avertissements),
            'nombrePointsPositifs' => count($pointsPositifs),
        ];
    }
}