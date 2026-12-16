<?php

namespace App\Enums;

enum Role: string
{
    case Bauaufsicht = 'Bauaufsicht';
    case Entwurfsverfasser = 'Entwurfsverfasser';
    case Fachstelle = 'Fachstelle';
    case Administration = 'Administration';
}
