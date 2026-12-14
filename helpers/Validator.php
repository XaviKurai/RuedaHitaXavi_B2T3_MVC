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
        $nom = trim($nom);

        if ($nom === '') {
            return 'El nom de la tasca és obligatori.';
        }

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
        $validatedId = filter_var($id, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        return $validatedId === false ? null : (int) $validatedId;
    }
}
