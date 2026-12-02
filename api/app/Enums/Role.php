<?php

namespace App\Enums;

/**
 * Die Rollen der vier Akteure im Bauantragsverfahren.
 */
enum Role: string
{
    case Entwurfsverfasser = 'Entwurfsverfasser';
    case Bauaufsicht = 'Bauaufsicht';
    case Fachstelle = 'Fachstelle';
    case Administration = 'Administration';
}
