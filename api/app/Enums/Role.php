<?php

namespace App\Enums;

/**
 * Die sechs Rollen; jedes Benutzerkonto hat genau eine davon.
 */
enum Role: string
{
    case Sachbearbeiter = 'Sachbearbeiter';
    case Teamleiter = 'Teamleiter';
    case Abteilungsleiter = 'Abteilungsleiter';
    case Fachstelle = 'Fachstelle';
    case Entwurfsverfasser = 'Entwurfsverfasser';
    case Administration = 'Administration';
}
