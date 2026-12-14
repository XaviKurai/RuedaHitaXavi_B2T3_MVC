<?php

/**
 * Valida les dades dels formularis i els identificadors de les rutes.
 */
class Validator
{
    /**
     * Retorna un missatge si el nom és buit o supera els 255 caràcters.
     */
    public static function validateName(string $nom): ?string
    {
        // Els espais als extrems no han de fer passar un nom buit com a vàlid.
        $nom = trim($nom);

        if ($nom === '') {
            return 'El nom de la tasca és obligatori.';
        }

        // mb_strlen compta caràcters Unicode, no bytes del text UTF-8.
        if (mb_strlen($nom, 'UTF-8') > 255) {
            return 'El nom no pot superar els 255 caràcters.';
        }

        return null;
    }

    /**
     * Retorna un enter positiu vàlid o null si el paràmetre no és correcte.
     */
    public static function validateId(string $id): ?int
    {
        // filter_var rebutja valors no enters i min_range impedeix IDs zero o negatius.
        $validatedId = filter_var($id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $validatedId === false ? null : (int) $validatedId;
    }
}
